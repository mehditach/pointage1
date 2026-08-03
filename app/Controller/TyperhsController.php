<?php
App::uses('AppController', 'Controller');
/**
 * Typerhs Controller
 *
 * @property Typerh $Typerh
 * @property PaginatorComponent $Paginator
 */
class TyperhsController extends AppController {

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
		$this->Typerh->recursive = 0;
		$typerhs = $this->Typerh->find('all');
		$this->set(compact('typerhs'));
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->Typerh->exists($id)) {
			throw new NotFoundException(__('Invalid typerh'));
		}
		$options = array('conditions' => array('Typerh.' . $this->Typerh->primaryKey => $id));
		$this->set('typerh', $this->Typerh->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->Typerh->create();
			if ($this->Typerh->save($this->request->data)) {
				$this->Session->setFlash(__('La typerh à été enregistré'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__("La typerh  n'a pas pu être sauvée. S'il vous plaît essayer à nouveau."));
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
		if (!$this->Typerh->exists($id)) {
			throw new NotFoundException(__('Invalid typerh'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->Typerh->save($this->request->data)) {
				$this->Session->setFlash(__('La typerh à été enregistré'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The typerh could not be saved. Please, try again.'));
			}
		} else {
			$options = array('conditions' => array('Typerh.' . $this->Typerh->primaryKey => $id));
			$this->request->data = $this->Typerh->find('first', $options);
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
		$this->Typerh->id = $id;
		if (!$this->Typerh->exists()) {
			throw new NotFoundException(__('Invalid typerh'));
		}
		$this->request->onlyAllow('post', 'delete');
		if ($this->Typerh->delete()) {
			$this->Session->setFlash(__('La Typerh à été supprimer'));
			return $this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Typerh was not deleted'));
		return $this->redirect(array('action' => 'index'));
	}
}
