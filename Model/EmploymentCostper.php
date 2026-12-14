<?php
class EmploymentCostper extends AppModel {

	public $hasMany = array(
		'Employee' => array(
			'foreignkey' => 'employmentCostperId'
		)
	);

}
