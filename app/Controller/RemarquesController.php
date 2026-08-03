<?php
App::uses('AppController', 'Controller');
/**
 * Remarques Controller
 *
 * @property Remarque $Remarque
 * @property PaginatorComponent $Paginator
 */
class RemarquesController extends AppController {

/**
 * Components
 *
 * @var array
 */

/**
 * index method
 *
 * @return void
 */
	public function index() {
		$this->Remarque->recursive = 0;
		$this->set('remarques', $this->Remarque->find("all"));
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$d=array();
			$d=$this->request->data;
			$d["Remarque"]["add_id"]=AuthComponent::user("id");
			$this->Remarque->create();
			$this->Remarque->save($d);
			$this->Session->setFlash(__('La remarque à été enregistré'));
			return $this->redirect($this->referer());
			
		}
	}

	public function get_user($user_id = null,$date_debut=null,$date_fin=null) 
	{
		$this->Remarque->recursive=-1;
		if($date_debut !=0)
			$remarques=$this->Remarque->find("all",array("conditions"=>array("Remarque.user_id"=>$user_id,"Remarque.date_pointage between '$date_debut 00:00' and '$date_fin 23:59:59'")));
		else
			$remarques=$this->Remarque->find("all",array("conditions"=>array("Remarque.user_id"=>$user_id)));
		$users=$this->Remarque->User->find("list");
		$i=0;
		foreach($remarques as $r)
		{
			$remarques[$i]["Remarque"]["responsable"]=$users[$r["Remarque"]["add_id"]];
			$i++;
		}
		return $remarques;
	}
	
	public function getall() 
	{
		$currentMonth = date('m');

		// Define the conditions for the query
		$conditions = array(
		    'MONTH(Remarque.date_pointage)' => $currentMonth
		);
		$remarques=$this->Remarque->find("all", array('conditions' => $conditions));
		$users=$this->Remarque->User->find("list");
		$i=0;
		foreach($remarques as $r)
		{
			$remarques[$i]["Remarque"]["responsable"]=$users[$r["Remarque"]["add_id"]];
			$i++;
		}
		return $remarques;
	}
}
