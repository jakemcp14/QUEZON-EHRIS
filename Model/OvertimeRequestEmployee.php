<?php

class OvertimeRequestEmployee extends AppModel {

	public $belongsTo = array(
		
		'Employee' => array(
	
			'foreignKey' => 'employee_id'
	
		),
		
		'OvertimeRequest' => array(
	
			'foreignKey' => 'overtime_request_id'
	
		),
				
	);

}
