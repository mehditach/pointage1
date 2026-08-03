<?php
App::uses('AppController', 'Controller');
/**
 * Dayoffs Controller
 *
 * @property Dayoff $Dayoff
 * @property PaginatorComponent $Paginator
 */
class DayoffsController extends AppController {



	public function index() {
		$this->Dayoff->recursive = 0;

		
		$currentYear = date('Y');
		$this->set('dayoffs', $this->Dayoff->find("all",array("order"=>array("Dayoff.date asc"))));
		$this->set('groups', $this->Dayoff->find("all", array("conditions" => array("YEAR(Dayoff.date)" => $currentYear),"order" => array("Dayoff.date desc"))));
		if ($this->request->is('post')) 
				{

					$date=$this->request->data['date'];
					if($date != 0){
					$this->set('groups', $this->Dayoff->find("all", array("conditions" => array("YEAR(Dayoff.date)" => $date),"order" => array("Dayoff.date desc"))));
					}else{
						$this->set('groups', $this->Dayoff->find("all", array("order" => array("Dayoff.date desc"))));
					}
				}
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) 
		{
			$groupe=$this->Dayoff->find("first",array("order"=>array("id desc")));
			if(empty($groupe))
				$group=1;
			else
				$group=$groupe["Dayoff"]["group"]+1;
			
			$d=$this->request->data;
			$dates=explode(" ",$d["Dayoff"]["date"]);
			$date=$dates[0];
			do
			{
				$this->Dayoff->create();
				$d["Dayoff"]["date"]=$date;
				$d["Dayoff"]["group"]=$group;
				// debug($d);exit();
				$this->Dayoff->save($d);
				$date=date('Y-m-d', strtotime("+1 day", strtotime($date)));
				$today_time = strtotime($date);
				$expire_time = strtotime($dates[1]);
			}while($expire_time >= $today_time);
			$this->Session->setFlash(__('Le jour férié à été enregistré'));
			return $this->redirect(array('action' => 'index'));
		}
	}

/**
 * delete method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function delete($group = null) {
		$this->Dayoff->query("delete from dayoffs where dayoffs.group=$group");
		$this->Session->setFlash("Le jour féiré a été supprimer");
		return $this->redirect(array('action' => 'index'));
	}
	
	
	
	//function retourn le nombre de jour entre deux date mais elle ilimine les jour férier et le dimanche
	
    function get_jour_travail($date_debut=null,$date_fin=null)
    {
        $jour=$this->Dayoff->find("all");
        $now = strtotime($date_debut);
        $your_date = strtotime($date_fin);
        $datediff = $your_date - $now;
        $j = ceil($datediff / (60 * 60 * 24));
        //$j++;
		
		//illimine dimanche
        $dated=$date_debut;
        do
        {
			/*
			//dimanche
            if(date('w', strtotime($dated)) == 0)
				$j--;
			//samedi
			if(date('w', strtotime($dated)) == 6)
				$j--;//$j=$j-0.5;
			*/
			
			//echo "$dated<$date_fin $j <br>";
            $dated = date('Y-m-d',strtotime($dated . "+1 days"));
        }while ($dated<$date_fin);
		//-----------------Fin ilimine dimanche-------------//
        $dated = strtotime($date_debut);
        $datef = strtotime($date_fin);
        foreach ($jour as $value)
        {
            $dateFerierD=$value['Dayoff']['date'];
			$dfd = strtotime($dateFerierD);
			if($dfd >= $dated && $dfd <= $datef) 
			{
				//echo "$j ::: $date_debut : $date_fin -- ". date('Y-m-d',strtotime($dateFerierD))."<br>";
				if(date('w', strtotime($dateFerierD)) != 0 && date('w', strtotime($dateFerierD)) != 6)
					$j--;
			}
        }
        return $j;
    }
	
	
	
	function getall()
	{
		return $this->Dayoff->find("all");
	}

}
