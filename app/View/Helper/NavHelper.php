<?php

App::uses('AppHelper', 'View/Helper');

/**
 * Single source of truth for navigation, per role.
 * The desktop rail, the mobile tab bar and the mobile sheets all read from here,
 * so each permission check exists once. Entries mirror what each role could
 * already reach in the previous sidebar; nothing new is exposed.
 */
class NavHelper extends AppHelper
{
	/** @return string|null */
	public function role()
	{
		return AuthComponent::user('Role.role');
	}

	/** @return bool */
	public function isAdmin()
	{
		return $this->role() === 'Admin';
	}

	/** @return bool */
	public function isAgence()
	{
		return $this->role() === 'Agence';
	}

	/** Roles that can create flight/hotel requests (everyone but the agency). */
	public function canCreate()
	{
		return $this->role() !== null && !$this->isAgence();
	}

	/**
	 * Create actions (rail "Nouvelle demande", mobile + sheet, dashboard shortcuts).
	 * @return array
	 */
	public function createItems()
	{
		if (!$this->canCreate()) {
			return array();
		}
		return array(
			array('label' => 'Billet d’avion', 'hint' => 'Vol aller ou aller-retour pour un collaborateur', 'icon' => 'plane', 'url' => array('controller' => 'volreservations', 'action' => 'add')),
			array('label' => 'Hôtel', 'hint' => 'Chambre dans un hôtel conventionné', 'icon' => 'bed-double', 'url' => array('controller' => 'reservations', 'action' => 'add')),
		);
	}

	/**
	 * Rail structure: array of sections; each section has optional label and entries.
	 * An entry is a link (url) or a group (items).
	 * @return array
	 */
	public function sections()
	{
		$role = $this->role();
		if ($role === null) {
			return array();
		}

		if ($this->isAgence()) {
			return array(
				array('label' => 'Billetterie', 'entries' => array(
					$this->link('Demandes en cours', 'clock', 'volreservations', 'agence_index'),
					$this->link('Billets émis', 'circle-check', 'volreservations', 'agence_valider'),
					$this->link('Demandes annulées', 'ban', 'volreservations', 'agence_annuler'),
				)),
			);
		}

		if (!$this->isAdmin()) {
			return array(
				array('entries' => array(
					$this->link('Tableau de bord', 'layout-grid', 'users', 'dashboard'),
				)),
				array('label' => 'Mes demandes', 'entries' => array(
					$this->link('Billets d’avion', 'plane', 'volreservations', 'agent_index', array('volreservations')),
					$this->link('Réservations d’hôtels', 'bed-double', 'reservations', 'agent_index', array('reservations')),
				)),
			);
		}

		return array(
			array('entries' => array(
				$this->link('Tableau de bord', 'layout-grid', 'users', 'dashboard'),
			)),
			array('label' => 'Voyages', 'entries' => array(
				$this->link('Billets d’avion', 'plane', 'volreservations', 'index', array('volreservations')),
				$this->link('Réservations d’hôtels', 'bed-double', 'reservations', 'index', array('reservations')),
			)),
			array('label' => 'Logistique', 'entries' => array(
				$this->group('Parc automobile', 'car', array(
					$this->link('Liste des véhicules', null, 'voitures', 'index'),
					$this->link('Requêtes collaborateurs', null, 'parc', 'requetes_collaborateurs'),
					$this->link('Calendrier contrats', null, 'voitures', 'calendrier'),
					$this->link('Cartes carburant', null, 'cartecarburants', 'index'),
					$this->link('Tag Jawaz', null, 'tagjawazs', 'index'),
					$this->link('Référentiel de prix', null, 'referentiels', 'index'),
				)),
				$this->group('Appartements', 'building-2', array(
					$this->link('Disponibilités', null, 'appartements', 'index'),
					$this->link('Affectations', null, 'beneficiaires', 'add'),
					$this->link('Historique logements', null, 'beneficiaires', 'index'),
				)),
			)),
			array('label' => 'Paramètres', 'entries' => array(
				$this->group('Paramètres', 'settings', array(
					$this->link('Utilisateurs', null, 'users', 'index', array('users')),
					$this->link('Rôles', null, 'roles', 'index'),
					$this->link('Sites', null, 'sites', 'index'),
					$this->link('Villes', null, 'villes', 'index'),
					$this->link('Hôtels', null, 'hotels', 'index', array('hotels', 'chambres', 'hotelprices')),
				)),
			)),
		);
	}

	/**
	 * Mobile tab bar (max 5; 'create' renders the central + button).
	 * @return array
	 */
	public function tabs()
	{
		if ($this->role() === null) {
			return array();
		}
		if ($this->isAgence()) {
			return array(
				$this->tab('En cours', 'clock', array('controller' => 'volreservations', 'action' => 'agence_index'), array('volreservations/agence_index', 'volreservations/agence_view', 'volreservations/agence_valide')),
				$this->tab('Émis', 'circle-check', array('controller' => 'volreservations', 'action' => 'agence_valider'), array('volreservations/agence_valider')),
				$this->tab('Annulés', 'ban', array('controller' => 'volreservations', 'action' => 'agence_annuler'), array('volreservations/agence_annuler')),
				array('type' => 'sheet', 'label' => 'Compte', 'icon' => 'user', 'sheet' => 'sheet-more'),
			);
		}
		$billets = $this->isAdmin() ? 'index' : 'agent_index';
		$hotels = $this->isAdmin() ? 'index' : 'agent_index';
		return array(
			$this->tab('Accueil', 'house', array('controller' => 'users', 'action' => 'dashboard'), array('users/dashboard')),
			$this->tab('Billets', 'plane', array('controller' => 'volreservations', 'action' => $billets), array('volreservations')),
			array('type' => 'create', 'label' => 'Nouvelle demande', 'icon' => 'plus', 'sheet' => 'sheet-create'),
			$this->tab('Hôtels', 'bed-double', array('controller' => 'reservations', 'action' => $hotels), array('reservations')),
			array('type' => 'sheet', 'label' => $this->isAdmin() ? 'Plus' : 'Compte', 'icon' => $this->isAdmin() ? 'layout-grid' : 'user', 'sheet' => 'sheet-more', 'activeWhenOther' => true),
		);
	}

	/**
	 * Admin modules shown in the mobile "Plus" sheet (everything not in the tab bar).
	 * @return array sections with label + flat links
	 */
	public function moreSections()
	{
		if (!$this->isAdmin()) {
			return array();
		}
		$out = array();
		foreach ($this->sections() as $section) {
			foreach ($section['entries'] as $entry) {
				if (!empty($entry['items'])) {
					$out[] = array('label' => $entry['label'], 'icon' => $entry['icon'], 'items' => $entry['items']);
				}
			}
		}
		return $out;
	}

	/**
	 * Generic header actions for admin CRUD screens that do not render their own:
	 * "Ajouter" on index, "Modifier" on view. Admin only; screens with their own buttons are not listed.
	 * @return array of array(label, icon, url, primary)
	 */
	public function pageActions()
	{
		if (!$this->isAdmin()) {
			return array();
		}
		$add = array(
			'roles' => 'Nouveau rôle', 'sites' => 'Nouveau site', 'villes' => 'Nouvelle ville',
			'chambres' => 'Nouvelle chambre', 'voitures' => 'Nouveau véhicule', // hotelprices/add needs a hotel id: added from the hotel page
			'cartecarburants' => 'Nouvelle carte carburant', 'tagjawazs' => 'Nouveau badge Jawaz',
			'referentiels' => 'Nouveau prix de référence', 'appartements' => 'Nouvel appartement',
		);
		$editOnView = array('roles', 'sites', 'villes', 'hotelprices', 'voitures', 'cartecarburants', 'tagjawazs', 'referentiels', 'users');
		$c = strtolower($this->request->params['controller']);
		$a = strtolower($this->request->params['action']);
		$pass = isset($this->request->params['pass'][0]) ? $this->request->params['pass'][0] : null;
		if ($a === 'index' && isset($add[$c])) {
			return array(array('label' => $add[$c], 'icon' => 'plus', 'url' => array('controller' => $c, 'action' => 'add'), 'primary' => true));
		}
		if ($a === 'view' && $pass !== null && in_array($c, $editOnView, true)) {
			return array(array('label' => 'Modifier', 'icon' => 'pencil', 'url' => array('controller' => $c, 'action' => 'edit', $pass), 'primary' => false));
		}
		return array();
	}

	/* ---------- active state ---------- */

	/** @return string controller/action of the current request */
	protected function here()
	{
		return strtolower($this->request->params['controller'] . '/' . $this->request->params['action']);
	}

	/**
	 * Is this link the current page? Exact match first; otherwise a link that
	 * declares its controller as "owned" lights up for that controller's other pages.
	 */
	public function isActive(array $entry)
	{
		$here = $this->here();
		$target = strtolower($entry['url']['controller'] . '/' . $entry['url']['action']);
		if ($here === $target) {
			return true;
		}
		if (!empty($entry['owns']) && !$this->hasExactMatch()) {
			return in_array(strtolower($this->request->params['controller']), $entry['owns'], true);
		}
		return false;
	}

	/** @return bool */
	public function groupActive(array $group)
	{
		foreach ($group['items'] as $item) {
			if ($this->isActive($item)) {
				return true;
			}
		}
		return false;
	}

	/** @return bool */
	public function tabActive(array $tab)
	{
		if (empty($tab['match'])) {
			return false;
		}
		$here = $this->here();
		$controller = strtolower($this->request->params['controller']);
		foreach ($tab['match'] as $m) {
			if ($m === $here || $m === $controller) {
				return true;
			}
		}
		return false;
	}

	/** Is any non-sheet tab active? (otherwise the "Plus" tab carries the state) */
	public function anyTabActive()
	{
		foreach ($this->tabs() as $tab) {
			if (isset($tab['type']) && $tab['type'] === 'link' && $this->tabActive($tab)) {
				return true;
			}
		}
		return false;
	}

	protected $_exact = null;

	/** @return bool whether some rail link matches the current action exactly */
	protected function hasExactMatch()
	{
		if ($this->_exact !== null) {
			return $this->_exact;
		}
		$here = $this->here();
		$this->_exact = false;
		foreach ($this->sections() as $section) {
			foreach ($section['entries'] as $entry) {
				$links = !empty($entry['items']) ? $entry['items'] : array($entry);
				foreach ($links as $l) {
					if (strtolower($l['url']['controller'] . '/' . $l['url']['action']) === $here) {
						$this->_exact = true;
						return true;
					}
				}
			}
		}
		return false;
	}

	/* ---------- builders ---------- */

	protected function link($label, $icon, $controller, $action, array $owns = array())
	{
		return array('label' => $label, 'icon' => $icon, 'url' => array('controller' => $controller, 'action' => $action), 'owns' => $owns);
	}

	protected function group($label, $icon, array $items)
	{
		return array('label' => $label, 'icon' => $icon, 'items' => $items);
	}

	protected function tab($label, $icon, array $url, array $match)
	{
		return array('type' => 'link', 'label' => $label, 'icon' => $icon, 'url' => $url, 'match' => $match);
	}
}
