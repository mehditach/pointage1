<?php
App::uses('AppModel', 'Model');

/**
 * Heursup Model — heures supplémentaires par employé / période 21→20
 */
class Heursup extends AppModel
{
	public $displayField = 'heures';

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

	/**
	 * Resolve 21→20 period from any date inside it.
	 * @return array [date_debut, date_fin]
	 */
	public function periodFromDate($date)
	{
		$ts = strtotime($date);
		if ($ts === false) {
			$ts = time();
		}
		$day = (int)date('d', $ts);

		if ($day >= 21) {
			$start = new DateTime(date('Y-m-21', $ts));
			$end = clone $start;
			$end->modify('+1 month')->setDate((int)$end->format('Y'), (int)$end->format('m'), 20);
		} else {
			$end = new DateTime(date('Y-m-20', $ts));
			$start = clone $end;
			$start->modify('-1 month')->setDate((int)$start->format('Y'), (int)$start->format('m'), 21);
		}

		return array($start->format('Y-m-d'), $end->format('Y-m-d'));
	}
}
