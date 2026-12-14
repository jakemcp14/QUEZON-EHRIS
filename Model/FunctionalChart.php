<?php

class FunctionalChart extends AppModel {

  public $actsAs = array('Containable');

  public function getAllFuncChart($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        FunctionalChart.*

      FROM

        functional_charts as FunctionalChart 

      WHERE

        FunctionalChart.visible = true $date AND

        (

          FunctionalChart.reference LIKE '%$search%' OR 

          FunctionalChart.date LIKE '%$search%' OR 

          FunctionalChart.description LIKE '%$search%'

        )

      ORDER BY

        FunctionalChart.id DESC

    ";

  }

  public function countAllFuncChart($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        functional_charts as FunctionalChart 

      WHERE

        FunctionalChart.visible = true $date AND

        (

          FunctionalChart.reference LIKE '%$search%' OR 

          FunctionalChart.date LIKE '%$search%' OR 

          FunctionalChart.description LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllFuncChart($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllFuncChart($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}