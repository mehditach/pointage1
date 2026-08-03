<?php

App::uses('AppController', 'Controller');

/**
 * Droits Controller
 *
 * @property Droit $Droit
 * @property PaginatorComponent $Paginator
 */
class DroitsController extends AppController {


    function beforeFilter() {
        parent::beforeFilter();
        $this->Auth->allow('getrole',"gestion");
    }

    public function gestion($user_id = 1) {
        $this->Droit->recursive = -1;
        if ($this->request->is('post')) {
            $this->request->data['Droit']["user_id"] = explode('/droits/gestion/', $this->request->data['Droit']["user_id"]);
            $this->request->data['Droit']["user_id"] = $this->request->data['Droit']["user_id"][1];
            $liste = $this->Droit->find('list', array('conditions' => array('user_id' => $this->request->data['Droit']["user_id"])));
            foreach ($liste as $key => $value) {
                $this->Droit->id = $key;
                $this->Droit->delete();
            }
            foreach ($this->request->data['Droit']["droit"] as $value) {
                $d['Droit']["name"] = $value;
                $d['Droit']["user_id"] = $this->request->data['Droit']["user_id"];
                $this->Droit->create();
                $this->Droit->save($d);
            }
            $this->Session->setFlash(__('Opération effectuée avec succès'));
            return $this->redirect(array('action' => 'gestion'));
        }
        $controllerClasses = App::objects('controller');
        foreach ($controllerClasses as $controller) {
            if ($controller != 'AppController' && $controller != 'SimpleXLSX') {
                // Load the controller
                App::import('Controller', str_replace('Controller', '', $controller));
                // Load its methods / actions
                $actionMethods = get_class_methods($controller);
                foreach ($actionMethods as $key => $method) {
					
                    if ($method{0} == '_') 
					{
                        unset($actionMethods[$key]);
                    }
                }
                App::import('Controller', 'AppController');
                $parentActions = get_class_methods('AppController');
                $controllers[$controller] = array_diff($actionMethods, $parentActions);
            }
        }
        $this->loadModel("User");
        $users = $this->User->find('list', array('conditions' => array('User.archive' => 1)));
        $liste = $this->Droit->find('list', array('conditions' => array('user_id' => $user_id)));
        $this->set(compact('users', 'controllers', 'liste', 'user_id'));
    }

    function system_getrole($controller = null, $view = null) {
        if ($controller == null || $view == null)
            return 0;
        $droits = $this->Session->read('droits');
        if (empty($droits))
            return 0;
        if (in_array(ucfirst($controller) . '|' . $view, $droits))
            return 1;
        else
            return 0;
    }

}
