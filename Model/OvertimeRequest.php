<?php

class OvertimeRequest extends AppModel {

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employeeId'

    ),

    'Labor' => array(

      'foreignKey' => 'laborId'

    ),

    'Department' => array(

      'foreignKey' => 'department_id'

    ),

    'Project' => array(

      'foreignKey' => 'projectId'
    ),

  );

  public $hasMany = array(

    'OvertimeRequestEmployee' => array(

      'foreignKey' => 'overtime_request_id'

    ),
    
  );

  public function getAllOvertimeRequests($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        OvertimeRequest.id,

        OvertimeRequest.control_number,

        Employee.firstName,

        Employee.lastName,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,

        OvertimeRequest.date_request,

        OvertimeRequest.status,

        OvertimeRequest.hours


      FROM

        overtime_requests as OvertimeRequest LEFT JOIN

        employees as Employee ON Employee.id = OvertimeRequest.employeeId

      WHERE

        OvertimeRequest.visible = true $date  AND

        (

          OvertimeRequest.control_number  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' 

        )

      ORDER BY 

        OvertimeRequest.control_number DESC
        
    ";

  }

  public function countAllOvertimeRequests($conditions = array()) {

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        overtime_requests as OvertimeRequest LEFT JOIN

        employees as Employee ON Employee.id = OvertimeRequest.employeeId

      WHERE

        OvertimeRequest.visible = true $date  AND

        (

          OvertimeRequest.control_number  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllOvertimeRequests($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllOvertimeRequests($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}
