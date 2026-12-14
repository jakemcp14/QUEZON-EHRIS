<?php

class LawopRequest extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );
  
  public function getAllLawopRequest($conditions=array()) {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    return "SELECT

        LawopRequest.*

      FROM

        lawop_requests as LawopRequest

      WHERE

        LawopRequest.visible = true $condition $status $employeeId AND

        (

          LawopRequest.control_no LIKE '%$search%' OR 

          LawopRequest.employee_name LIKE '%$search%' OR 

          LawopRequest.employee_number LIKE '%$search%'

        )

      ORDER BY

        LawopRequest.control_no DESC

    ";

  }

  public function countAllLawopRequest($conditions=array()) {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    return "SELECT

        count(*) as total

      FROM

        lawop_requests as LawopRequest

      WHERE

        LawopRequest.visible = true $condition $status $employeeId AND

        (

          LawopRequest.control_no LIKE '%$search%' OR 

          LawopRequest.employee_name LIKE '%$search%' OR 

          LawopRequest.employee_number LIKE '%$search%'
          
        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {



    $recursive = -1;


    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllLawopRequest($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllLawopRequest($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

