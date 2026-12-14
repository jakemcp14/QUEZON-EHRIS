<?php

class IndividualPlan extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'IndividualPlanGoal' => array(

      'foreignKey' => 'individual_plan_id'

    ),

    'IndividualPlanObjective' => array(

      'foreignKey' => 'individual_plan_id'

    ),

  );

  public function getAllPlan($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        IndividualPlan.*

      FROM

        individual_plans as IndividualPlan 

      WHERE

        IndividualPlan.visible = true $date AND

        (

          IndividualPlan.code LIKE '%$search%' OR 

          IndividualPlan.date LIKE '%$search%' OR 

          IndividualPlan.remarks LIKE '%$search%'

        )

      ORDER BY

        IndividualPlan.id DESC

    ";

  }

  public function countAllPlan($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        individual_plans as IndividualPlan 

      WHERE

        IndividualPlan.visible = true $date AND

        (

          IndividualPlan.code LIKE '%$search%' OR 

          IndividualPlan.date LIKE '%$search%' OR 

          IndividualPlan.remarks LIKE '%$search%'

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