<?php
class MaterialRequestItem extends AppModel {
	
	public $belongsTo = array(
    'MaterialRequest'=> array (
      'foreignKey' => 'materialRequestId' 
    ),
    'Employee'=> array (
      'foreignKey' => 'employeeId' 
    )    
  );
  
}
