<?php
App::uses('AppModel', 'Model');
class Departement extends AppModel {
    public $displayField = 'name';

    public $belongsTo = array(
        'Section' => array(
            'className'  => 'Section',
            'foreignKey' => 'section_id'
        )
    );

    public $hasMany = array(
        'User' => array(
            'className'  => 'User',
            'foreignKey' => 'departement_id',
            'dependent'  => false,
            'conditions' => 'archive=1'
        ),
        'Planingdeprt' => array(
            'className'  => 'Planingdeprt',
            'foreignKey' => 'departement_id',
            'dependent'  => false
        )
    );
}
// ```

// ---

// **User.php — no change needed** ✅ already has all associations correctly.

// ---

// ## Full chain now:
// ```
// Societe
//   └── Chantier (societe_id)
//         └── Section (chantier_id)
//               └── Departement (section_id)
//                     └── User (departement_id)