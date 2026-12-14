<?php

class Permission extends AppModel {



	public $recursive = -1;

	public $actsAs = array('Containable');



  public $hasMany = array(

    'UserPermission'

  );

  public function getAllPermissions($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        Permission.id,

        Permission.module,

        Permission.action


      FROM

        permissions as Permission

      WHERE

        Permission.visible = true AND

        (

          Permission.module   LIKE  '%$search%'  OR

          Permission.action   LIKE  '%$search%'

        )

      ORDER BY

      Permission.module, Permission.action
      
    ";

  }

  public function countAllPermissions($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        permissions as Permission

      WHERE

        Permission.visible = true AND

        (

          Permission.module   LIKE  '%$search%'  OR

          Permission.action   LIKE  '%$search%'

        )

      
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPermissions($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPermissions($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}