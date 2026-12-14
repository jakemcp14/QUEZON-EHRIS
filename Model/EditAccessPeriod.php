<?php

class EditAccessPeriod extends AppModel {

  public $actsAs = array('Containable');

  public function getAllEditAccessPeriod($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    $roles = @$conditions['roles'];

    return "

      SELECT

        EditAccessPeriod.*

      FROM

        edit_access_periods as EditAccessPeriod 

      WHERE

        EditAccessPeriod.visible = true AND

        (

          EditAccessPeriod.year LIKE '%$search%'

        )

      ORDER BY

        EditAccessPeriod.id ASC

    ";

  }

  public function countAllEditAccessPeriod($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    $roles = @$conditions['roles'];

    return "

      SELECT

        count(*) as total

      FROM

        edit_access_periods as EditAccessPeriod 

      WHERE

        EditAccessPeriod.visible = true AND

        (

          EditAccessPeriod.year LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllEditAccessPeriod($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllEditAccessPeriod($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}