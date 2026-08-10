<?php
App::uses('AppController', 'Controller');
App::uses('Heursup', 'Model');

/**
 * Heursups Controller — import / manage monthly heures_sup (period 21→20)
 *
 * @property Heursup $Heursup
 */
class HeursupsController extends AppController
{
	public $uses = array('Heursup', 'User');

	public function index()
	{
		$date = !empty($this->request->query['date'])
			? $this->request->query['date']
			: date('Y-m-d');

		list($date_debut, $date_fin) = $this->Heursup->periodFromDate($date);

		$heursups = $this->Heursup->find('all', [
			'conditions' => [
				'Heursup.user_id >' => 0,
				'Heursup.date_debut' => $date_debut,
				'Heursup.date_fin' => $date_fin,
			],
			'order' => ['Heursup.id' => 'DESC'],
			'recursive' => 0
		]);

		$users = $this->User->find('list', [
			'conditions' => ['User.archive' => 1],
			'order' => 'User.name ASC'
		]);

		$this->set(compact('heursups', 'users', 'date', 'date_debut', 'date_fin'));
	}

	public function add()
	{
		$this->autoRender = false;
		$this->response->type('application/json');

		if (!$this->request->is('post')) {
			echo json_encode(['success' => false, 'message' => 'Méthode invalide']);
			return;
		}

		$heures   = $this->request->data('heures');
		$ref_date = $this->request->data('date');
		$user_ids = $this->request->data('user_ids');

		if ($heures === null || $heures === '' || empty($ref_date) || empty($user_ids)) {
			echo json_encode(['success' => false, 'message' => 'Données manquantes']);
			return;
		}

		$heures = (float)str_replace(',', '.', $heures);
		if ($heures < 0) {
			echo json_encode(['success' => false, 'message' => 'Heures invalides']);
			return;
		}

		list($date_debut, $date_fin) = $this->Heursup->periodFromDate($ref_date);

		foreach ((array)$user_ids as $user_id) {
			$user_id = (int)$user_id;
			if ($user_id <= 0) {
				continue;
			}

			$existing = $this->Heursup->find('first', [
				'conditions' => [
					'Heursup.user_id' => $user_id,
					'Heursup.date_debut' => $date_debut,
					'Heursup.date_fin' => $date_fin,
				],
				'recursive' => -1
			]);

			$data = [
				'user_id' => $user_id,
				'heures' => $heures,
				'date_debut' => $date_debut,
				'date_fin' => $date_fin,
				'name' => 'HS ' . $date_debut . ' / ' . $date_fin,
			];

			if (!empty($existing)) {
				$this->Heursup->id = $existing['Heursup']['id'];
				$this->Heursup->save($data);
			} else {
				$this->Heursup->create();
				$this->Heursup->save($data);
			}
		}

		echo json_encode([
			'success' => true,
			'date_debut' => $date_debut,
			'date_fin' => $date_fin,
		]);
	}

	public function delete($id = null)
	{
		$this->autoRender = false;
		$this->response->type('application/json');

		if (!$this->request->is('post') && !$this->request->is('delete')) {
			echo json_encode(['success' => false, 'message' => 'Méthode invalide']);
			return;
		}

		$heursup = $this->Heursup->findById($id);
		if (empty($heursup)) {
			echo json_encode(['success' => false, 'message' => 'Introuvable']);
			return;
		}

		$this->Heursup->delete($id);
		echo json_encode(['success' => true]);
	}

	public function addFromExcel()
	{
		$this->autoRender = false;
		$this->response->type('application/json');

		if (!$this->request->is('post')) {
			echo json_encode(['success' => false, 'message' => 'Méthode invalide']);
			return;
		}

		$ref_date = isset($_POST['date']) ? trim($_POST['date']) : '';
		$file     = isset($_FILES['excel_file']) ? $_FILES['excel_file'] : null;

		if (empty($ref_date) || empty($file) || empty($file['tmp_name'])) {
			echo json_encode(['success' => false, 'message' => 'Données manquantes']);
			return;
		}

		list($date_debut, $date_fin) = $this->Heursup->periodFromDate($ref_date);

		require_once 'SimpleXLSX.php';

		$inserted = 0;
		$updated  = 0;
		$skipped  = 0;

		if ($xlsx = SimpleXLSX::parse($file['tmp_name'])) {
			$jj = 0;
			foreach ($xlsx->rows() as $row) {
				$jj++;
				if ($jj == 1) {
					continue;
				}

				$matricule = isset($row[0]) ? trim((string)$row[0]) : '';
				$heuresRaw = isset($row[1]) ? trim((string)$row[1]) : '';

				if ($matricule === '' || $heuresRaw === '') {
					$skipped++;
					continue;
				}

				$heures = (float)str_replace(',', '.', $heuresRaw);
				if ($heures < 0) {
					$skipped++;
					continue;
				}

				$user = $this->User->find('first', [
					'conditions' => [
						'User.mat_client' => $matricule,
						'User.archive' => 1
					],
					'recursive' => -1
				]);

				if (empty($user)) {
					$skipped++;
					continue;
				}

				$user_id = (int)$user['User']['id'];

				$existing = $this->Heursup->find('first', [
					'conditions' => [
						'Heursup.user_id' => $user_id,
						'Heursup.date_debut' => $date_debut,
						'Heursup.date_fin' => $date_fin,
					],
					'recursive' => -1
				]);

				$data = [
					'user_id' => $user_id,
					'heures' => $heures,
					'date_debut' => $date_debut,
					'date_fin' => $date_fin,
					'name' => 'HS ' . $date_debut . ' / ' . $date_fin,
				];

				if (!empty($existing)) {
					$this->Heursup->id = $existing['Heursup']['id'];
					$this->Heursup->save($data);
					$updated++;
				} else {
					$this->Heursup->create();
					$this->Heursup->save($data);
					$inserted++;
				}
			}
		} else {
			echo json_encode(['success' => false, 'message' => 'Fichier Excel invalide']);
			return;
		}

		echo json_encode([
			'success' => true,
			'inserted' => $inserted,
			'updated' => $updated,
			'skipped' => $skipped,
			'date_debut' => $date_debut,
			'date_fin' => $date_fin,
		]);
	}

	/**
	 * Legacy statistique (kept for old reports using Refplanning slots)
	 */
	public function statistique($date_debut = null, $date_fin = null)
	{
		if (!isset($_GET["date"])) {
			$date_fin = date("Y-m-t");
			$date_debut = date('Y-m-01');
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
		$this->loadModel("User");
		$users = $this->User->find('list', array("conditions" => array("User.archive" => 1)));
		$ids = 0;
		foreach ($users as $k => $v) {
			$ids = $ids . "," . $k;
		}
		$datauser = $this->get_heur_sup($ids, $date_debut, $date_fin);
		$this->loadModel("Departement");
		$departements = $this->Departement->find("list");
		$datas = array();
		foreach ($datauser as $k => $v) {
			$datas[$departements[$v["User"]["departement_id"]]][] = $v;
		}
		$types = array("1" => "HN", "1.0" => "HS", "1.25" => "H1", "1.5" => "H2", "2" => "H3");
		$typesdisplay = array("1" => "H.NORM", "1.0" => "H.S.0%", "1.25" => "H.S.25%", "1.5" => "H.S.50%", "2" => "H.S.100%");
		$title = "Rapport de l'equipe de $date_debut à $date_fin";
		$this->set(compact("title", "typesdisplay", "types", 'datas', "date_debut", "date_fin"));
	}

	function system_get_diff_hour($heure_in, $heure_out)
	{
		$heurin = explode(":", $heure_in);
		$heurin = $heurin[0];
		$heureout = explode(":", $heure_out);
		$heureout = $heureout[0];
		$demain = $heurin - $heureout;
		$d = 13;
		if ($demain > 4) {
			$d = 14;
		}
		$from_time = strtotime("2008-12-13 $heure_in");
		$to_time = strtotime("2008-12-$d $heure_out");
		return ceil(($to_time - $from_time) / 60);
	}

	function get_heur_sup($ids, $date_debut, $date_fin)
	{
		$refplannings = $this->Heursup->Refplanning->find('all');
		$users = $this->requestAction("/users/system_get_pointage/$ids/$date_debut/$date_fin");
		$datauser = array();
		foreach ($users as $user) {
			$datauser[$user["User"]["id"]] = array();
			if (!isset($user["Etat"])) {
				$user["Etat"] = array();
			}
			$datauser[$user["User"]["id"]]["Etat"] = $user["Etat"];
			$datauser[$user["User"]["id"]]["User"] = $user["User"];
			$datauser[$user["User"]["id"]]["HN"] = 0;
			$datauser[$user["User"]["id"]]["HS"] = 0;
			if (isset($user["Etat"])) {
				foreach ($user["Etat"] as $date => $etats) {
					foreach ($etats as $etat) {
						$datauser[$user["User"]["id"]]["HN"] = $datauser[$user["User"]["id"]]["HN"] + $etat["heure_travail"];
						if (isset($etat["refplanning_id"]) && $etat["refplanning_id"] != "" && $etat["etat"] == "PRESENT") {
							$sorti = explode("||", $etat["dates"]);
							$sorti = $sorti[count($sorti) - 1];
							foreach ($refplannings as $ref) {
								if ($ref["Refplanning"]["id"] != $etat["refplanning_id"]) {
									continue;
								}
								if (empty($ref["Heursup"])) {
									continue;
								}
								foreach ($ref["Heursup"] as $heursup) {
									if (empty($heursup["jour"]) || empty($heursup["heure_debut"])) {
										continue;
									}
									if ($heursup["jour"] == date('N', strtotime($date))) {
										$heurdebut = str_replace(":", "", $heursup["heure_debut"]);
										if (strlen($heurdebut) == "4") {
											$heurdebut = $heurdebut . "00";
										}
										$heurefin = str_replace(":", "", $heursup["heure_fin"]);
										if (strlen($heurefin) == "4") {
											$heurefin = $heurefin . "00";
										}
										$sortiee = str_replace(":", "", $sorti);
										if (strlen($sortiee) == "4") {
											$sortiee = $sortiee . "00";
										}
										if ($heurdebut < $sortiee) {
											$heurdebut = $heursup["heure_debut"];
											if ($heurefin <= $sortiee) {
												$heurefin = $heursup["heure_fin"];
											} else {
												$heurefin = $sorti;
											}
											$min = $this->system_get_diff_hour($heurdebut, $heurefin);

											if (!isset($datauser[$user["User"]["id"]][$heursup["name"]])) {
												$datauser[$user["User"]["id"]][$heursup["name"]] = 0;
											}
											$datauser[$user["User"]["id"]][$heursup["name"]] = $datauser[$user["User"]["id"]][$heursup["name"]] + $min;
											$datauser[$user["User"]["id"]]["HN"] = $datauser[$user["User"]["id"]]["HN"] - $min;
											if ($datauser[$user["User"]["id"]]["HN"] < 0) {
												$datauser[$user["User"]["id"]]["HN"] = 0;
											}
										}
									}
								}
							}
						} elseif ((!isset($etat["refplanning_id"]) || $etat["refplanning_id"] == "") &&
							count(explode("||", $etat["dates"])) > 1
						) {
							$sorti = explode("||", $etat["dates"]);
							$entree = $sorti[0];
							$sorti = $sorti[count($sorti) - 1];
							$min = $this->system_get_diff_hour($entree, $sorti);
							if (!isset($datauser[$user["User"]["id"]]["HS"])) {
								$datauser[$user["User"]["id"]]["HS"] = 0;
							}
							$datauser[$user["User"]["id"]]["HS"] = $datauser[$user["User"]["id"]]["HS"] + $min;
							$datauser[$user["User"]["id"]]["HN"] = $datauser[$user["User"]["id"]]["HN"] - $min;
							if ($datauser[$user["User"]["id"]]["HN"] < 0) {
								$datauser[$user["User"]["id"]]["HN"] = 0;
							}
						}
					}
				}
			}
		}
		return $datauser;
	}
}
