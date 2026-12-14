<?php

class SignatoryDivisionSub extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');
  
  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

    'PlantillaOffice'=> array(

      'foreignKey' => 'office_id'

    ),

  );

}

?>