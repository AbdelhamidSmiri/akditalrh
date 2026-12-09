<?php
App::uses('AppController', 'Controller');
/**
 * Volreservations Controller
 *
 * @property Volreservation $Volreservation
 * @property PaginatorComponent $Paginator
 */
class VolreservationsController extends AppController
{

	public function isAuthorized($user)
	{
		$role = AuthComponent::user('Role.role');

		if ($role === 'Admin') {
			return true;
		}

		// Agence: strict flight-ops surface only (no generic index / CRUD)
		if ($role === 'Agence') {
			return in_array($this->action, array(
				'agence_index',
				'agence_valider',
				'agence_archive',
				'agence_valide',
				'agence_annuler',
				'view',
			), true);
		}

		if ($role !== 'Admin' && $role !== 'Agence') {
			return in_array($this->action, array('agent_index', 'add', 'view', 'edit'), true);
		}

		return false;
	}


	function agent_index()
	{
		$title_for_layout = "Mes demandes de billets d’avion";
		$pageSubtitle = "Suivez le traitement de vos demandes et accédez à vos billets validés.";


		$this->set('volreservations', $this->Volreservation->find("all", array(
			'conditions' => array('Volreservation.user_id' => AuthComponent::user("id")),
			'order' => array('Volreservation.created' => 'DESC')
		)));


		$this->set(compact("pageSubtitle", 'title_for_layout'));
	}

	function agence_index()
	{
		$title_for_layout = "Gestion des demandes de billets d’avion";
		$pageSubtitle = "Consultez et traitez les demandes en cours.";
		$volreservations = $this->Volreservation->find("all", array(
			'conditions' => array('Volreservation.etat' => "En cours"),
			'order' => array('Volreservation.created' => 'DESC') // or any other field you want to sort by
		));

		$this->set('title_for_layout', 'Réservations d\'hôtel'); // for <h2>
		$this->set('pageSubtitle', 'Consulter les réservations des hôtels'); // for <p>
		$this->set(compact('volreservations'));
		$this->set(compact("pageSubtitle", 'title_for_layout'));
	}



	function agence_valider()
	{
		$title_for_layout = "Vols Terminés";
		$pageSubtitle = "Consultez l’historique des vols effectués";
		$this->set('volreservations', $this->Volreservation->find("all", array(
			'conditions' => array('Volreservation.etat' => "Validé")
		)));
		$this->set(compact("pageSubtitle", 'title_for_layout'));
	}
	function agence_annuler()
	{
		$title_for_layout = "Vols Annulés";
		$pageSubtitle = "Consultez les réservations de vols annulées.";
		$this->set('volreservations', $this->Volreservation->find("all", array(
			'conditions' => array('Volreservation.etat' => "Annulé")
		)));
		$this->set(compact("pageSubtitle", 'title_for_layout'));
	}
	public function agence_view($id = null)
	{
		if (!$this->Volreservation->exists($id)) {
			throw new NotFoundException(__('Invalid volreservation'));
		}
		$options = array('conditions' => array('Volreservation.id' => $id));
		$this->set('volreservation', $this->Volreservation->find('first', $options));
	}

	public function agence_valide($token = null)
	{
		$id = $this->decodeOpaqueId('volreservation', $token);
		$title_for_layout = "Valider et émettre le billet";
		$pageSubtitle = "Complétez les informations nécessaires pour valider la demande de billet d’avion.";
		if ($this->request->is('post')) {
			$input = isset($this->request->data['Volreservation']) ? $this->request->data['Volreservation'] : array();
			$allerIn = isset($input['file_aller']) ? $input['file_aller'] : array();
			$retourIn = isset($input['file_retour']) ? $input['file_retour'] : array();
			$docsIn = isset($input['documents']) ? $input['documents'] : array();
			App::uses('FileStorage', 'Lib');
			FileStorage::clearLastError();
			$aller = $this->uploadFiles('volreservations', $allerIn);
			$retour = $this->uploadFiles('volreservations', $retourIn);
			$docs = $this->uploadFiles('volreservations', $docsIn);
			$stored = array_merge($aller, $retour, $docs);
			$rejected = $this->_uploadRejected($allerIn, $aller)
				|| $this->_uploadRejected($retourIn, $retour)
				|| $this->_uploadRejected($docsIn, $docs);

			// One ticket file is enough (aller, retour, or another document). A rejected file must not
			// leave the request Validé with an empty list.
			if ($rejected || !$stored) {
				foreach ($stored as $name) {
					FileStorage::delete('volreservations', $name);
				}
				$reason = FileStorage::lastError();
				if ($reason === 'store') {
					$message = 'Le billet n’a pas été émis. Le fichier est accepté, mais le serveur n’a pas pu l’enregistrer. Rendez le dossier app/storage/files accessible en écriture par le serveur web.';
				} elseif ($reason === 'size') {
					$message = 'Le billet n’a pas été émis. Le fichier dépasse la taille maximale autorisée.';
				} elseif ($reason === 'upload') {
					$message = 'Le billet n’a pas été émis. Le fichier n’a pas été reçu par le serveur. Réessayez.';
				} elseif ($rejected) {
					$message = 'Le billet n’a pas été émis. Le fichier doit être un JPG, PNG ou PDF de 10 Mo maximum.';
				} else {
					$message = 'Le billet n’a pas été émis. Ajoutez au moins un billet (JPG, PNG ou PDF, 10 Mo maximum).';
				}
				$this->Session->setFlash($message, 'Flash/error', array(), 'error');
				return $this->redirect(array('action' => 'agence_valide', $token));
			}

			$this->Volreservation->id = $id;
			$this->request->data['Volreservation']['date_reponse'] = date("Y-m-d H:i:s");
			$this->request->data['Volreservation']['etat'] = "Validé";
			$this->request->data['Volreservation']['file_aller'] = json_encode($aller);
			$this->request->data['Volreservation']['file_retour'] = json_encode($retour);
			$this->request->data['Volreservation']['documents'] = json_encode($docs);
			$this->Volreservation->save($this->request->data);
			$this->Session->setFlash(
				'La réservation a été validée.',
				'Flash/success',
				array(),
				'success'
			);
			return $this->redirect(array('action' => 'agence_index'));
		}
		$vol = $this->Volreservation->findById($id);
		$this->set('vol', $vol);
		$this->set('opaqueId', SecureId::encode('volreservation', $id));
		$this->set(compact("pageSubtitle", 'title_for_layout'));
	}

	function agence_archive($token = null)
	{
		$id = $this->decodeOpaqueId('volreservation', $token);
		if (!$this->Volreservation->exists($id)) {
			throw new NotFoundException(__('Invalid volreservation'));
		}


		if ($this->request->is(array('post', 'put'))) {
			$this->Volreservation->id = $id;
			$this->request->data['Volreservation']['date_reponse'] = date("Y-m-d H:i:s");
			$this->request->data['Volreservation']['etat'] = "Annulé";
			$this->Volreservation->save($this->request->data);
			$this->Session->setFlash(__('La réservation a été annulée.'));
		}
		return $this->redirect(array('action' => 'agence_index'));
	}




public function index()
{
    $title_for_layout = "Demandes de billets d’avion";
    $pageSubtitle = "Consultez et traitez les demandes reçues de la part des collaborateurs.";

    $this->Volreservation->recursive = 0;

    $volreservations = $this->Volreservation->find('all', [
        'order' => [
            'Volreservation.date_aller' => 'DESC', // newest outbound flight first
            'Volreservation.id' => 'DESC'         // secondary sort for consistent ordering
        ]
    ]);

    $this->set('volreservations', $volreservations);
    $this->set(compact('pageSubtitle', 'title_for_layout'));
}




	public function view($token = null)
	{
		$title_for_layout = "Détails de la demande de billet d’avion";
		$pageSubtitle = "Consultez les informations fournies par le demandeur et procédez à la validation ou au refus
de la demande";
		$id = $this->decodeOpaqueId('volreservation', $token);
		if (!$this->Volreservation->exists($id)) {
			throw new NotFoundException(__('Invalid volreservation'));
		}
		$this->_ensureVolAccess($id);
		$options = array('conditions' => array('Volreservation.' . $this->Volreservation->primaryKey => $id));

		$this->set('volreservation', $this->Volreservation->find('first', $options));
		$this->set(compact("pageSubtitle", 'title_for_layout'));
	}



	/**
	 * add method
	 *demandes de vols

	 * @return void
	 */
	public function add()
	{
		$title_for_layout = "Demandes de billets d'avion";
		$pageSubtitle = "Veuillez compléter ce formulaire et fournir les pièces justificatives requises pour enregistrervotre demande.";

		if ($this->request->is('post')) {
			$this->Volreservation->create();
			$this->Volreservation->data["Volreservation"]["user_id"] = AuthComponent::user("id");

			$this->request->data['Volreservation']['ordre_mission'] = json_encode($this->uploadFiles('volreservations', $this->request->data['Volreservation']['ordre_mission']));
			$this->request->data['Volreservation']['cin'] = json_encode($this->uploadFiles('volreservations', $this->request->data['Volreservation']['cin']));
			$this->request->data['Volreservation']['passport'] = json_encode($this->uploadFiles('volreservations', $this->request->data['Volreservation']['passport']));

			if ($this->Volreservation->save($this->request->data)) {
				$this->Session->setFlash(
					'Votre demande a été enregistrée avec succès.',
					'Flash/success',
					array(),
					'success'
				);
				return $this->redirect(array('action' => 'agent_index'));
			} else {
				$this->Session->setFlash(
					'Votre demande n’a pas pu être enregistrée avec succès. Veuillez réessayer.',
					'Flash/error',
					array(),
					'error'
				);
			}
		}
		$sites = $this->Volreservation->Site->find('list');
		$this->set(compact('sites'));
		$this->set(compact("pageSubtitle", 'title_for_layout'));
	}

	/**
	 * edit method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function edit($token = null)
	{
		$id = $this->decodeOpaqueId('volreservation', $token);
		if (!$this->Volreservation->exists($id)) {
			throw new NotFoundException(__('Invalid volreservation'));
		}
		$this->_ensureVolAccess($id, true);
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Volreservation->save($this->request->data)) {
				$this->Session->setFlash(__('La demande de billet a été enregistrée.'));
				return $this->redirect(array('action' => 'agent_index'));
			} else {
				$this->Session->setFlash(__('La demande de billet n’a pas pu être enregistrée. Vérifiez les champs et réessayez.'));
			}
		} else {
			$options = array('conditions' => array('Volreservation.' . $this->Volreservation->primaryKey => $id));
			$this->request->data = $this->Volreservation->find('first', $options);
		}
		$users = $this->Volreservation->User->find('list');
		$sites = $this->Volreservation->Site->find('list');
		$this->set(compact('users', 'sites'));
		$this->set('opaqueId', SecureId::encode('volreservation', $id));
	}

	/**
	 * delete method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function delete($token = null)
	{
		$id = $this->decodeOpaqueId('volreservation', $token);
		if (!$this->Volreservation->exists($id)) {
			throw new NotFoundException(__('Invalid volreservation'));
		}
		$this->_ensureVolAccess($id, true);
		$this->request->allowMethod('post', 'delete');
		if ($this->Volreservation->delete($id)) {
			$this->Session->setFlash(__('La demande de billet a été supprimée.'));
		} else {
			$this->Session->setFlash(__('La demande de billet n’a pas pu être supprimée. Réessayez.'));
		}
		return $this->redirect(array('action' => 'index'));
	}



	public function uploadFiles($folder, $files)
	{
		App::uses('FileStorage', 'Lib');
		return FileStorage::storeUploadedMany($folder, $files);
	}

	/**
	 * True when the user sent a file that was not stored (wrong type, too large, or a failed upload).
	 * An empty optional field is not a rejection.
	 */
	protected function _uploadRejected($files, array $saved)
	{
		$attempted = 0;
		foreach ($this->_fileEntries($files) as $file) {
			$error = isset($file['error']) ? (int)$file['error'] : UPLOAD_ERR_NO_FILE;
			$name = isset($file['name']) ? (string)$file['name'] : '';
			$tmp = isset($file['tmp_name']) ? (string)$file['tmp_name'] : '';
			if ($error === UPLOAD_ERR_NO_FILE || ($name === '' && $tmp === '')) {
				continue;
			}
			$attempted++;
		}
		return $attempted > count($saved);
	}

	protected function _fileEntries($files)
	{
		if (!is_array($files)) {
			return array();
		}
		if (isset($files['name']) && !is_array($files['name'])) {
			return array($files);
		}
		if (isset($files['name']) && is_array($files['name'])) {
			$entries = array();
			foreach ($files['name'] as $i => $name) {
				$entries[] = array(
					'name' => $name,
					'error' => isset($files['error'][$i]) ? $files['error'][$i] : UPLOAD_ERR_NO_FILE,
				);
			}
			return $entries;
		}
		$entries = array();
		foreach ($files as $file) {
			if (is_array($file)) {
				$entries[] = $file;
			}
		}
		return $entries;
	}

	/**
	 * Agents may only access their own records; Admin/Agence keep broader access.
	 */
	protected function _ensureVolAccess($id, $ownerOnlyForAgent = false)
	{
		$role = AuthComponent::user('Role.role');
		if ($role === 'Admin' || $role === 'Agence') {
			return;
		}

		$record = $this->Volreservation->find('first', array(
			'conditions' => array('Volreservation.id' => $id),
			'fields' => array('Volreservation.id', 'Volreservation.user_id'),
			'recursive' => -1,
		));

		if (empty($record) || (int)$record['Volreservation']['user_id'] !== (int)AuthComponent::user('id')) {
			throw new ForbiddenException('Accès non autorisé à cette demande.');
		}
	}
}
