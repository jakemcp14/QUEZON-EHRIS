<?php

class EvaluationJo extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'EvaluationSub' => array(

      'foreignKey' => 'evaluation_id'

    ),

  );

  public function getAllEvaluation($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        EvaluationJo.*,

        Employee.employeeNumber,

        CONCAT(Employee.lastName, ', ', IFNULL(Employee.firstName,''),'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,

        PlantillaPosition.name

      FROM

        evaluation_jos as EvaluationJo LEFT JOIN

        employees as Employee ON Employee.id = EvaluationJo.employee_id LEFT JOIN

        ( 

          SELECT

            PlantillaPosition.*

          FROM

            plantilla_positions as PlantillaPosition

          WHERE

            PlantillaPosition.visible = true
 
        ) as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId

      WHERE

        EvaluationJo.visible = true $date AND

        Employee.visible = true AND

        (

          Employee.employeeNumber LIKE '%$search%' OR 

          EvaluationJo.employee_name LIKE '%$search%' OR 

          EvaluationJo.rater_name LIKE '%$search%' OR 

          PlantillaPosition.name LIKE '%$search%' OR 

          EvaluationJo.date LIKE '%$search%' OR 

          EvaluationJo.remarks LIKE '%$search%'

        )

      ORDER BY

        EvaluationJo.id DESC

    ";

  }

  public function countAllEvaluation($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        evaluation_jos as EvaluationJo LEFT JOIN

        employees as Employee ON Employee.id = EvaluationJo.employee_id

      WHERE

        EvaluationJo.visible = true $date AND

        Employee.visible = true AND

        (

          Employee.employeeNumber LIKE '%$search%' OR 

          EvaluationJo.employee_name LIKE '%$search%' OR 

          EvaluationJo.rater_name LIKE '%$search%' OR 

          EvaluationJo.position_name LIKE '%$search%' OR 

          EvaluationJo.date LIKE '%$search%' OR 

          EvaluationJo.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllEvaluation($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllEvaluation($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}