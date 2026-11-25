<?php
App::uses('AppController', 'Controller');
/**
 * Sites Controller
 *
 * @property Site $Site
 * @property PaginatorComponent $Paginator
 */
class SitesController extends AppController
{

	/**
	 * Components
	 *
	 * @var array
	 */
	public function isAuthorized($user)
	{
		// Exemples de rôle : agent, agence, admin
		$role = AuthComponent::user('Role.role');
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
		$title_for_layout = "Liste des Sites";
		$pageSubtitle = "Visualisez et gérez les informations des sites par ville, adresse et contact.";
		$this->Site->recursive = 0;
		$this->set('sites', $this->Site->find("all"));
		$flights = $this->_countBy('Volreservation', 'site_id');
		$stays = $this->_countBy('Reservation', 'site_id');
		$requestCounts = array();
		foreach ($flights + $stays as $id => $unused) {
			$requestCounts[$id] = (isset($flights[$id]) ? $flights[$id] : 0) + (isset($stays[$id]) ? $stays[$id] : 0);
		}
		$this->set('requestCounts', $requestCounts);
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
		$title_for_layout = "Détails du Site";
		$pageSubtitle = "Visualisez les informations complètes du site sélectionné";
		if (!$this->Site->exists($id)) {
			throw new NotFoundException(__('Invalid site'));
		}
		$options = array('conditions' => array('Site.' . $this->Site->primaryKey => $id));
		$this->set('site', $this->Site->find('first', $options));

		$this->set(compact("pageSubtitle", 'title_for_layout'));
	}

	/**
	 * add method
	 *
	 * @return void
	 */
	public function add()
	{
		$title_for_layout = "Ajouter un Nouveau Site";
		$pageSubtitle = "Remplissez le formulaire pour créer un nouveau site";
		if ($this->request->is('post')) {
			$this->Site->create();
			if ($this->Site->save($this->request->data)) {
				$this->Flash->success(__('Les modifications ont été enregistrées.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('L’enregistrement a échoué. Vérifiez les champs et réessayez.'));
			}
		}
		$villes = $this->Site->Ville->find('list');
		$this->set(compact('villes'));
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
		$title_for_layout = "Modifier le Site";
		$pageSubtitle = "Mettez à jour les informations du site existant";
		if (!$this->Site->exists($id)) {
			throw new NotFoundException(__('Invalid site'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Site->save($this->request->data)) {
				$this->Flash->success(__('Les modifications ont été enregistrées.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('L’enregistrement a échoué. Vérifiez les champs et réessayez.'));
			}
		} else {
			$options = array('conditions' => array('Site.' . $this->Site->primaryKey => $id));
			$this->request->data = $this->Site->find('first', $options);
		}
		$villes = $this->Site->Ville->find('list');
		$this->set(compact('villes'));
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
		if (!$this->Site->exists($id)) {
			throw new NotFoundException(__('Invalid site'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Site->delete($id)) {
			$this->Flash->success(__('L’élément a été supprimé.'));
		} else {
			$this->Flash->error(__('La suppression a échoué. Réessayez.'));
		}
		return $this->redirect(array('action' => 'index'));
	}
}
