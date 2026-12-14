<?php

class Lap extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'LapSub' => array(

      'foreignKey' => 'lap_id'
      
    ),

  );

  public function getAllLap($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        Lap.*

      FROM

        laps as Lap 

      WHERE

        Lap.visible = true $date AND

        (

          Lap.code LIKE '%$search%' OR

          Lap.employeeNumber LIKE '%$search%' OR

          Lap.employee_name LIKE '%$search%' OR 

          Lap.date LIKE '%$search%' OR 

          Lap.remarks LIKE '%$search%'

        )

      ORDER BY

        Lap.code DESC

    ";

  }

  public function countAllLap($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        laps as Lap 

      WHERE

        Lap.visible = true $date AND

        (

          Lap.code LIKE '%$search%' OR

          Lap.employeeNumber LIKE '%$search%' OR

          Lap.employee_name LIKE '%$search%' OR 

          Lap.date LIKE '%$search%' OR 

          Lap.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllLap($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllLap($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}