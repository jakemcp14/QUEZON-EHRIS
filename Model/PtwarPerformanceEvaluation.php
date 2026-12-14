<?php

class PtwarPerformanceEvaluation extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

    'PtwarKrasKpi' => array(

      'foreignKey' => 'ptwar_id'

    ),

  );

  public $hasMany = array(

    'PtwarPerformanceEvaluationRecord' => array(

      'foreignKey' => 'ptwar_id'

    ),

    'PtwarPerformanceEvaluationJob' => array(

      'foreignKey' => 'ptwar_id'

    ),

  );

  public function getAllPlan($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        PtwarPerformanceEvaluation.*,
        
        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,

        PlantillaPosition.name,

        PlantillaOffice.name

      FROM

        ptwar_performance_evaluations as PtwarPerformanceEvaluation LEFT JOIN

        employees as Employee ON PtwarPerformanceEvaluation.employee_id = Employee.id LEFT JOIN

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

        PtwarPerformanceEvaluation.visible = true $date AND

        (

          PtwarPerformanceEvaluation.reference LIKE '%$search%' OR 

          PtwarPerformanceEvaluation.date LIKE '%$search%' OR 

          PtwarPerformanceEvaluation.remarks LIKE '%$search%' OR

          Employee.employeeNumber   LIKE          '%$search%' OR

          CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          PlantillaPosition.name LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' 

        )

      GROUP BY

        PtwarPerformanceEvaluation.id

      ORDER BY

        PtwarPerformanceEvaluation.id DESC

    ";

  }

  public function countAllPlan($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        ptwar_performance_evaluations as PtwarPerformanceEvaluation LEFT JOIN

        employees as Employee ON PtwarPerformanceEvaluation.employee_id = Employee.id LEFT JOIN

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

        PtwarPerformanceEvaluation.visible = true $date AND

        (

          PtwarPerformanceEvaluation.reference LIKE '%$search%' OR 

          PtwarPerformanceEvaluation.date LIKE '%$search%' OR 

          PtwarPerformanceEvaluation.remarks LIKE '%$search%' OR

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