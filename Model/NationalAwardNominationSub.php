<?php

class NationalAwardNominationSub extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

  );

  public $hasMany = array(

    'NationalAwardNominationSubImage' => array(

      'foreignKey' => 'nominee_id'

    ),

  );

}

?>