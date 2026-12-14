<?php

class PdsRequest extends AppModel {

  public $actsAs = array('Containable');

  public $hasOne = array(

    'TmpEmployee' => array(

      'foreignKey' => 'request_id'

    ),

    'TmpEmployeePds' => array(

      'foreignKey' => 'request_id',

    ),

  );

  public $hasMany = array(

    'TmpEmployeeChildren' => array(

      'foreignKey' => 'request_id',

    ),

    'TmpEmployeeService' => array(

      'foreignKey' => 'request_id',

    ),

    'TmpEmployeeVoluntary' => array(

      'foreignKey' => 'request_id',

    ),

    'TmpEmployeeLearning' => array(

      'foreignKey' => 'request_id',

    ),

    'TmpEmployeeOther' => array(

      'foreignKey' => 'request_id',

    ),

    'TmpEmployeeReference' => array(

      'foreignKey' => 'request_id',

    ),

    'TmpEmployeePreviousEmployer' => array(

      'foreignKey' => 'request_id',

    ),

    'TmpEmployeeSalary' => array(

      'foreignKey' => 'request_id',

    ),

    'TmpEmployeeBonus' => array(

      'foreignKey' => 'request_id',

    ),

    'TmpEmploymentStatus' => array(

      'foreignKey' => 'request_id',

    ),

  );

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

  );

  public function getAllData($conditions=array()) {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];


    return "SELECT

        PdsRequest.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,

        Employee.employeeNumber,

        PlantillaPosition.name,

        PlantillaOffice.name,

        Employee.designation

      FROM

        pds_requests as PdsRequest LEFT JOIN

        employees as Employee ON Employee.id = PdsRequest.employee_id LEFT JOIN

        ( 

          SELECT

            PlantillaPosition.*

          FROM

            plantilla_positions as PlantillaPosition

          WHERE

            PlantillaPosition.visible = true
 
        ) as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

        ( 

          SELECT

            PlantillaOffice.*

          FROM

            plantilla_offices as PlantillaOffice

          WHERE

            PlantillaOffice.visible = true
 
        ) as PlantillaOffice ON PlantillaOffice.id = Employee.officeId

      WHERE

        PdsRequest.visible = true $condition $status $employeeId $position_id $office_id AND

        Employee.visible = true AND

        (

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%' OR

          PlantillaPosition.name LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%'

        )

      GROUP BY

        PdsRequest.id

      ORDER BY

        PdsRequest.id DESC

    ";

  }

  public function countAllData($conditions=array()) {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT count(*) as total FROM(

      SELECT

        PdsRequest.id

      FROM

        pds_requests as PdsRequest LEFT JOIN

        employees as Employee ON Employee.id = PdsRequest.employee_id LEFT JOIN

        ( 

          SELECT

            PlantillaPosition.*

          FROM

            plantilla_positions as PlantillaPosition

          WHERE

            PlantillaPosition.visible = true
 
        ) as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

        ( 

          SELECT

            PlantillaOffice.*

          FROM

            plantilla_offices as PlantillaOffice

          WHERE

            PlantillaOffice.visible = true
 
        ) as PlantillaOffice ON PlantillaOffice.id = Employee.officeId

      WHERE

        PdsRequest.visible = true $condition $status $employeeId $position_id $office_id AND

        Employee.visible = true AND

        (

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%' OR

          PlantillaPosition.name LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%'

        )

      GROUP BY

        PdsRequest.id

    ) as PdsRequest ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {


    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllData($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllData($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

