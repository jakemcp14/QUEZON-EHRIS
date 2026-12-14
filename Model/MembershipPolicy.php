<?php

class MembershipPolicy extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'PositionProfilingSub' => array(

      'foreignKey' => 'position_profiling_id'

    ),

  );

  public function getAllPolicy($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        MembershipPolicy.*

      FROM

        membership_policies as MembershipPolicy 

      WHERE

        MembershipPolicy.visible = true $date AND

        (

          MembershipPolicy.policy LIKE '%$search%' OR 

          MembershipPolicy.date LIKE '%$search%' OR 

          MembershipPolicy.remarks LIKE '%$search%'

        )

      ORDER BY

        MembershipPolicy.id DESC

    ";

  }

  public function countAllPolicy($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        membership_policies as MembershipPolicy 

      WHERE

        MembershipPolicy.visible = true $date AND

        (

          MembershipPolicy.policy LIKE '%$search%' OR 

          MembershipPolicy.date LIKE '%$search%' OR 

          MembershipPolicy.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPolicy($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPolicy($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}