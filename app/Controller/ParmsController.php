<?php

App::uses('AppController', 'Controller');
App::import('Controller', 'users');


/**
 * Parms Controller
 *
 * @property Parm $Parm
 * @property PaginatorComponent $Paginator
 */
class ParmsController extends AppController
{

	function beforeFilter()
	{
		parent::beforeFilter();
		$this->Auth->allow("login", "sendmail", "send_mail_absence_now", 'send_mail_retard', "send_mail_fin_contrat", "send_mail_fin_Laisser_passer");
	}

	function login()
	{

		$titre = __('Connexion');
		$this->set(compact('titre'));

		if ($this->request->is('post')) {
			if ($this->Auth->login()) {

				if (AuthComponent::user("archive") == -1 && AuthComponent::user("type") != "Admin") {
					$this->Session->setFlash("Erreur compte bloqué");
					$this->redirect(array('action' => 'login'));
				}


				if (AuthComponent::user("type") == "Employee")
					$this->redirect(array('action' => 'login'));
				else
					$this->redirect(array('action' => 'dashboard_appmobile'));
			} else
				$this->Session->setFlash(__('Identifiant ou mot de passe incorrect'));
		}
		$this->layout = 'login';
	}




	/**
	 * index method
	 *
	 * @return void
	 */
	public function index()
	{
		$this->Parm->recursive = 0;
		$this->set('parms', $this->Parm->find("all"));
	}

	function system_get_param()
	{
		//$param = $this->Parm->find("first");
		//$this->Session->write("param", $param["Parm"]);
		$param = $this->Session->read('param');
		if (empty($param)) {
			$param = $this->Parm->find("first");
			$this->Session->write("param", $param["Parm"]);
		}
		return $param;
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
		if (!$this->Parm->exists($id)) {
			throw new NotFoundException(__('Invalid parm'));
		}
		$options = array('conditions' => array('Parm.' . $this->Parm->primaryKey => $id));
		$this->set('parm', $this->Parm->find('first', $options));
	}

	/**
	 * add method
	 *
	 * @return void
	 */
	public function add()
	{
		if ($this->request->is('post')) {
			$this->Parm->create();
			if ($this->Parm->save($this->request->data)) {
				$this->Session->setFlash(__('La parm à été enregistré'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__("La parm  n'a pas pu être sauvée. S'il vous plaît essayer à nouveau."));
			}
		}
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
		if (!$this->Parm->exists($id)) {
			throw new NotFoundException(__('Invalid parm'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->Parm->save($this->request->data)) {
				$this->Session->setFlash(__('La parm à été enregistré'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The parm could not be saved. Please, try again.'));
			}
		} else {
			$options = array('conditions' => array('Parm.' . $this->Parm->primaryKey => $id));
			$this->request->data = $this->Parm->find('first', $options);
		}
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
		$this->Parm->id = $id;
		if (!$this->Parm->exists()) {
			throw new NotFoundException(__('Invalid parm'));
		}
		$this->request->onlyAllow('post', 'delete');
		if ($this->Parm->delete()) {
			$this->Session->setFlash(__('La Parm à été supprimer'));
			return $this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Parm was not deleted'));
		return $this->redirect(array('action' => 'index'));
	}


	function get_heure_from_min($heure = 0)
	{
		$h = intval($heure / 60);
		if ($h < 10)
			$h = "0$h";
		$min = $heure % 60;
		if ($min < 10)
			$min = "0$min";
		//echo $heure." :::::: $h:$min";exit();
		return "$h:$min";
	}


	function dashboard($date = null)
	{
		if ($this->request->is('post') || $this->request->is('put')) {
			$date = $this->request->data["date"];
		} else {
			$date = date('Y-m-d'); // Just the date, not time
		}

		$userss = new UsersController;
		$this->loadModel("User");
		$this->loadModel("Departement");
		$this->loadModel("Pointage");

		if (AuthComponent::user("type") == "Admin")
			$users = $this->User->find("list", array("conditions" => array("User.archive=1")));
		else
			$users = $this->User->find("list", array("conditions" => array("User.archive" => 1, "User.supervisor" => AuthComponent::user("id"))));

		$ids = AuthComponent::user("id");
		foreach ($users as $k => $v) {
			$ids = "$ids,$k";
		}

		// FIXED: Filter pointages by DATE and get only entry records (etat = 0)
		$pointages = $this->Pointage->find("all", array(
			"conditions" => array(
				"Pointage.user_id in($ids)",
				"Pointage.archive" => 1,
				"DATE(Pointage.date)" => $date,
				"Pointage.etat" => 0  // Only entry pointages
			),
			"order" => array("Pointage.date" => "DESC")
		));

		$presents = $users_non_pointu_sortie = array();
		$id_user_present = array();

		foreach ($pointages as $p) {
			$user_id = $p["Pointage"]["user_id"];

			// Check if this user has an exit pointage (etat = 1) after this entry
			$exit_pointage = $this->Pointage->find("first", array(
				"conditions" => array(
					"Pointage.user_id" => $user_id,
					"DATE(Pointage.date)" => $date,
					"Pointage.etat" => 1,
					"Pointage.date >" => $p["Pointage"]["date"]
				),
				"order" => array("Pointage.date" => "ASC")
			));

			// If no exit found, user is still present
			if (empty($exit_pointage)) {
				$to_time = strtotime(date('Y-m-d H:i:s')); // Current time
				$from_time = strtotime($p["Pointage"]["date"]);
				$min = round(abs($to_time - $from_time) / 60, 0);

				// Check if present for more than 10 hours (600 minutes)
				if ($min > 600) {
					$users_non_pointu_sortie[$user_id] = array(
						'id' => $p["User"]["id"],
						'name' => $p["User"]["name"],
						'in' => $p["Pointage"]["date"],
						'min' => $min
					);
				} else {
					$presents[$user_id] = $p;
					$presents[$user_id]["Pointage"]["min"] = $min;
				}
			}
		}

		$userspresent = array();
		$departements = $this->Departement->find("list", array("conditions" => array("Departement.id not in (36,37)")));

		foreach ($presents as $k => $v) {
			$dept = $departements[$v["User"]["departement_id"]];
			$fonction = $v["User"]["Emploi_occupe"];
			$id = $v["User"]["id"];
			$name = $v["User"]["name"];
			$in = $v["Pointage"]["date"];

			if (!isset($userspresent[$dept])) {
				$userspresent[$dept] = array();
			}
			if (!isset($userspresent[$dept][$fonction])) {
				$userspresent[$dept][$fonction] = array(
					'nbr' => 0,
					'users' => array()
				);
			}
			$userspresent[$dept][$fonction]['nbr']++;
			$userspresent[$dept][$fonction]['users'][] = array(
				'id' => $id,
				'name' => $name,
				'min' => $v["Pointage"]["min"],
				'in' => $in,
			);

			if (!isset($userspresent[$dept]["total"]))
				$userspresent[$dept]["total"] = 0;
			$userspresent[$dept]["total"]++;
		}

		// Initialize departments and functions with 0 values
		$userss = $this->User->find("list", array("fields" => array("User.Emploi_occupe", "User.Emploi_occupe")));
		foreach ($departements as $k => $dept) {
			foreach ($userss as $key => $fonction) {
				if (!isset($userspresent[$dept]))
					$userspresent[$dept]["total"] = 0;
				if (!isset($userspresent[$dept][$fonction]))
					$userspresent[$dept][$fonction]['nbr'] = 0;
			}
		}

		$this->set(compact("departements", "userspresent", "users_non_pointu_sortie"));
	}




	function sendmail($mail = "godsneek@hotmail.com")
	{
		$date_debut = date('Y-m-01');
		$date_fin = date('Y-m-t');
		$date = date('Y-m-d');
		$cumule = 3;
		$this->send_mail_fin_Laisser_passer($mail, $date);
		$this->send_mail_fin_contrat($mail, $date);
		$this->send_mail_absence_now($mail, $date);
		$this->send_mail_retard($cumule, $mail, $date_debut, $date_fin);
		exit();
	}


	function send_mail_absence_now($mail, $date)
	{
		$this->loadModel("User");
		$users = $this->User->find('list', array("conditions" => array("User.archive=1")));
		$ids = 0;
		foreach ($users as $k => $v) {
			$ids = $ids . "," . $k;
		}
		$userss = new UsersController;
		$users = $userss->system_get_pointage($ids, $date, $date);
		$titre = "Absence : (AB) le $date";
		$message = "";
		foreach ($users as $user) {
			$absent = $user["datauser"]["etat"]["A"];
			if ($absent != 0) {
				$message = $message . "L'opérateur (" . $user["User"]["Emploi_occupe"] . ")  " . $user["User"]["Emploi_occupe"] . ", Le $date, est abscent aujourd'hui. ";
			}
		}
		App::uses('CakeEmail', 'Network/Email');

		if ($message != "") {
			$Email = new CakeEmail();
			$Email->to($mail);
			$Email->from('no-replay@2sdata.ma');
			$Email->subject($titre);
			$Email->send($message);
		}
		return 0;
	}


	function send_mail_retard($cumule, $mail, $date_debut, $date_fin)
	{
		$this->loadModel("User");
		$users = $this->User->find('list', array("conditions" => array("User.archive=1")));
		$ids = 0;
		foreach ($users as $k => $v) {
			$ids = $ids . "," . $k;
		}
		$userss = new UsersController;
		$users = $userss->system_get_pointage($ids, $date_debut, $date_fin);
		$titre_retard = "Retard $cumule fois par mois : (CR)";
		$titre_absence = "Absence $cumule fois Par mois : (CAB) ";
		$message = "";
		$message_absence = "";
		foreach ($users as $user) {
			$retard = $user["datauser"]["etat"]["RT"];
			$absent = $user["datauser"]["etat"]["A"];
			if ($retard >= $cumule || $absent >= $cumule) {
				$dates = "";
				$dates_absence = "";
				foreach ($user["Etat"] as $date => $v) {
					if ($v[0]["etat"] == "RT" && $retard >= $cumule) {
						$dates = $dates . "\n- le $date Entrée :" . $v[0]["in"] . " durée de retard : " . $v[0]["late_in"] . " min";
					}
					if ($v[0]["etat"] == "A" && $absent >= $cumule) {
						$dates_absence = $dates_absence . "\n - le $date\n";
					}
				}
				if ($dates != "") {
					$message = $message . "\n L'opérateur " . $user["User"]["name"] . " a cumulé $retard retard durant le mois " . date("m") . " ,  les retrards sont réparties comme suit : \n $dates \n\n\n";
				}
				if ($dates_absence != "") {
					$message_absence = $message_absence . "\n L'opérateur " . $user["User"]["name"] . " a cumulé $retard absence durant le mois " . date("m") . " ,  les absences sont réparties comme suit : \n $dates_absence \n\n\n";
				}
			}
		}


		if ($message != "") {
			$Email = new CakeEmail();
			$Email->to($mail);
			$Email->from('no-replay@2sdata.ma');
			$Email->subject($titre_retard);
			$Email->send($message);
		}
		if ($message_absence != "") {
			$Email = new CakeEmail();
			$Email->to($mail);
			$Email->from('no-replay@2sdata.ma');
			$Email->subject($titre_absence);
			$Email->send($message_absence);
		}
		return 0;
	}


	function send_mail_fin_contrat($mail, $date)
	{
		$this->loadModel("User");
		$this->User->recursive = -1;
		$date = date('Y-m-d', strtotime('+30 days', strtotime($date)));
		$users = $this->User->find('all', array("conditions" => array("User.archive=1", "User.date_fin_emboche" => $date)));
		$titre = "Fin de contrat";
		$message = "";
		foreach ($users as $user) {
			$message = $message . "\n Le contrat signé par Mr " . $user["User"]["name"] . " sera expiré après un mois le $date .\n\n";
		}

		if ($message != "") {
			App::uses('CakeEmail', 'Network/Email');
			$Email = new CakeEmail();
			$Email->to($mail);
			$Email->from('no-replay@2sdata.ma');
			$Email->subject($titre);
			$Email->send($message);
		}
		return 0;
	}


	function send_mail_fin_Laisser_passer($mail, $date)
	{
		$this->loadModel("User");
		$this->User->recursive = -1;
		$date = date('Y-m-d', strtotime('+10 days', strtotime($date)));
		$users = $this->User->find('all', array("conditions" => array("User.archive=1", "User.fin_badge" => $date)));
		$titre = "Laisser passé (TA)";
		$message = "";
		foreach ($users as $user) {
			$message = $message . "\n Le Laisser passeé de Mr " . $user["User"]["name"] . " sera expiré après 10 jours le $date .\n\n";
		}

		if ($message != "") {
			App::uses('CakeEmail', 'Network/Email');
			$Email = new CakeEmail();
			$Email->to($mail);
			$Email->from('no-replay@2sdata.ma');
			$Email->subject($titre);
			$Email->send($message);
		}
		return 0;
	}



	function dashboard_appmobile()
	{
		if ($this->request->is('post') || $this->request->is('put')) {
			$date = $this->request->data["date"];
		} else
			$date = date('Y-m-d H:i:s');
		// echo $date;exit();
		$userss = new UsersController;
		$this->loadModel("User");
		$this->loadModel("Departement");
		$this->loadModel("Pointage");
		//$this->Pointage->recursive=-1;
		if (AuthComponent::user("type") == "Admin")
			$users = $this->User->find("list", array("conditions" => array("User.archive=1")));
		else
			$users = $this->User->find("list", array("conditions" => array("User.archive" => 1, "User.supervisor" => AuthComponent::user("id"))));
		$ids = AuthComponent::user("id");
		foreach ($users as $k => $v) {
			$ids = "$ids,$k";
		}

		$pointages = $this->Pointage->find("all", array("conditions" => array("Pointage.user_id in($ids)", "Pointage.archive" => 1, "Pointage.date >= DATE_SUB('$date', INTERVAL 16 HOUR) and Pointage.date < '$date' order by Pointage.id asc")));

		// $pointages = $this->Pointage->find('all', 
		//  	array('conditions' => array(
		//  	'Pointage.user_id IN' => array($ids),
		// 	        'Pointage.archive' => 1,
		// 	        "Pointage.date >= DATE_SUB('$date', INTERVAL 16 HOUR)",
		// 	        "Pointage.date <= DATE_ADD('$date', INTERVAL 8 HOUR)"
		// 	    ),
		// 	    'order' => 'Pointage.id ASC'
		// 	));

		$presents = $users_non_pointu_sortie = array();
		//debug($pointages);
		foreach ($pointages as $p) {
			if ($p["Pointage"]["etat"] == 1) {
				$kain = 0;
				foreach ($pointages as $pp) {
					if ($p["Pointage"]["user_id"] == $pp["Pointage"]["user_id"] && $pp["Pointage"]["etat"] == 0) {
						$kain = 1;
						break;
					}
				}
				if ($kain == 0) {
					$to_time = strtotime($date);
					$from_time = strtotime($p["Pointage"]["date"]);
					$min = round(abs($to_time - $from_time) / 60, 0);
					$p["Pointage"]["min"] = $min;


					if ($min >= 720)
						$users_non_pointu_sortie[] = $p["User"];
					else
						$presents[] = $p;
				}
			}
		}


		$userspresent = array();
		$departements = $this->Departement->find("list", array("conditions" => array("Departement.id not in (36,37)")));
		foreach ($presents as $k => $v) {
			$dept = $departements[$v["User"]["departement_id"]];
			$fonction = $v["User"]["Emploi_occupe"];
			$id = $v["User"]["id"];
			$name = $v["User"]["name"];
			$in = $v["Pointage"]["date"];
			if (!isset($userspresent[$dept])) {
				$userspresent[$dept] = array();
			}

			if (!isset($userspresent[$dept][$fonction])) {
				$userspresent[$dept][$fonction] = array(
					'nbr' => 0,
					'users' => array()
				);
			}
			$userspresent[$dept][$fonction]['nbr']++;
			$userspresent[$dept][$fonction]['users'][] = array(
				'id' => $id,
				'name' => $name,
				'min' => $v["Pointage"]["min"],
				'in' => $in,
			);
			if (!isset($userspresent[$dept]["total"]))
				$userspresent[$dept]["total"] = 0;
			$userspresent[$dept]["total"] = $userspresent[$dept]["total"] + 1;
		}

		//hado les fonction et les departement li fihom 0 bach yban fihom 0 
		$userss = $this->User->find("list", array("fields" => array("User.Emploi_occupe", "User.Emploi_occupe")));
		foreach ($departements as $k => $dept) {
			foreach ($userss as $key => $fonction) {
				if (!isset($userspresent[$dept]))
					$userspresent[$dept]["total"] = 0;
				if (!isset($userspresent[$dept][$fonction]))
					$userspresent[$dept][$fonction]['nbr'] = 0;
			}
		}
		$this->set(compact("departements", "userspresent", "users_non_pointu_sortie"));
		$this->layout = 'login';
	}
}
