<?php

class UserLog extends AppModel {

  public $actsAs = array('Containable');

  public function addLogs($description, $action,$code = null, $acct_id = null, $member_id = null) {

    $this->save(array(

      'userId'     =>  AuthComponent::user('id'),

      'action'     =>  $action,

      'code'     =>  $code,

      'description'=>  $description,

      'accounting_entry_id' => $acct_id,

      'member_id' => $member_id

    ));

  }

  public function getAllLog($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    $roles = @$conditions['roles'];

    return "

      SELECT

        UserLog.*, 

        User.*

      FROM

        user_logs as UserLog   LEFT JOIN

        users as User ON UserLog.userId = User.id

      WHERE

        UserLog.visible = true $date AND

        (

          UserLog.code LIKE '%$search%'

        )     

      ORDER BY

        UserLog.id DESC     

    ";

  }

  public function countAllLog($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    $roles = @$conditions['roles'];

    return "

      SELECT

        count(*) as total

      FROM

        user_logs as UserLog   LEFT JOIN

        users as User ON UserLog.userId = User.id

      WHERE

        UserLog.visible = true $date AND

        (

          UserLog.code LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {



    $recursive = -1;


    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllLog($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllLog($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

