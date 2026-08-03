<?php
App::uses('AppController', 'Controller');
/**
 * Pointeuses Controller
 *
 * @property Pointeus $Pointeus
 * @property PaginatorComponent $Paginator
 */
class PointeusesController extends AppController {

/**
 * Components
 *
 * @var array
 */
	public $components = array('Paginator');

/**
 * index method
 *
 * @return void
 */
	public function index() {
		$this->Pointeus->recursive = 0;
		$this->set('pointeuses', $this->Paginator->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->Pointeus->exists($id)) {
			throw new NotFoundException(__('Invalid pointeus'));
		}
		$options = array('conditions' => array('Pointeus.' . $this->Pointeus->primaryKey => $id));
		$this->set('pointeus', $this->Pointeus->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->Pointeus->create();
			if ($this->Pointeus->save($this->request->data)) {
				$this->Session->setFlash(__('La pointeus à été enregistré'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__("La pointeus  n'a pas pu être sauvée. S'il vous plaît essayer à nouveau."));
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
	public function edit($id = null) {
		if (!$this->Pointeus->exists($id)) {
			throw new NotFoundException(__('Invalid pointeus'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->Pointeus->save($this->request->data)) {
				$this->Session->setFlash(__('La pointeus à été enregistré'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The pointeus could not be saved. Please, try again.'));
			}
		} else {
			$options = array('conditions' => array('Pointeus.' . $this->Pointeus->primaryKey => $id));
			$this->request->data = $this->Pointeus->find('first', $options);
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
		$this->Pointeus->id = $id;
		if (!$this->Pointeus->exists()) {
			throw new NotFoundException(__('Invalid pointeus'));
		}
		$this->request->onlyAllow('post', 'delete');
		if ($this->Pointeus->delete()) {
			$this->Session->setFlash(__('La Pointeus à été supprimer'));
			return $this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Pointeus was not deleted'));
		return $this->redirect(array('action' => 'index'));
	}
}
