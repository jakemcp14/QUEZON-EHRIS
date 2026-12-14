<?php

class Salary extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'SalarySub' => array(

      'foreignKey' => 'salary_id'

    ),

  );

  public function getAllSalary($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        Salary.*,

        Employee.employeeNumber,
        
        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

      FROM

        salaries as Salary LEFT JOIN

        employees as Employee ON Salary.employee_id = Employee.id

      WHERE

        Salary.visible = true $date AND

        Employee.visible = true AND

        (

          Salary.code LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%' OR

          Salary.employee_name LIKE '%$search%' OR 

          Salary.date LIKE '%$search%' OR 

          Salary.remarks LIKE '%$search%' OR 

          Salary.salary_type LIKE '%$search%'

        )

      ORDER BY

        Salary.id DESC

    ";

  }

  public function countAllSalary($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        salaries as Salary LEFT JOIN

        employees as Employee ON Salary.employee_id = Employee.id

      WHERE

        Salary.visible = true $date AND

        Employee.visible = true AND

        (

          Salary.code LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%' OR

          Salary.employee_name LIKE '%$search%' OR 

          Salary.date LIKE '%$search%' OR 

          Salary.remarks LIKE '%$search%'  OR 

          Salary.salary_type LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllSalary($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllSalary($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}