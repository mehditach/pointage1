<?php
App::uses('AppModel', 'Model');
class PosteNuit extends AppModel {
    public $name     = 'PosteNuit';
    public $useTable = 'poste_nuits';
    public $belongsTo = array(
        'User' => array(
            'className'  => 'User',
            'foreignKey' => 'user_id'
        )
    );
}