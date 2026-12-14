<?php

class OrganizationPlan extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'OrganizationPlanStrategy' => array(

      'foreignKey' => 'organization_plan_id'

    ),

    'OrganizationPlanDevelopment' => array(

      'foreignKey' => 'organization_plan_id'

    ),

  );

  public function getAllPlan($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        OrganizationPlan.*

      FROM

        organization_plans as OrganizationPlan 

      WHERE

        OrganizationPlan.visible = true $date AND

        (

          OrganizationPlan.code LIKE '%$search%' OR 

          OrganizationPlan.date LIKE '%$search%' OR 

          OrganizationPlan.remarks LIKE '%$search%'

        )

      ORDER BY

        OrganizationPlan.id DESC

    ";

  }

  public function countAllPlan($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        organization_plans as OrganizationPlan 

      WHERE

        OrganizationPlan.visible = true $date AND

        (

          OrganizationPlan.code LIKE '%$search%' OR 

          OrganizationPlan.date LIKE '%$search%' OR 

          OrganizationPlan.remarks LIKE '%$search%'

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