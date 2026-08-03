<?php
App::uses('AppModel', 'Model');
/**
 * Refplanning Model
 *
 */
class Refplanning extends AppModel 
{
	public $displayField = 'code';
	/**
 * hasMany associations
 *
 * @var array
 */
	public $hasMany = array(
		'Planingdeprt' => array(
			'className' => 'Planingdeprt',
			'foreignKey' => 'refplanning_id',
			'dependent' => false,
			'conditions' => '',
			'fields' => '',
			'order' => '',
			'limit' => '',
			'offset' => '',
			'exclusive' => '',
			'finderQuery' => '',
			'counterQuery' => ''
		)
	);

}
