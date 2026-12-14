<?php

class ChiefApprover extends AppModel {

  public $actsAs = array('Containable');

  public function getAllChiefApprover($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        ChiefApprover.*

      FROM

        chief_approvers as ChiefApprover 

      WHERE

        ChiefApprover.visible = true $date AND

        (

          ChiefApprover.code LIKE '%$search%' OR

          ChiefApprover.chief_name LIKE '%$search%' OR 

          ChiefApprover.approver_name LIKE '%$search%' OR

          ChiefApprover.confirmee_name LIKE '%$search%'

        )

      ORDER BY

        ChiefApprover.id DESC

    ";

  }

  public function countAllChiefApprover($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        chief_approvers as ChiefApprover 

      WHERE

        ChiefApprover.visible = true $date AND

        (

          ChiefApprover.code LIKE '%$search%' OR

          ChiefApprover.chief_name LIKE '%$search%' OR 

          ChiefApprover.approver_name LIKE '%$search%' OR

          ChiefApprover.confirmee_name LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllChiefApprover($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllChiefApprover($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}