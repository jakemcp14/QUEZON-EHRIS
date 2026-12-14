<?php
class EmployeeType extends AppModel {

	public $hasMany = array(
		'Employee' => array(
			'foreignkey' => 'employeeTypeId'
		)
	);

}
