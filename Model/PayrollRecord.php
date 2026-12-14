<?php

class PayrollRecord extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'PayrollRecordSub'  =>  array(

      'foreignKey' => 'payroll_record_id'

    ), 

  );
  
  public $belongsTo = array(

    'Project'=> array (

	    'foreignKey' => 'projectId'

    ),    

    'PlantillaOffice' => array(

      'foreignKey' => 'officeId'

    ),  

    'EmploymentStatus' => array(

      'foreignKey' => 'employmentStatusId'

    ), 

    'PayrollRecord' => array(

      'foreignKey' => 'payroll_record_id'

    ), 

  );
	
	public function getAllPayroll($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "SELECT

        PayrollRecord.*,

        EmploymentStatus.*

      FROM

        payroll_records as PayrollRecord LEFT JOIN

        (

          SELECT

            EmploymentStatus.*

          FROM

            employment_statuses as EmploymentStatus

          WHERE

            EmploymentStatus.visible = true

        ) as EmploymentStatus ON PayrollRecord.employmentStatusId = EmploymentStatus.id

      WHERE

        PayrollRecord.visible = true $date AND

        (

          PayrollRecord.code LIKE '%$search%' OR

          PayrollRecord.type LIKE '%$search%' OR

          PayrollRecord.month LIKE '%$search%' OR

          PayrollRecord.period LIKE '%$search%'

        )

      ORDER BY

        PayrollRecord.code DESC

    ";

  }


  public function countAllPayroll($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "

      SELECT

        count(*) as total

      FROM

        payroll_records as PayrollRecord LEFT JOIN

        (

          SELECT

            EmploymentStatus.*

          FROM

            employment_statuses as EmploymentStatus

          WHERE

            EmploymentStatus.visible = true

        ) as EmploymentStatus ON PayrollRecord.employmentStatusId = EmploymentStatus.id

      WHERE

        PayrollRecord.visible = true $date AND

        (

          PayrollRecord.code LIKE '%$search%' OR

          PayrollRecord.type LIKE '%$search%' OR

          PayrollRecord.month LIKE '%$search%' OR

          PayrollRecord.period LIKE '%$search%'

        )

    ";

  }

  public function getAllSelfPayrollCert($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $employeeId = @$conditions['employeeId'];

    return "SELECT

        PayrollRecord.*,

        EmploymentStatus.*,

        PayrollRecordSub.*

      FROM

        payroll_records as PayrollRecord LEFT JOIN

        employment_statuses as EmploymentStatus ON PayrollRecord.employmentStatusId = EmploymentStatus.id  LEFT JOIN

        payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id

      WHERE

        PayrollRecord.visible = true $date $employeeId AND

        EmploymentStatus.visible = true AND

        (

          PayrollRecord.code LIKE '%$search%' OR

          PayrollRecord.type LIKE '%$search%' OR

          PayrollRecord.month LIKE '%$search%' OR

          PayrollRecord.period LIKE '%$search%'

        )

      ORDER BY

        PayrollRecord.code DESC

    ";

  }

  public function countAllSelfPayrollCert($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $employeeId = @$conditions['employeeId'];

    return "

      SELECT

        count(*) as total

      FROM

        payroll_records as PayrollRecord LEFT JOIN

        employment_statuses as EmploymentStatus ON PayrollRecord.employmentStatusId = EmploymentStatus.id  LEFT JOIN

        payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id

      WHERE

        PayrollRecord.visible = true $date $employeeId AND

        EmploymentStatus.visible = true AND

        (

          PayrollRecord.code LIKE '%$search%' OR

          PayrollRecord.type LIKE '%$search%' OR

          PayrollRecord.month LIKE '%$search%' OR

          PayrollRecord.period LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    if (($extra['extra']['type'] ?? null) === 'self-payroll-cert') {

      $sql .= $this->getAllSelfPayrollCert($conditions);

    }else{

      $sql .= $this->getAllPayroll($conditions);

    }

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    if (($extra['extra']['type'] ?? null) === 'self-payroll-cert'){
      
      $sql .= $this->countAllSelfPayrollCert($conditions);

    }else{

      $sql .= $this->countAllPayroll($conditions);

    }

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}