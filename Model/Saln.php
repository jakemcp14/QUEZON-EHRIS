<?php

class Saln extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'SalnChildren' => array(

      'foreignKey' => 'saln_id'

    ),

    'SalnReal' => array(

      'foreignKey' => 'saln_id'

    ),

    'SalnPersonal' => array(

      'foreignKey' => 'saln_id'

    ),

    'SalnLiability' => array(

      'foreignKey' => 'saln_id'

    ),

    'SalnEntity' => array(

      'foreignKey' => 'saln_id'

    ),

    'SalnRelative' => array(

      'foreignKey' => 'saln_id'

    ),

  );

  public function getAllSaln($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        Saln.*,

        Employee.employeeNumber,
        
        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,

        PlantillaPosition.name as position_name,

        CONCAT(IFNULL(Employee.residential_house_no,''),' ', IFNULL(Employee.residential_street,''),' ',IFNULL(Employee.residential_subdivision,''),' ',IFNULL(Employee.residential_barangay,''),' ',IFNULL(Employee.residential_city,''),' ',IFNULL(Employee.residential_province,''),' ',IFNULL(Employee.residential_zip,'')) as address

      FROM

        salns as Saln LEFT JOIN

        employees as Employee ON Saln.employee_id = Employee.id LEFT JOIN

        ( 

          SELECT

            PlantillaPosition.*

          FROM

            plantilla_positions as PlantillaPosition

          WHERE

            PlantillaPosition.visible = true
 
        ) as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId

      WHERE

        Saln.visible = true $date AND

        Employee.visible = true AND

        (

          Saln.code LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%' OR

          Employee.employeeNumber   LIKE          '%$search%' OR

          CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          PlantillaPosition.name LIKE '%$search%' OR

          CONCAT(IFNULL(Employee.residential_house_no,''),' ', IFNULL(Employee.residential_street,''),' ',IFNULL(Employee.residential_subdivision,''),' ',IFNULL(Employee.residential_barangay,''),' ',IFNULL(Employee.residential_city,''),' ',IFNULL(Employee.residential_province,''),' ',IFNULL(Employee.residential_zip,'')) LIKE '%$search%'

        )

      ORDER BY

        Saln.id DESC

    ";

  }

  public function countAllSaln($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        salns as Saln LEFT JOIN

        employees as Employee ON Saln.employee_id = Employee.id LEFT JOIN

        ( 

          SELECT

            PlantillaPosition.*

          FROM

            plantilla_positions as PlantillaPosition

          WHERE

            PlantillaPosition.visible = true
 
        ) as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId

      WHERE

        Saln.visible = true $date AND

        Employee.visible = true AND

        (

          Saln.code LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%' OR

          Employee.employeeNumber   LIKE          '%$search%' OR

          CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          PlantillaPosition.name LIKE '%$search%' OR

          CONCAT(IFNULL(Employee.residential_house_no,''),' ', IFNULL(Employee.residential_street,''),' ',IFNULL(Employee.residential_subdivision,''),' ',IFNULL(Employee.residential_barangay,''),' ',IFNULL(Employee.residential_city,''),' ',IFNULL(Employee.residential_province,''),' ',IFNULL(Employee.residential_zip,'')) LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllSaln($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllSaln($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}