<?php

class PositionChart extends AppModel {

  public $actsAs = array('Containable');

  public function getAllPosChart($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        PositionChart.*

      FROM

        position_charts as PositionChart 

      WHERE

        PositionChart.visible = true $date AND

        (

          PositionChart.reference LIKE '%$search%' OR 

          PositionChart.date LIKE '%$search%' OR 

          PositionChart.description LIKE '%$search%'

        )

      ORDER BY

        PositionChart.id DESC

    ";

  }

  public function countAllPosChart($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        position_charts as PositionChart 

      WHERE

        PositionChart.visible = true $date AND

        (

          PositionChart.reference LIKE '%$search%' OR 

          PositionChart.date LIKE '%$search%' OR 

          PositionChart.description LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPosChart($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPosChart($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}