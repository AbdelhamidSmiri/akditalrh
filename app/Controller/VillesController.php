<?php
App::uses('AppController', 'Controller');
/**
 * Villes Controller
 *
 * @property Ville $Ville
 * @property PaginatorComponent $Paginator
 */
class VillesController extends AppController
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
	 * index method
	 *
	 * @return void
	 */
	public function index()
	{
		$title_for_layout = "Liste des Villes";
		$pageSubtitle = "Liste détaillée des villes existantes";
		$this->Ville->recursive = 0;
		$this->set('villes', $this->Ville->find("all"));
		$this->set('counts', array(
			'Site' => $this->_countBy('Site', 'ville_id'),
			'Hotel' => $this->_countBy('Hotel', 'ville_id'),
			'Appartement' => $this->_countBy('Appartement', 'ville_id'),
		));
		$this->set(compact("pageSubtitle", 'title_for_layout'));
	}

	/**
	 * Read-only: number of rows per foreign key, e.g. array(roleId => n). For list counters only.
	 */
	private function _countBy($model, $fk)
	{
		$this->loadModel($model);
		$rows = $this->{$model}->find('all', array(
			'fields' => array($model . '.' . $fk, 'COUNT(*) AS n'),
			'group' => array($model . '.' . $fk),
			'recursive' => -1,
		));
		$out = array();
		foreach ($rows as $r) {
			$out[$r[$model][$fk]] = (int)$r[0]['n'];
		}
		return $out;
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
		$title_for_layout = "Détails de la Ville";
		$pageSubtitle = "Consultez les informations complètes de la ville";
		if (!$this->Ville->exists($id)) {
			throw new NotFoundException(__('Invalid ville'));
		}
		$options = array('conditions' => array('Ville.' . $this->Ville->primaryKey => $id));
		$this->set('ville', $this->Ville->find('first', $options));
				$this->set(compact("pageSubtitle", 'title_for_layout'));

	}

	/**
	 * add method
	 *
	 * @return void
	 */
	public function add()
	{
		$title_for_layout = "Ajouter une Nouvelle Ville";
		$pageSubtitle = "Remplissez le formulaire pour créer une nouvelle ville";
		if ($this->request->is('post')) {
			$this->Ville->create();
			if ($this->Ville->save($this->request->data)) {
				$this->Flash->success(__('Les modifications ont été enregistrées.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('L’enregistrement a échoué. Vérifiez les champs et réessayez.'));
			}
		}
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
		$title_for_layout = "Modifier une Ville";
		$pageSubtitle = "Mettez à jour les informations de la ville sélectionnée";
		if (!$this->Ville->exists($id)) {
			throw new NotFoundException(__('Invalid ville'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Ville->save($this->request->data)) {
				$this->Flash->success(__('Les modifications ont été enregistrées.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('L’enregistrement a échoué. Vérifiez les champs et réessayez.'));
			}
		} else {
			$options = array('conditions' => array('Ville.' . $this->Ville->primaryKey => $id));
			$this->request->data = $this->Ville->find('first', $options);
		}
				$this->set(compact("pageSubtitle", 'title_for_layout'));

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
		if (!$this->Ville->exists($id)) {
			throw new NotFoundException(__('Invalid ville'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Ville->delete($id)) {
			$this->Flash->success(__('L’élément a été supprimé.'));
		} else {
			$this->Flash->error(__('La suppression a échoué. Réessayez.'));
		}
		return $this->redirect(array('action' => 'index'));
	}
}
