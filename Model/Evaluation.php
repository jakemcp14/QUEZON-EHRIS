<?php

class Evaluation extends AppModel {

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

        Evaluation.*

      FROM

        evaluations as Evaluation 

      WHERE

        Evaluation.visible = true $date AND

        (

          Evaluation.employee_name LIKE '%$search%' OR 

          Evaluation.rater_name LIKE '%$search%' OR 

          Evaluation.position_name LIKE '%$search%' OR 

          Evaluation.date LIKE '%$search%' OR 

          Evaluation.remarks LIKE '%$search%'

        )

      ORDER BY

        Evaluation.id DESC

    ";

  }

  public function countAllEvaluation($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        evaluations as Evaluation 

      WHERE

        Evaluation.visible = true $date AND

        (

          Evaluation.employee_name LIKE '%$search%' OR 

          Evaluation.rater_name LIKE '%$search%' OR 

          Evaluation.position_name LIKE '%$search%' OR 

          Evaluation.date LIKE '%$search%' OR 

          Evaluation.remarks LIKE '%$search%'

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