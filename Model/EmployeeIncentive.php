<?php

class EmployeeIncentive extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'EmployeeIncentiveSub' => array(

      'foreignKey' => 'employee_incentive_id'

    ),

  );

  public function getAllEmployeeIncentive($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        EmployeeIncentive.*,

        Employee.employeeNumber,
        
        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,

        IFNULL(EmployeeIncentiveSub.incentive,0) as incentive

      FROM

        employee_incentives as EmployeeIncentive LEFT JOIN

        employees as Employee ON EmployeeIncentive.employee_id = Employee.id LEFT JOIN

        (
          SELECT

            EmployeeIncentiveSub.employee_incentive_id,

            IFNULL(SUM(EmployeeIncentiveSub.amount),0) as incentive

          FROM

            employee_incentive_subs as EmployeeIncentiveSub

          WHERE

            EmployeeIncentiveSub.visible = true

          GROUP BY

            EmployeeIncentiveSub.employee_incentive_id

        ) as EmployeeIncentiveSub ON EmployeeIncentiveSub.employee_incentive_id = EmployeeIncentive.id

      WHERE

        EmployeeIncentive.visible = true $date AND

        Employee.visible = true AND

        (

          EmployeeIncentive.code LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%' OR

          EmployeeIncentive.employee_name LIKE '%$search%' OR 

          EmployeeIncentive.date LIKE '%$search%' OR 

          EmployeeIncentive.remarks LIKE '%$search%'

        )

      ORDER BY

        EmployeeIncentive.id DESC

    ";

  }

  public function countAllEmployeeIncentive($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        employee_incentives as EmployeeIncentive LEFT JOIN

        employees as Employee ON EmployeeIncentive.employee_id = Employee.id

      WHERE

        EmployeeIncentive.visible = true $date AND

        Employee.visible = true AND

        (

          EmployeeIncentive.code LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%' OR

          EmployeeIncentive.employee_name LIKE '%$search%' OR 

          EmployeeIncentive.date LIKE '%$search%' OR 

          EmployeeIncentive.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllEmployeeIncentive($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllEmployeeIncentive($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}