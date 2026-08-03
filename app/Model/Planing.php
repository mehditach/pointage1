<?php
App::uses('AppModel', 'Model');
/**
 * Planing Model
 *
 * @property User $User
 * @property Refplanning $Refplanning
 * @property Heursup $Heursup
 */
class Planing extends AppModel {

/**
 * Use table
 *
 * @var mixed False or table name
 */
	public $useTable = 'planing';


	// The Associations below have been created with all possible keys, those that are not needed can be removed

/**
 * belongsTo associations
 *
 * @var array
 */
	public $belongsTo = array(
		'User' => array(
			'className' => 'User',
			'foreignKey' => 'user_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Refplanning' => array(
			'className' => 'Refplanning',
			'foreignKey' => 'refplanning_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);



}
