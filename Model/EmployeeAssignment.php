<?php

class EmployeeAssignment extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public function getAllEmployeeAssignment($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        EmployeeAssignment.*

      FROM

        employee_assignments as EmployeeAssignment 

      WHERE

        EmployeeAssignment.visible = true $date AND

        (

          EmployeeAssignment.reference LIKE '%$search%' OR

          EmployeeAssignment.emp_num LIKE '%$search%' OR

          EmployeeAssignment.employee_name LIKE '%$search%' OR 

          EmployeeAssignment.position LIKE '%$search%' OR 

          EmployeeAssignment.office LIKE '%$search%'

        )

      ORDER BY 

        EmployeeAssignment.reference DESC

    ";

  }

  public function countAllEmployeeAssignment($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        employee_assignments as EmployeeAssignment 

      WHERE

        EmployeeAssignment.visible = true $date AND

        (

          EmployeeAssignment.reference LIKE '%$search%' OR

          EmployeeAssignment.emp_num LIKE '%$search%' OR

          EmployeeAssignment.employee_name LIKE '%$search%' OR 

          EmployeeAssignment.position LIKE '%$search%' OR 

          EmployeeAssignment.office LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllEmployeeAssignment($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllEmployeeAssignment($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}