<?php
App::uses('AppController', 'Controller');
App::import('Controller', 'Outils');
/**
 * Appartements Controller
 *
 * @property Appartement $Appartement
 * @property PaginatorComponent $Paginator
 */
class AppartementsController extends AppController
{

	public function isAuthorized($user)
	{
		// Exemples de rôle : agent, agence, admin
		$role = AuthComponent::user('Role.role');
		// Admin : accès à tout
		if ($role === 'Admin') {
			return true;
		}
		// Refus par défaut
		return false;
	}
	/**
	 * view method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	
	public function success($id =null)
	{
		
		
	}

	public function index()
	{
		$title_for_layout = "Disponibilités des logements";
		$pageSubtitle = "Consultez la capacité et le taux d’occupation de chaque appartement.";

		$appartements = $this->Appartement->find('all', [
			'contain' => ['Ville', 'Beneficiaire']
		]);

		$stats = [];
		$appart_info = [];
		$global = [
			'total_appartements' => 0,
			'total_ocupes' => 0,
			'total_places_dispo' => 0,
		];

		foreach ($appartements as $a) {
			$ville = !empty($a['Ville']['ville']) ? $a['Ville']['ville'] : 'Non définie';
			$sexe = isset($a['Appartement']['sexe']) ? $a['Appartement']['sexe'] : '';
			$cap = (int) $a['Appartement']['capacite'];

			$nb_ocupants = 0;
			$beneficiaires = !empty($a['Beneficiaire']) ? $a['Beneficiaire'] : [];
			foreach ($beneficiaires as $b) {
				if ($b['etat'] == 'Checkin') {
					$nb_ocupants++;
				}
			}

			$dispo = $cap - $nb_ocupants;

			// Statistiques par ville et sexe
			if (!isset($stats[$ville])) {
				$stats[$ville] = [];
			}
			if (!isset($stats[$ville][$sexe])) {
				$stats[$ville][$sexe] = ['total' => 0, 'ocupes' => 0, 'places_dispo' => 0];
			}

			$stats[$ville][$sexe]['total']++;
			if ($nb_ocupants >= $cap) {
				$stats[$ville][$sexe]['ocupes']++;
			}
			$stats[$ville][$sexe]['places_dispo'] += $dispo;

			// Pour chaque appartement
			$appart_info[] = [
				'id' => $a['Appartement']['id'],
				'nom' => $a['Appartement']['nom'],
				'ville' => $ville,
				'sexe' => $sexe,
				'capacite' => $cap,
				'ocupants' => $nb_ocupants,
				'places_dispo' => $dispo,
				// presentation only: address and first stored photo for the cards
				'adresse' => $a['Appartement']['adresse'],
				'image' => (function ($raw) { $l = json_decode((string)$raw, true); $l = is_array($l) ? array_values(array_filter($l, 'is_string')) : array(); return $l ? $l[0] : null; })($a['Appartement']['images']),
			];

			$global['total_appartements']++;
			if ($nb_ocupants >= $cap) {
				$global['total_ocupes']++;
			}
			$global['total_places_dispo'] += $dispo;
		}

		$this->set(compact('stats', 'appart_info', 'global'));
		$this->set(compact("pageSubtitle", 'title_for_layout'));
	}

	/**
	 * view method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function view($id = null)
	{
			$title_for_layout = "Détails de l’appartement";
		$pageSubtitle = "Consultez les informations générales, l’historique et les affectations liées à ce logement.";

		if (!$this->Appartement->exists($id)) {
			throw new NotFoundException(__('Invalid appartement'));
		}
		$this->Appartement->recursive = 1;
		$appartement = $this->Appartement->findById($id);
		$this->loadModel('Site');
		$this->loadModel('User');
		$sites = $this->Site->find('list');
		$users = $this->User->find('list');
		$villes = $this->Appartement->Ville->find('list');
		$this->set(compact('sites', 'users', 'appartement', "villes"));
		$this->set(compact("pageSubtitle", 'title_for_layout'));

	}

	/**
	 * add method
	 *
	 * @return void
	 */
	public function add()
	{
			$title_for_layout = "Ajouter un nouvel appartement";
		$pageSubtitle = "Renseignez les détails du logement";

		if ($this->request->is('post')) {

			$images = $this->request->data['Appartement']['images'];
			$outils = new OutilsController;
			$uploadedImage = $outils->uploadFiles('appartements', $images);
			// Store the saved file names (was: the raw upload arrays, which could never be displayed)
			$this->request->data['Appartement']['images'] = json_encode(array_values($uploadedImage));

			$this->Appartement->create();
			if ($this->Appartement->save($this->request->data)) {
				$this->Session->setFlash(
					'L’appartement a été ajouté.',
					'Flash/success',
					array(),
					'success'
				);
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('L’appartement n’a pas été ajouté. Vérifiez les champs et réessayez.'));
			}
		}
		$villes = $this->Appartement->Ville->find('list');
		$this->set(compact("villes"));
		$this->set(compact("pageSubtitle", 'title_for_layout'));

	}



	/**
	 * edit method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function edit($id = null)
	{
		if (!$this->Appartement->exists($id)) {
			throw new NotFoundException(__('Invalid appartement'));
		}

		if ($this->request->is(array('post', 'put'))) {
			// Handle image uploads
			if (!empty($this->request->data['Appartement']['images'][0]['name'])) {
				$appt = $this->Appartement->findById($id);
				$images = $this->request->data['Appartement']['images'];
				$outils = new OutilsController;
				$uploadedImage = $outils->uploadFiles('appartements', $images);
				// Keep the photos already stored and add the new ones (file names only)
				$existing = json_decode((string)$appt['Appartement']['images'], true);
				$existing = is_array($existing) ? array_values(array_filter($existing, 'is_string')) : array();
				$this->request->data['Appartement']['images'] = json_encode(array_values(array_merge($existing, $uploadedImage)));
			} else {
				// Keep existing images if no new ones uploaded
				unset($this->request->data['Appartement']['images']);
			}

			if ($this->Appartement->save($this->request->data)) {
				$this->Session->setFlash(
					'Les modifications ont été enregistrées.',
					'Flash/success',
					array(),
					'success'
				);
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('L’enregistrement a échoué. Vérifiez les champs et réessayez.'));
			}
		} else {
			$this->request->data = $this->Appartement->findById($id);
		}
		$villes = $this->Appartement->Ville->find('list');
		$this->set(compact("villes"));
	}

	/**
	 * delete method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function delete($id = null)
	{
		if (!$this->Appartement->exists($id)) {
			throw new NotFoundException(__('Invalid appartement'));
		}
		$this->request->allowMethod('post', 'delete');
		// Read the photo list first: the files are removed only once the row is gone.
		$images = json_decode((string)$this->Appartement->field('images', array('Appartement.id' => $id)), true);
		$images = is_array($images) ? array_filter($images, 'is_string') : array();
		if ($this->Appartement->delete($id)) {
			App::uses('FileStorage', 'Lib');
			foreach ($images as $name) {
				$path = FileStorage::path('appartements', $name); // sanitised; null when missing
				if ($path && is_file($path)) {
					@unlink($path);
				}
			}
			$this->Session->setFlash('L’appartement a été supprimé.', 'Flash/success', array(), 'success');
		} else {
			$this->Flash->error(__('La suppression a échoué. Réessayez.'));
		}
		return $this->redirect(array('action' => 'index'));
	}

	/**
	 * deleteImage method
	 * 
	 * @throws NotFoundException
	 * @param string $id
	 * @param string $imageName
	 * @return void
	 */
	public function deleteImage($id = null, $num = null)
	{
		$this->request->allowMethod('post');
		$appt = $this->Appartement->findById($id);
		if (empty($appt)) {
			throw new NotFoundException(__('Invalid appartement'));
		}
		// images is a JSON list of stored file names
		$images = json_decode((string)$appt['Appartement']['images'], true);
		$images = is_array($images) ? array_values(array_filter($images, 'is_string')) : array();
		$num = (int)$num;
		if (isset($images[$num])) {
			App::uses('FileStorage', 'Lib');
			$path = FileStorage::path('appartements', $images[$num]);
			if ($path && is_file($path)) {
				@unlink($path);
			}
			unset($images[$num]);
			$this->Appartement->id = $id;
			$this->Appartement->saveField('images', json_encode(array_values($images)));
			$this->Session->setFlash('La photo a été supprimée.', 'Flash/success', array(), 'success');
		}

		return $this->redirect(array('action' => 'edit', $id));
	}
}
