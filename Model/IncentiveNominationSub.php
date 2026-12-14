<?php

class IncentiveNominationSub extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

  );

  public $hasMany = array(

    'IncentiveNominationSubImage' => array(

      'foreignKey' => 'nominee_id'

    ),

  );

}

?>