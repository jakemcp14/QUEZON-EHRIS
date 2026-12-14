<?php

class EmploymentClearance extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );
  
  public function getAllEmploymentClearance($conditions=array()) {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    return "SELECT

        EmploymentClearance.*

      FROM

        employment_clearances as EmploymentClearance

      WHERE

        EmploymentClearance.visible = true $condition $status $employeeId AND

        (

          EmploymentClearance.control_no LIKE '%$search%' OR 

          EmploymentClearance.employee_name LIKE '%$search%' OR 

          EmploymentClearance.employee_number LIKE '%$search%'

        )

      ORDER BY

        EmploymentClearance.control_no DESC

    ";

  }

  public function countAllEmploymentClearance($conditions=array()) {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    return "SELECT

        count(*) as total

      FROM

        employment_clearances as EmploymentClearance

      WHERE

        EmploymentClearance.visible = true $condition $status $employeeId AND

        (

          EmploymentClearance.control_no LIKE '%$search%' OR 

          EmploymentClearance.employee_name LIKE '%$search%' OR 

          EmploymentClearance.employee_number LIKE '%$search%'
          
        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {



    $recursive = -1;


    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllEmploymentClearance($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllEmploymentClearance($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

