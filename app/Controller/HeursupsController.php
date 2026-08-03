<?php

App::uses('AppController', 'Controller');

/**
 * Heursups Controller
 *
 * @property Heursup $Heursup
 * @property PaginatorComponent $Paginator
 */
class HeursupsController extends AppController {

    
    public function index() 
	{
        $this->set('heursups', $this->Heursup->find("all",array("order"=>array("Heursup.id asc"))));
    }

    /**
     * view method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function view($id = null) {
        if (!$this->Heursup->exists($id)) {
            throw new NotFoundException(__('Invalid heursup'));
        }
        $options = array('conditions' => array('Heursup.' . $this->Heursup->primaryKey => $id));
        $this->set('heursup', $this->Heursup->find('first', $options));
    }

    /**
     * add method
     *
     * @return void
     */
    public function add() {
        if ($this->request->is('post')) {

            $i = 0;
            foreach ($this->request->data["Heursup"] as $h) {
                $i++;
                if ($i == 1 || $h["heure_debut"] == "" || $h["heure_fin"] == "")
                    continue;
                $this->Heursup->create();
                $d = array();
                $d["Heursup"] = $h;
                $d["Heursup"]["refplanning_id"] = $this->request->data["Heursup"]["refplanning_id"];
                $this->Heursup->save($d);
            }
            $this->Session->setFlash(__('Les heures sup ont été bien enregistrées'));
            return $this->redirect(array('action' => 'index'));
        }
        $this->set("refplannings", $this->Heursup->Refplanning->find("list", array("fields" => array("id", "code"))));
    }

    /**
     * edit method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function edit($id = null) {
        if (!$this->Heursup->exists($id)) {
            throw new NotFoundException(__('Invalid heursup'));
        }
        if ($this->request->is('post') || $this->request->is('put')) {
            if ($this->Heursup->save($this->request->data)) {
                $this->Session->setFlash(__('La heursup à été enregistré'));
                return $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(__('The heursup could not be saved. Please, try again.'));
            }
        } else {
            $options = array('conditions' => array('Heursup.' . $this->Heursup->primaryKey => $id));
            $this->request->data = $this->Heursup->find('first', $options);
        }
    }

    /**
     * delete method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function delete($id = null) {
        $this->Heursup->id = $id;
        if (!$this->Heursup->exists()) {
            throw new NotFoundException(__('Invalid heursup'));
        }
        $this->request->onlyAllow('post', 'delete');
        if ($this->Heursup->delete()) {
            $this->Session->setFlash(__('La Heursup à été supprimer'));
            return $this->redirect(array('action' => 'index'));
        }
        $this->Session->setFlash(__('Heursup was not deleted'));
        return $this->redirect(array('action' => 'index'));
    }

    function statistique($date_debut = null, $date_fin = null) {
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
        $users = $this->User->find('list',array("conditions"=>array("User.archive"=>1)));
		$ids = 0;
		foreach ($users as $k => $v)
            $ids = $ids . "," . $k;
		$datauser=$this->get_heur_sup($ids,$date_debut,$date_fin);
		$this->loadModel("Departement");
		$departements=$this->Departement->find("list");
		$datas=array();
		foreach($datauser as $k=>$v)
		{
			$datas[$departements[$v["User"]["departement_id"]]][]=$v;
		}
		$types=array("1"=>"HN","1.0"=>"HS","1.25"=>"H1","1.5"=>"H2","2"=>"H3");
		$typesdisplay=array("1"=>"H.NORM","1.0"=>"H.S.0%","1.25"=>"H.S.25%","1.5"=>"H.S.50%","2"=>"H.S.100%");
		$title="Rapport de l'equipe de $date_debut à $date_fin";
        $this->set(compact("title","typesdisplay","types",'datas', "date_debut", "date_fin"));
    }

	function system_get_diff_hour($heure_in, $heure_out) 
	{
		$heurin=explode(":",$heure_in);
		$heurin=$heurin[0];
		$heureout=explode(":",$heure_out);
		$heureout=$heureout[0];
		//calcule de nombre d'heure entrain les deux date si c plus de 4 heure ca veux dire que c demain 
		$demain=$heurin-$heureout;
        $d=13;
		if($demain>4)
			$d=14;
        $from_time = strtotime("2008-12-13 $heure_in");
        $to_time = strtotime("2008-12-$d $heure_out");
        return ceil(($to_time - $from_time) / 60);
	}
	
	
	function get_heur_sup($ids,$date_debut,$date_fin)
	{
		$refplannings = $this->Heursup->Refplanning->find('all');
        $users = $this->requestAction("/users/system_get_pointage/$ids/$date_debut/$date_fin");
        $datauser = array();
        //debug($users);exit();
        foreach ($users as $user) {
            $datauser[$user["User"]["id"]] = array();
			if(!isset($user["Etat"]))
				$user["Etat"]=array();
			$datauser[$user["User"]["id"]]["Etat"]=$user["Etat"];
            $datauser[$user["User"]["id"]]["User"] = $user["User"];
			$datauser[$user["User"]["id"]]["HN"]=0;
			$datauser[$user["User"]["id"]]["HS"]=0;
            //$datauser[$user["User"]["id"]]["H1"]=0;
            if (isset($user["Etat"])) {
                foreach ($user["Etat"] as $date => $etats) {
                    foreach ($etats as $etat) 
					{
						$datauser[$user["User"]["id"]]["HN"] = $datauser[$user["User"]["id"]]["HN"] + $etat["heure_travail"];
                        if(isset($etat["refplanning_id"]) && $etat["refplanning_id"] != "" && $etat["etat"] == "PRESENT" ) 
						{
                            $sorti = explode("||", $etat["dates"]);
                            $sorti = $sorti[count($sorti) - 1];
                            foreach ($refplannings as $ref) 
							{
								if($ref["Refplanning"]["id"]!=$etat["refplanning_id"])
									continue;
                                foreach ($ref["Heursup"] as $heursup) {
                                    if ($heursup["jour"] == date('N', strtotime($date))) 
									{
										$heurdebut=str_replace(":", "", $heursup["heure_debut"]);
										if(strlen($heurdebut)=="4")
											$heurdebut=$heurdebut."00";
										$heurefin=str_replace(":", "", $heursup["heure_fin"]);
										if(strlen($heurefin)=="4")
											$heurefin=$heurefin."00";
										$sortiee=str_replace(":", "", $sorti);
										if(strlen($sortiee)=="4")
											$sortiee=$sortiee."00";
                                        if ($heurdebut < $sortiee) 
										{
                                            $heurdebut = $heursup["heure_debut"];
                                            if ($heurefin <= $sortiee) {
                                                $heurefin = $heursup["heure_fin"];
                                            } else
                                                $heurefin = $sorti;
                                            $min = $this->system_get_diff_hour($heurdebut,$heurefin);

                                            if (!isset($datauser[$user["User"]["id"]][$heursup["name"]]))
                                                $datauser[$user["User"]["id"]][$heursup["name"]] = 0;
                                            $datauser[$user["User"]["id"]][$heursup["name"]] = $datauser[$user["User"]["id"]][$heursup["name"]] + $min;
											//je suprrime les heures sup des heure normal
											$datauser[$user["User"]["id"]]["HN"] = $datauser[$user["User"]["id"]]["HN"] - $min;
											//had heure normal je ne sais pas 3lach des fois tatwli négatif du coup pour resoudre le probléme ghadi nrdha 0 hta nchouf pourquoi
											if($datauser[$user["User"]["id"]]["HN"]<0)
												$datauser[$user["User"]["id"]]["HN"]=0;
                                        }
                                    }
                                }
                            }
                        }
						//Si l'employee viens méme si il n'ai pas planifié 
						else if ((!isset($etat["refplanning_id"]) || $etat["refplanning_id"] == "")&& 
								count(explode("||",$etat["dates"]))>1)
						{
							$sorti = explode("||", $etat["dates"]);
                            $entree = $sorti[0];
                            $sorti = $sorti[count($sorti) - 1];
                            $min = $this->system_get_diff_hour($entree,$sorti);
							if (!isset($datauser[$user["User"]["id"]]["HS"]))
								$datauser[$user["User"]["id"]]["HS"] = 0;
							$datauser[$user["User"]["id"]]["HS"] = $datauser[$user["User"]["id"]]["HS"] + $min;
							
							//je suprrime les heures sup des heure normal
							$datauser[$user["User"]["id"]]["HN"] = $datauser[$user["User"]["id"]]["HN"] - $min;
							//had heure normal je ne sais pas 3lach des fois tatwli négatif du coup pour resoudre le probléme ghadi nrdha 0 hta nchouf pourquoi
							if($datauser[$user["User"]["id"]]["HN"]<0)
								$datauser[$user["User"]["id"]]["HN"]=0;                            
                        }
						
                    }
                }
            }
        }
		return $datauser;
		
	}
}
