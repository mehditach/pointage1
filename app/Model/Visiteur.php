<?php
App::uses('AppModel', 'Model');

class Visiteur extends AppModel {
    public $useTable = 'visiteurs';
 public $belongsTo = [
        'User' => [
            'className' => 'User',
            'foreignKey' => 'user_id'
        ]
    ];
}
