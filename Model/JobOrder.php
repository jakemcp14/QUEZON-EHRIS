<?php

class JobOrder extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'JobOrderImage' => array(

      'foreignKey' => 'job_order_id'

    ),

  );

  public function getAllJobOrder($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT

        JobOrder.*

      FROM

        job_orders as JobOrder LEFT JOIN 

        employees as Employee ON Employee.id = JobOrder.employee_id

      WHERE

        JobOrder.visible = true $date $office_id $position_id AND

        (

          JobOrder.ref_no LIKE '%$search%' OR

          JobOrder.employee_name LIKE '%$search%' OR

          JobOrder.position_name LIKE '%$search%'

        )

      ORDER BY

        JobOrder.ref_no DESC

    ";

  }

  public function countAllJobOrder($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT

        count(*) as total

      FROM

        job_orders as JobOrder LEFT JOIN 

        employees as Employee ON Employee.id = JobOrder.employee_id

      WHERE

        JobOrder.visible = true $date $office_id $position_id AND

        (

          JobOrder.ref_no LIKE '%$search%' OR

          JobOrder.employee_name LIKE '%$search%' OR

          JobOrder.position_name LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllJobOrder($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllJobOrder($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}