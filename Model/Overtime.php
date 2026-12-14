<?php

class Overtime extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public function getAllOvertime($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        Overtime.*

      FROM

        overtimes as Overtime 

      WHERE

        Overtime.visible = true $date AND

        (

          Overtime.code LIKE '%$search%' OR

          Overtime.employee_name LIKE '%$search%' OR 

          Overtime.employee_number LIKE '%$search%' 

        )

      ORDER BY

        Overtime.id DESC

    ";

  }

  public function countAllOvertime($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        overtimes as Overtime 

      WHERE

        Overtime.visible = true $date AND

        (

          Overtime.code LIKE '%$search%' OR

          Overtime.employee_name LIKE '%$search%' OR 

          Overtime.employee_number LIKE '%$search%' 

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllOvertime($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllOvertime($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}