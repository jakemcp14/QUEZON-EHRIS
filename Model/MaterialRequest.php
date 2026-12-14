<?php
class MaterialRequest extends AppModel {
	
	public $belongsTo = array(
		'Project' => array (
      'foreignKey' => 'projectId' 
    ),
		'Employee' => array (
      'foreignKey' => 'employeeId' 
    )    
    // ,
    //     'MaterialRequestItem'=> array (
    //   'foreignKey' => 'materialRequestId'
    //   )
  );
    
  public $hasMany = array (
    'MaterialRequestItem'=> array (
      'foreignKey' => 'materialRequestId'
      ),
    'MaterialRequestApproval'=> array (
      'foreignKey' => 'materialRequestId'
      ),
    'MaterialRequestSub'=> array (
      'foreignKey' => 'material_request_id'
      ),      
	);
}
