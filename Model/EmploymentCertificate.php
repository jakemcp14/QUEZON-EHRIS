<?php

class EmploymentCertificate extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );
  
  public function getAllEmploymentCertificate($conditions=array()) {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    return "SELECT

        EmploymentCertificate.*

      FROM

        employment_certificates as EmploymentCertificate

      WHERE

        EmploymentCertificate.visible = true $condition $status $employeeId AND

        (

          EmploymentCertificate.control_no LIKE '%$search%' OR 

          EmploymentCertificate.employee_name LIKE '%$search%' OR 

          EmploymentCertificate.employee_number LIKE '%$search%'

        )

      ORDER BY

        EmploymentCertificate.control_no DESC

    ";

  }

  public function countAllEmploymentCertificate($conditions=array()) {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    return "SELECT

        count(*) as total

      FROM

        employment_certificates as EmploymentCertificate

      WHERE

        EmploymentCertificate.visible = true $condition $status $employeeId AND

        (

          EmploymentCertificate.control_no LIKE '%$search%' OR 

          EmploymentCertificate.employee_name LIKE '%$search%' OR 

          EmploymentCertificate.employee_number LIKE '%$search%'
          
        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {



    $recursive = -1;


    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllEmploymentCertificate($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllEmploymentCertificate($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

