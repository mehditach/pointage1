<?php

App::uses('Controller', 'Controller');

class AppController extends Controller
{

    var $components = array('Auth', 'Session', 'Cookie', "Flash");

    public function beforeFilter()
    {
        $this->Auth->authError = __('E-mail ou mot de passe incorrect');
        $this->Auth->loginError = __("session expirée merci d'entrer votre email et mot de passe");
        $this->Auth->authorize = 'Controller';
        $this->Auth->allow('addpointagemanuel');

        $this->loadModel("Dayoff");
        $this->loadModel('User');

        $this->Dayoff->recursive = 0;
        $days = $this->Dayoff->find("all");
        // debug($days);
        $currentYear = date('Y');
        // echo $currentYear;exit();
        foreach ($days as $key => $value) {
            $oldDate = strtotime($value['Dayoff']['date']);
            $month = date("m", $oldDate);
            $day = date("d", $oldDate);
            if ($value['Dayoff']['date'] != date("Y-m-d") && $value['Dayoff']['repeater'] == 1) {
                $this->Dayoff->id = $value['Dayoff']['id'];
                $this->Dayoff->saveField('date', $currentYear . "-" . $month . "-" . $day);
            }
        }

        $users = $this->User->find('all', array(
            'conditions' => array(
                'User.departement_id !=' => array(36, 10),
                'User.archive' => 1
            ),
            'fields' => array('User.id', 'User.nom', 'User.prenom'),
            'recursive' => -1
        ));

        $userOptions = array();
        foreach ($users as $u) {
            $userOptions[$u['User']['id']] = $u['User']['nom'] . ' ' . $u['User']['prenom'];
        }
        // Send to all views/layouts
        $this->set('userOptions', $userOptions);
        //$this->Auth->allow();
    }

    public function isAuthorized()
    {
        $user = AuthComponent::user();
        if (!isset($user)) {
            $this->redirect('/users/logout'); // destroy session & cookie
        }
        $nbAcces = 0;
        $controller = $this->params['controller'];
        $view = $this->params['action'];
        $pos = strpos($this->params['action'], "_");
        if ($pos === false) {
            $droits = $this->Session->read("droits");
            if (empty($droits))
                $nbAcces = 0;
            $controllerCamelCase = Inflector::camelize($controller);
            if (in_array($controllerCamelCase . '|' . $view, $droits))
                $nbAcces = 1;
        } else
            $nbAcces = 1;
        if ($nbAcces == 0) {
            $this->Session->setFlash('Erreur de navigation, merci de contacter l\'administrateur de l\'application.');
            $this->redirect(array('controller' => 'users', 'action' => 'view'));
        } else
            return true;
    }
}
