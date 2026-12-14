<?php

class RaterBuildUp extends AppModel {

  public $actsAs = array('Containable');

  public function getAllRater($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        RaterBuildUp.*

      FROM

        rater_build_ups as RaterBuildUp 

      WHERE

        RaterBuildUp.visible = true $date AND

        (

          RaterBuildUp.rater LIKE '%$search%' OR 

          RaterBuildUp.date LIKE '%$search%' OR 

          RaterBuildUp.remarks LIKE '%$search%'

        )

      ORDER BY

        RaterBuildUp.id DESC

    ";

  }

  public function countAllRater($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        rater_build_ups as RaterBuildUp 

      WHERE

        RaterBuildUp.visible = true $date AND

        (

          RaterBuildUp.rater LIKE '%$search%' OR 

          RaterBuildUp.date LIKE '%$search%' OR 

          RaterBuildUp.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllRater($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllRater($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}