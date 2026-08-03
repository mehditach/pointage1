<?php
App::uses('AppModel', 'Model');

class Autorisation extends AppModel {

/**
 * Display field
 *
 * @var string
 */
	public $displayField = 'name';

      

/**
 * belongsTo associations
 *
 * @var array
 */
public $belongsTo = array(

    'UserPrincipal' => array(
        'className' => 'User',
        'foreignKey' => 'user_id'
    ),

    'UserSecond' => array(
        'className' => 'User',
        'foreignKey' => 'nom_complet'
    )

);


/**
 * hasMany associations
 *
 * @var array
 */
	

}
