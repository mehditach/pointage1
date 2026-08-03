<?php
App::uses('AppModel', 'Model');
class Tache extends AppModel {
    public $name = 'Tache';
    public $useTable = 'taches';
    public $belongsTo = array(
        'User' => array(
            'className' => 'User',
            'foreignKey' => 'user_id'
        )
    );
}