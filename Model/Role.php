<?php

class Role extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'RolePermission' => array(

      'foreignKey' => 'role_id'

    )

  );

  public function getAll($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        Role.*

      FROM

        roles as Role 

      WHERE

        Role.visible = true $date AND

        (

          Role.code LIKE '%$search%'

        )

      ORDER BY

        Role.id DESC

    ";

  }

  public function countAll($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        roles as Role 

      WHERE

        Role.visible = true $date AND

        (

          Role.code LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAll($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAll($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}