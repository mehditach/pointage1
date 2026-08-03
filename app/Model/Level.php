<?php
App::uses('AppModel', 'Model');

class Level extends AppModel {
    public $useTable = 'levels';
    public $displayField = 'name';



    
/**
 * hasMany associations
 *
 * @var array
 */
	
public $hasMany = [
    'User' => [
        'className' => 'User',
        'foreignKey' => 'id_level'
    ]
];

}
