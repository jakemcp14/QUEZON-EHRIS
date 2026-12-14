<?php

class PtwarKrasKpi extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

    'PlantillaOffice' => array(

      'foreignKey' => 'office_id'

    )

  );

  public $hasMany = array(

    'PtwarKrasKpiRecord' => array(

      'foreignKey' => 'ptwar_id'

    ),

  );

  public function getAllPlan($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        PtwarKrasKpi.*,
        
        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,

        PlantillaPosition.name,

        PlantillaOffice.name

      FROM

        ptwar_kras_kpis as PtwarKrasKpi LEFT JOIN

        employees as Employee ON PtwarKrasKpi.employee_id = Employee.id LEFT JOIN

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
 
        ) as PlantillaOffice ON PlantillaOffice.id = PtwarKrasKpi.office_id

      WHERE

        PtwarKrasKpi.visible = true $date AND

        (

          PtwarKrasKpi.reference LIKE '%$search%' OR 

          PtwarKrasKpi.date LIKE '%$search%' OR 

          PtwarKrasKpi.remarks LIKE '%$search%' OR

          Employee.employeeNumber   LIKE          '%$search%' OR

          CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          PlantillaPosition.name LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' 

        )

      GROUP BY

        PtwarKrasKpi.id 

      ORDER BY

        PtwarKrasKpi.id DESC

    ";

  }

  public function countAllPlan($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        ptwar_kras_kpis as PtwarKrasKpi LEFT JOIN

        employees as Employee ON PtwarKrasKpi.employee_id = Employee.id LEFT JOIN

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
 
        ) as PlantillaOffice ON PlantillaOffice.id = PtwarKrasKpi.office_id

      WHERE

        PtwarKrasKpi.visible = true $date AND

        (

          PtwarKrasKpi.reference LIKE '%$search%' OR 

          PtwarKrasKpi.date LIKE '%$search%' OR 

          PtwarKrasKpi.remarks LIKE '%$search%' OR

          Employee.employeeNumber   LIKE          '%$search%' OR

          CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          PlantillaPosition.name LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' 

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPlan($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPlan($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}