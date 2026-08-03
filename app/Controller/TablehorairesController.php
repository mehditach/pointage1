<?php
App::uses('AppController', 'Controller');
/**
 * Tablehoraires Controller
 *
 * @property Tablehoraire $Tablehoraire
 * @property PaginatorComponent $Paginator
 */
class TablehorairesController extends AppController {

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
	public function index() 
	{
		$this->Tablehoraire->recursive = 0;
		$this->set('tablehoraires', $this->Tablehoraire->find("all"));
		$this->loadModel("Refplanning");
		$refplannings=$this->Refplanning->find("list");
		$refplannings[0]="R";
		$this->set("refplannings",$refplannings);
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->Tablehoraire->exists($id)) {
			throw new NotFoundException(__('Invalid tablehoraire'));
		}
		$options = array('conditions' => array('Tablehoraire.' . $this->Tablehoraire->primaryKey => $id));
		$this->set('tablehoraire', $this->Tablehoraire->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) 
		{
			$this->Tablehoraire->create();
			if ($this->Tablehoraire->save($this->request->data)) {
				$this->Session->setFlash(__('La tablehoraire à été enregistré'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__("La tablehoraire  n'a pas pu être sauvée. S'il vous plaît essayer à nouveau."));
			}
		}
		$this->loadModel("Refplanning");
		$refplannings=$this->Refplanning->find("list");
		$refplannings[0]="R";
		$this->set("refplannings",$refplannings);
	}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function edit($id = null) {
		if (!$this->Tablehoraire->exists($id)) {
			throw new NotFoundException(__('Invalid tablehoraire'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->Tablehoraire->save($this->request->data)) {
				$this->Session->setFlash(__('La tablehoraire à été enregistré'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The tablehoraire could not be saved. Please, try again.'));
			}
		} else {
			$options = array('conditions' => array('Tablehoraire.' . $this->Tablehoraire->primaryKey => $id));
			$this->request->data = $this->Tablehoraire->find('first', $options);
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
		$this->Tablehoraire->id = $id;
		if (!$this->Tablehoraire->exists()) {
			throw new NotFoundException(__('Invalid tablehoraire'));
		}
		$this->request->onlyAllow('post', 'delete');
		if ($this->Tablehoraire->delete()) {
			$this->Session->setFlash(__('La Tablehoraire à été supprimer'));
			return $this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Tablehoraire was not deleted'));
		return $this->redirect(array('action' => 'index'));
	}
	
	
	
	function add_to_user($user_id,$table_id,$date_debut,$date_fin)
	{
		$table=$this->Tablehoraire->findById($table_id);
		$this->loadModel("Refplanning");
		$this->loadModel("Planing");
		
		while ($date_debut <= $date_fin) 
		{
			$day_number = date("N", strtotime($date_debut));
			$planing=array();
			$planing["Planing"]["user_id"] = $user_id;
			$planing["Planing"]["date"] = $date_debut;
			$planing["Planing"]["automatique"] = 0;
			if($table["Tablehoraire"][$day_number]==0)
			{
				$planing["Planing"]["type"]="R";
				$planing["Planing"]["heure_debut1"] = "00:00";
				$planing["Planing"]["heure_fin1"] = "00:00";
				$planing["Planing"]["refplanning_id"] = "";
			}
			else
			{
				$ref=$this->Refplanning->findById($table["Tablehoraire"][$day_number]);
				$planing["Planing"]["user_id"] = $user_id;
				$planing["Planing"]["heure_debut1"] = $ref["Refplanning"]["start_hour"];
				$planing["Planing"]["heure_fin1"] = $ref["Refplanning"]["endhour"];
				$planing["Planing"]["refplanning_id"] = $ref["Refplanning"]["id"];
				$planing["Planing"]["type"]=$ref["Refplanning"]["code"];
			}
			try 
			{
				$this->Planing->create();
				$this->Planing->save($planing);
			} 
			catch (\Throwable $th) 
			{ 
				echo "-----------------------------------h-------------------------------------<br>";
			}
							
					
			$date_debut = date("Y-m-d", strtotime($date_debut . "+1 day"));
		}

		return 0;
		
	}
	
}
