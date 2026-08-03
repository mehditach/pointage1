<?php

App::uses('AppController', 'Controller');
App::import('Controller', 'users');

/**
 * Planings Controller
 *
 * @property Planing $Planing
 * @property PaginatorComponent $Paginator
 */
class PlaningsController extends AppController
{
	public function beforeFilter()
	{
		parent::beforeFilter();

		// allow AJAX for getShiftInfo only
		$this->Auth->allow('getShiftInfo', 'deleteShift', 'getAllRefPlannings', 'addShift');
		if (isset($this->Security)) {
			$this->Security->unlockedActions = ['getShiftInfo', 'deleteShift', 'getAllRefPlannings', 'addShift'];
		}
	}
	public function deleteShift()
	{
		$this->autoRender = false; // do NOT render view
		$this->layout = false;     // avoid full layout
		$this->response->type('json');

		if ($this->request->is('post')) {
			$planingId = $this->request->data('shift_id');
			// debug($planingId); exit;

			if (!$planingId) {
				echo json_encode(['success' => false, 'error' => 'Paramètre manquant']);
				return;
			}

			if ($this->Planing->exists($planingId)) {
				if ($this->Planing->delete($planingId, true)) {
					echo json_encode(['success' => true, 'message' => 'Affectation supprimée']);
				} else {
					echo json_encode(['success' => false, 'error' => 'Échec de la suppression']);
				}
			} else {
				echo json_encode(['success' => false, 'error' => 'Shift introuvable']);
			}
		} else {
			echo json_encode(['success' => false, 'error' => 'Requête invalide']);
		}
	}

	// in PlaningsController.php
	public function getAllRefPlannings()
	{
		$this->autoRender = false;
		$this->response->type('json');

		// ensure the model is loaded (works in Cake2/3)
		$this->loadModel('Refplanning');

		$rows = $this->Refplanning->find('all', [
			'order' => ['Refplanning.id' => 'ASC']
		]);

		// extract the plain arrays (Cake2 Hash::extract, Cake3 use collection)
		$data = Hash::extract($rows, '{n}.Refplanning');

		echo json_encode(['success' => true, 'data' => $data]);
		return;
	}
	// In PlaningsController.php
	public function addShift()
	{
		$this->autoRender = false;
		$this->response->type('json');

		$data = $this->request->data;

		if (empty($data['user_id']) || empty($data['date'])) {
			echo json_encode(array('success' => false, 'error' => 'user_id et date sont requis'));
			return;
		}

		$planingData = array(
			'Planing' => array(
				'user_id' => $data['user_id'],
				'refplanning_id' => isset($data['refplanning_id']) ? $data['refplanning_id'] : null,
				'date' => $data['date'],
				'type' => isset($data['type']) ? $data['type'] : null,
				'heure_debut1' => isset($data['heure_debut1']) ? $data['heure_debut1'] : null,
				'heure_fin1' => isset($data['heure_fin1']) ? $data['heure_fin1'] : null
			)
		);

		$this->Planing->create();

		if ($this->Planing->save($planingData)) {
			echo json_encode(array('success' => true, 'message' => 'Shift ajouté avec succès'));
		} else {
			echo json_encode(array('success' => false, 'error' => 'Impossible d\'ajouter le shift'));
		}
	}


	public function getShiftInfo()
	{
		$this->autoRender = false;
		$this->response->type('json');

		$userId = isset($this->request->data['user_id']) ? $this->request->data['user_id'] : null;
		$date = isset($this->request->data['date']) ? $this->request->data['date'] : null;

		if (!$userId || !$date) {
			echo json_encode(['success' => false, 'error' => 'Paramètres manquants']);
			return;
		}

		// Fetch all shifts for this user and date
		$planings = $this->Planing->find('all', [
			'conditions' => [
				'Planing.user_id' => $userId,
				'Planing.date' => $date,
			],
			'fields' => ['Planing.id', 'Planing.refplanning_id', 'Planing.type', 'Planing.heure_debut1', 'Planing.heure_fin1']
		]);

		$data = [];
		foreach ($planings as $plan) {
			$refId = $plan['Planing']['refplanning_id'];
			$ref = $this->Planing->Refplanning->findById($refId);

			$data[] = [
				'planing_id' => $plan['Planing']['id'],
				'refplanning_id' => $refId,
				'code' => $ref ? $ref['Refplanning']['code'] : $plan['Planing']['type'],
				'start_hour' => $ref ? $ref['Refplanning']['start_hour'] : $plan['Planing']['heure_debut1'],
				'endhour' => $ref ? $ref['Refplanning']['endhour'] : $plan['Planing']['heure_fin1']
			];
		}

		if (!empty($data)) {
			echo json_encode(['success' => true, 'data' => $data]);
		} else {
			echo json_encode(['success' => false]);
		}
	}
	public function index($date_debut = "", $date_fin = null)
	{
		$this->Planing->recursive = 0;
		if (AuthComponent::user("type") == "Admin") {

			if (!isset($_GET["date"])) {
				$date_fin = date("Y-m-d");
				$date_debut = date('Y-m-d');
			} else {
				$date = explode("/", $_GET["date"]);
				if (count($date) > 1) {
					$date_debut = $date[0];
					$date_fin = $date[1];
				} else {
					$date_debut = $date[0];
					$date_fin = $date_debut;
				}
			}

			$this->set('planings', $this->Planing->find("all", array('conditions' => array("DATE(Planing.date) between '$date_debut' and '$date_fin' order by Planing.date asc"))));
		} else {
			$ids = $this->requestAction("/users/system_det_ids_employee_for_supervisor");
			$this->set('planings', $this->Planing->find("all", array("conditions" => array("Planing.user_id in ($ids)"))));
		}
	}

	public function calendar()
	{
		$this->Planing->recursive = 0;
		$users = $this->Planing->User->find("list");
		$uuu = array();
		$dontusepost = 0;
		if ($this->request->is('post')) {
			$str_data = implode(',', $this->request->data['user_id']);
			$plgs = $this->Planing->find("all", array("conditions" => array("Planing.user_id in(" . $str_data . ")")));
			$dontusepost = 1;
		} else
			$plgs = $this->Planing->find("all");
		$filtre = $this->filter($dontusepost);
		$planings = array();
		$i = 0;
		foreach ($plgs as $key => $value) {
			$planings[$i]['id'] = $value["Planing"]["id"];
			$planings[$i]['title'] = $value["User"]["name"];
			$planings[$i]['start'] = $value["Planing"]["date"] . " " . $value["Planing"]["heure_debut1"];
			$planings[$i]['end'] = $value["Planing"]["date"] . " " . $value["Planing"]["heure_fin1"];
			$planings[$i]['allDay'] = false;
			$i++;
		}
		$this->loadModel("Refplanning");
		$this->Refplanning->recursive = -1;
		$refplannings = $this->Refplanning->find("list", array("fields" => array("id", "code")));

		$planings = json_encode($planings);

		$this->set(compact('users', 'planings', "refplannings", "filtre"));
	}

	/**
	 * add method
	 *
	 * @return void
	 */

	public function addwithcalendar()
	{
		if ($this->request->is('post')) {
			//debug($this->request->data);exit();
			$this->loadModel("Refplanning");
			$off = array();
			if ($this->request->data['Planing']["dayoff"] != 0) {
				$this->loadModel("Dayoff");
				$off = $this->Dayoff->find("all");
			}

			$this->Refplanning->recursive = -1;
			$ref = $this->Refplanning->findById($this->request->data["Planing"]["refplanning_id"]);
			$date = $this->request->data["Planing"]["date_debut"];
			//$week = $this->request->data["Planing"]["nb"];
			//$enddate = date("Y-m-d", strtotime("+$week week", strtotime($date)));
			$enddate = $this->request->data["Planing"]["date_fin"];
			//echo "$date ::  $enddate<br>";
			$planing = array();
			foreach ($this->request->data["Planing"]["user_id"] as $k => $user_id) {

				$ps = $this->Planing->find("list", array("fields" => array("Planing.date", "Planing.id"), "conditions" => array("Planing.user_id" => $user_id)));

				for ($i = strtotime($date); $i <= strtotime($enddate); $i = strtotime('+1 day', $i)) {
					$planing["Planing"]["user_id"] = $user_id;
					$planing["Planing"]["heure_debut1"] = $ref["Refplanning"]["start_hour"];
					$planing["Planing"]["heure_fin1"] = $ref["Refplanning"]["endhour"];
					$planing["Planing"]["refplanning_id"] = $ref["Refplanning"]["id"];
					$planing["Planing"]["type"] = null;

					foreach ($this->request->data["Planing"]["jours"] as $kk => $jour) {
						if (date('N', $i) == $jour) {
							$planing["Planing"]["date"] = date('Y-m-d', $i);
							if (!isset($ps[$planing["Planing"]["date"]]))
								$this->Planing->create();
							else
								$this->Planing->id = $ps[$planing["Planing"]["date"]];
							try {
								foreach ($off as $f) {
									if ($f["Dayoff"]["date"] == $planing["Planing"]["date"]) {
										$planing["Planing"]["type"] = "HOL";
										$planing["Planing"]["heure_debut1"] = "00:00";
										$planing["Planing"]["heure_fin1"] = "00:00";
										$planing["Planing"]["refplanning_id"] = "";
										break;
									}
								}
								$this->Planing->save($planing);
							} catch (\Throwable $th) {
								//echo $th;}
							}
						}
					}
				}
			}
			$this->Session->setFlash(__('La planing à été enregistré'));
		}
		$this->redirect($this->referer());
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
		if (!$this->Planing->exists($id)) {
			throw new NotFoundException(__('Invalid planing'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->Planing->save($this->request->data)) {
				$this->Session->setFlash(__('La planing à été enregistré'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The planing could not be saved. Please, try again.'));
			}
		} else {
			$options = array('conditions' => array('Planing.' . $this->Planing->primaryKey => $id));
			$this->request->data = $this->Planing->find('first', $options);
		}
		$users = $this->Planing->User->find('list');
		$this->set(compact('users'));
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
		$this->Planing->id = $id;
		if (!$this->Planing->exists()) {
			throw new NotFoundException(__('Invalid planing'));
		}
		//$this->request->onlyAllow('post', 'delete');
		if ($this->Planing->delete()) {
			$this->Session->setFlash(__('Planing supprimer'));
		} else
			$this->Session->setFlash(__('Le planing n\'a pas été supprimer'));
		$this->redirect($this->referer());
	}


	function anomalies()
	{
		$anomalies = array();
		if ($this->request->is('post') || $this->request->is('put')) {
			//debug($this->request->data);exit();
			$ctr_users = new UsersController;
			$this->loadModel("Refplanning");
			$this->Refplanning->recursive = -1;
			$refplannings = $this->Refplanning->find("all");
			$date_debut = $this->request->data["Anomalie"]["date_debut"];
			$date_fin = $this->request->data["Anomalie"]["date_fin"];
			$ids = 0;
			foreach ($this->request->data["Anomalie"]["user_id"] as $k => $v)
				$ids = $ids . ",$v";
			$users = $this->requestAction("/users/system_get_pointage/$ids/$date_debut/$date_fin");
			$anomalies = array();
			foreach ($users as $u) {
				$n_user = $u["User"]["name"];
				$anomalies[$n_user] = array();
				foreach ($u["Etat"] as $date => $etats) {
					foreach ($etats as $etat) {
						$i = 0;
						$anomalies[$n_user][$date] = array();
						if ($etat["dates"] == "" && (!isset($etat["refplanning_id"]) || $etat["refplanning_id"] == ""))
							continue;
						//le gas ja f un jour non planifié 
						if ((!isset($etat["refplanning_id"]) || $etat["refplanning_id"] == "") && $etat["dates"] != "") {
							$anomalies[$n_user][$date][$i]["heur_correct"] = "-";
							$anomalies[$n_user][$date][$i]["heur_reel"] = $etat["dates"];
							$anomalies[$n_user][$date][$i]["ecart"] = "-";
							$anomalies[$n_user][$date][$i]["desc"] = "Présence en jour non planifié";
							continue;
						}
						$ref = $this->get_ref_planing($refplannings, $etat["refplanning_id"]);
						//le cas sat majach et kan planifié
						if ($etat["refplanning_id"] != "" && $etat["in"] == "" && $etat["out"] == "") {
							$anomalies[$n_user][$date][$i]["heur_correct"] = $ref["start_hour"];
							$anomalies[$n_user][$date][$i]["heur_reel"] = "-";
							$anomalies[$n_user][$date][$i]["ecart"] = "-";
							$anomalies[$n_user][$date][$i]["desc"] = "Absence";
							continue;
						}

						//sat n'a pas pointé f entré
						if ($etat["in"] == "" && $etat["out"] != "") {
							$anomalies[$n_user][$date][$i]["heur_correct"] = $ref["start_hour"];
							$anomalies[$n_user][$date][$i]["heur_reel"] = "-";
							$anomalies[$n_user][$date][$i]["ecart"] = "-";
							$anomalies[$n_user][$date][$i]["desc"] = "Présence sans pointé l'entrée";
							continue;
						}
						//sat n'a pas pointé f sorti
						if ($etat["in"] != "" && $etat["out"] == "") {
							$anomalies[$n_user][$date][$i]["heur_correct"] = $ref["endhour"];
							$anomalies[$n_user][$date][$i]["heur_reel"] = "-";
							$anomalies[$n_user][$date][$i]["ecart"] = "-";
							$anomalies[$n_user][$date][$i]["desc"] = "Présence sans pointé la sortie";
							continue;
						}
						//le reste
						if ($etat["in"] != "" && $etat["out"] != "") {
							//Entree
							$retard = $ctr_users->system_get_diff_hour($ref["start_hour"], $etat["in"], 1);

							//"/users/system_get_diff_hour/09:00/10:00/1");


							//Avant entree
							if ($retard < 0) {
								$anomalies[$n_user][$date][$i]["heur_correct"] = $ref["start_hour"];
								$anomalies[$n_user][$date][$i]["heur_reel"] = $etat["in"];
								$anomalies[$n_user][$date][$i]["ecart"] = $retard * -1 . " min";
								$anomalies[$n_user][$date][$i]["desc"] = "Présence avant l'entrée ";
								$i++;
							}
							//aprés entree
							if ($retard > 0) {
								$anomalies[$n_user][$date][$i]["heur_correct"] = $ref["start_hour"];
								$anomalies[$n_user][$date][$i]["heur_reel"] = $etat["in"];
								$anomalies[$n_user][$date][$i]["ecart"] = $retard . " min";
								$anomalies[$n_user][$date][$i]["desc"] = "Présence aprés l'entrée ";
								$i++;
							}

							//Sortie
							$retard = $ctr_users->system_get_diff_hour($ref["endhour"], $etat["out"], 1);
							//echo $etat["out"]." :: ".$ref["endhour"]." =>$retard <br>";
							//Avant entree
							if ($retard < 0) {
								$anomalies[$n_user][$date][$i]["heur_correct"] = $ref["endhour"];
								$anomalies[$n_user][$date][$i]["heur_reel"] = $etat["out"];
								$anomalies[$n_user][$date][$i]["ecart"] = $retard . " min";
								$anomalies[$n_user][$date][$i]["desc"] = "Présence avant sorite ";
								$i++;
							}
							//aprés entree
							if ($retard > 0) {
								$anomalies[$n_user][$date][$i]["heur_correct"] = $ref["endhour"];
								$anomalies[$n_user][$date][$i]["heur_reel"] = $etat["out"];
								$anomalies[$n_user][$date][$i]["ecart"] = $retard * -1 . " min";
								$anomalies[$n_user][$date][$i]["desc"] = "Présence aprés sortie ";
								$i++;
							}
						}
					}
				}
			}
		}
		//exit();
		$this->loadModel("User");
		$users = $this->User->find('list', array("conditions" => array("User.archive" => 1)));


		$this->set(compact("users", "anomalies"));
	}




	function get_ref_planing($refplannings, $search_id)
	{
		foreach ($refplannings as $ref) {
			if ($ref["Refplanning"]["id"] == $search_id)
				return $ref["Refplanning"];
		}
		$ref["start_hour"] = "";
		$ref["endhour"] = "";
		return $ref;
	}



	function filter($dontusepost = "")
	{
		$this->loadModel("User");
		if ($this->request->is('post') && $dontusepost != 1) {
			$genre = $situ = $contrat = $emploi = $type = $departement_id = " ";
			if ($this->request->data['genre'] != "0")
				$genre = " and LOWER(User.genre) = '" . strtolower($this->request->data['genre']) . "'";
			if ($this->request->data['situation_familiale'] != "0")
				$situ = " and LOWER(User.`situation_familiale`) = '" . strtolower($this->request->data['situation_familiale']) . "'";
			if ($this->request->data['type_contrat'] != "0")
				$contrat = " and LOWER(User.`type_contrat`) = '" . strtolower($this->request->data['type_contrat']) . "'";
			if ($this->request->data['Emploi_occupe'] != "0")
				$emploi = " and LOWER(User.`Emploi_occupe`) = '" . strtolower($this->request->data['Emploi_occupe']) . "'";
			if ($this->request->data['type'] != "0")
				$type = " and LOWER(User.type) = '" . strtolower($this->request->data['type']) . "'";
			if ($this->request->data['departement_id'] != "0")
				$departement_id = " and User.departement_id = '" . $this->request->data['departement_id'] . "'";

			$this->User->recursive = 0;
			if (AuthComponent::user("type") == "Admin")
				$super = " and 1=1 ";
			else
				$super = " and User.supervisor ='" . AuthComponent::user("id") . "'";

			$users = $this->User->find("list", array("conditions" => array("User.archive" => 1, "1=1 $genre $situ $contrat $emploi $type $departement_id $super")));

			echo json_encode($users);
			exit();
		}
		$this->User->recursive = -1;
		$uss = $this->User->find("all");
		$genre = $situ = $type_contrat = $Emploi_occupe = array("0" => "Choisissez");
		foreach ($uss as $t) {
			$genre[$t["User"]["genre"]] = $t["User"]["genre"];
			$situ[$t["User"]["situation_familiale"]] = $t["User"]["situation_familiale"];
			$type_contrat[$t["User"]["type_contrat"]] = $t["User"]["type_contrat"];
			$Emploi_occupe[$t["User"]["Emploi_occupe"]] = $t["User"]["Emploi_occupe"];
		}
		ksort($genre);
		ksort($situ);
		ksort($type_contrat);
		ksort($Emploi_occupe);
		$departements = $this->User->Departement->find('list');
		$departements[0] = "Choisissez";
		ksort($departements);

		$data = array();
		$data["genre"] = $genre;
		$data["situ"] = $situ;
		$data["type_contrat"] = $type_contrat;
		$data["Emploi_occupe"] = $Emploi_occupe;
		$data["departements"] = $departements;
		return $data;
	}




	function other()
	{
		if ($this->request->is('post')) {
			//debug($this->request->data);exit();
			$startdate = $this->request->data["Planing"]["date_debut"];
			$enddate = $this->request->data["Planing"]["date_fin"];
			for ($i = strtotime($startdate); $i <= strtotime($enddate); $i = strtotime('+1 day', $i)) {
				echo date('Y-m-d', $i) . "<br>";
				$planing = array();
				$planing["Planing"]["heure_debut1"] = "00:00";
				$planing["Planing"]["heure_fin1"] = "00:00";
				$planing["Planing"]["refplanning_id"] = "";
				$planing["Planing"]["type"] = $this->request->data["Planing"]["type"];
				$planing["Planing"]["user_id"] = $this->request->data["Planing"]["user_id"];
				$planing["Planing"]["date"] = date('Y-m-d', $i);
				$this->Planing->deleteAll(array("Planing.date" => date('Y-m-d', $i), "Planing.user_id" => $this->request->data["Planing"]["user_id"]));
				$this->Planing->create();
				$this->Planing->save($planing);
				$this->loadModel("Remarque");
			}
			$d = array();
			$d["Remarque"]["user_id"] = $this->request->data["Planing"]["user_id"];
			$d["Remarque"]["add_id"] = AuthComponent::user("id");
			$d["Remarque"]["com"] = AuthComponent::user("name") . " à ajouter un planing de " . $planing["Planing"]["type"] . " le : " . date("d-m-Y H:i:s") . " de $startdate à $enddate";
			$this->Remarque->create();
			$this->Remarque->save($d);
			$this->Session->setFlash(__('La demande à été enregistré'));
			return $this->redirect(array('action' => 'other'));
		}
		$this->loadModel("User");
		$this->loadModel("Typerh");
		$type_rh = $this->Typerh->find("list", array('fields' => array("Typerh.code", "Typerh.name")));
		$usersRaw = $this->User->find("all", array(
			'conditions' => array("User.archive=1"),
			'fields' => array('User.id', 'User.name', 'User.mat_client')
		));
		$userOptions = array();
		foreach ($usersRaw as $u) {
			$mat = !empty($u['User']['mat_client']) ? ' — ' . $u['User']['mat_client'] : '';
			$userOptions[$u['User']['id']] = $u['User']['name'] . $mat;
		}
		$this->set("userOptions", $userOptions);
		$this->set("type_rh", $type_rh);
	}



	function add_with_excel()
	{
		if ($this->request->is('post')) {
			//debug($this->request->data);exit();
			$data = $this->request->data["Planing"]["file"];
			$datedebut = $this->request->data["Planing"]["date"];
			$datedebut = $this->request->data["Planing"]["date"];

			// Convert from dd/mm/yyyy → Y-m-d
			if (!empty($datedebut)) {
				$dateObj = DateTime::createFromFormat('d/m/Y', $datedebut);
				if ($dateObj) {
					$datedebut = $dateObj->format('Y-m-d');
				}
			}

			$image = '';
			$file = $data['tmp_name'];
			$date = date('H-i-s');
			if (!empty($file)) {
				$ext = explode(".", $data['name']);
				$ext = $ext[count($ext) - 1];
				$image = $date . '' . rand() . ".$ext";
				move_uploaded_file($file, "files/" . $image);
			}

			require_once 'SimpleXLSX.php';
			$this->loadModel("User");
			$this->loadModel("Refplanning");
			$this->loadModel("Typerh");
			$this->Typerh->recursive = -1;
			$this->User->recursive = -1;
			$this->Refplanning->recursive = -1;
			$refplannings = $this->Refplanning->find("all");
			$allplanings_rh = $this->Typerh->find("all");

			foreach ($allplanings_rh as $rh) {
				$p = array();
				$p["Refplanning"]["id"] = "";
				$p["Refplanning"]["code"] = $rh["Typerh"]["code"];
				$p["Refplanning"]["start_hour"] = "00:00";
				$p["Refplanning"]["endhour"] = "00:00";
				$refplannings[] = $p;
			}

			$users = $this->User->find('list', array("fields" => array("User.mat", "User.id")));

			if ($xlsx = SimpleXLSX::parse(WWW_ROOT . "files/$image")) {
				$jj = 0;
				$dates = array();
				foreach ($xlsx->rows() as $data) {
					$jj++;
					if ($jj == 1 || $jj == 2) {
						continue;
					}
					if (isset($users[$data[0]])) {
						$date = $datedebut;
						for ($i = 5; $i < count($data); $i++) {
							$ref = array();
							foreach ($refplannings as $value) {
								if (strtolower($value["Refplanning"]["code"]) == strtolower(trim($data[$i]))) {
									$ref = $value["Refplanning"];
									break;
								}
							}
							if (empty($ref))
								continue;
							$planing = array();
							$planing["Planing"]["user_id"] = $users[$data[0]];
							$planing["Planing"]["date"] = $date;
							$this->Planing->deleteAll(array("Planing.date" => $date, "Planing.user_id" => $users[$data[0]]));
							$planing["Planing"]["refplanning_id"] = $ref["id"];
							$planing["Planing"]["type"] = $ref["code"];
							$planing["Planing"]["heure_debut1"] = $ref["start_hour"];
							$planing["Planing"]["heure_fin1"] = $ref["endhour"];

							$this->Planing->create();
							$this->Planing->save($planing);
							$date = date('Y-m-d', strtotime($date . ' + 1 days'));
						}
					}
				}
			}
		}
		$this->Session->setFlash("La mise à jour de planification est bien enregistré !!");
		return $this->redirect($this->referer());
	}


	public function importPlaningsFromExcel()
	{
		$this->autoRender = false;
		$this->response->type('application/json');

		$file = isset($_FILES['excel_file']) ? $_FILES['excel_file'] : null;

		if (empty($file) || $file['error'] !== 0) {
			echo json_encode(['success' => false, 'message' => 'Fichier manquant']);
			return;
		}

		require_once 'SimpleXLSX.php';
		$this->loadModel('User');
		$this->loadModel('Typerh');

		$tmp      = $file['tmp_name'];
		$inserted = 0;
		$errors   = [];

		if ($xlsx = SimpleXLSX::parse($tmp)) {
			$jj = 0;
			foreach ($xlsx->rows() as $row) {
				$jj++;
				if ($jj == 1) continue; // skip header

				$matricule  = trim($row[0]);
				$typeCode   = strtoupper(trim($row[2]));
				$date_debut = trim($row[3]);
				$date_fin   = trim($row[4]);

				if (empty($matricule) || empty($typeCode) || empty($date_debut) || empty($date_fin)) continue;

				// ✅ Find user by mat or mat_client
				$user = $this->User->find('first', [
					'conditions' => [
						'OR' => [
							'User.mat'        => $matricule,
							'User.mat_client' => $matricule
						],
						'User.archive' => 1
					]
				]);

				if (empty($user)) {
					$errors[] = "Matricule introuvable: $matricule";
					continue;
				}

				$user_id = (int)$user['User']['id'];

				// ✅ Find or create TypeRH
				$typerh = $this->Typerh->find('first', [
					'conditions' => ['Typerh.code' => $typeCode]
				]);

				if (empty($typerh)) {
					$this->Typerh->create();
					$this->Typerh->save([
						'Typerh' => [
							'code'    => $typeCode,
							'name'    => $typeCode,
							'color'   => '#cccccc',
							'rapport' => 0
						]
					]);
				}

				// ✅ Insert planning for each day in range
				for ($i = strtotime($date_debut); $i <= strtotime($date_fin); $i = strtotime('+1 day', $i)) {
					$date = date('Y-m-d', $i);

					$planing = [
						'Planing' => [
							'heure_debut1'    => '00:00',
							'heure_fin1'      => '00:00',
							'refplanning_id'  => '',
							'type'            => $typeCode,
							'user_id'         => $user_id,
							'date'            => $date
						]
					];

					$this->Planing->deleteAll([
						'Planing.date'    => $date,
						'Planing.user_id' => $user_id
					]);
					$this->Planing->create();
					$this->Planing->save($planing);
				}

				// ✅ Save remarque
				$this->loadModel('Remarque');
				$d = [
					'Remarque' => [
						'user_id' => $user_id,
						'add_id'  => AuthComponent::user('id'),
						'com'     => AuthComponent::user('name') . " a importé un planning de $typeCode du $date_debut au $date_fin"
					]
				];
				$this->Remarque->create();
				$this->Remarque->save($d);

				$inserted++;
			}
		}

		echo json_encode(['success' => true, 'inserted' => $inserted, 'errors' => $errors]);
	}
}
