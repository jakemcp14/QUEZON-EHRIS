<?php

class LeavePermitApplication extends AppModel {

	public $actsAs = array('Containable');

  // public $hasOne = array(

  //   'Crud'       => array(

  //   'foreignKey' => 'crudStatusId'

  //   )

  // );

  public function validSave($data){

    $result = array();

    // transform data

    $data['name']       = properCase(@$data['name']);

    $existingConditions = array();

    $existingConditions['name'] = $data['name'];

    $existingConditions['visible'] = true;   

    if (isset($data['id']))

      $existingConditions['id !='] = $data['id'];

    $existing = $this->existing($existingConditions);

    if ($existing) {

      $result = array(

        'ok'  => false,

        'msg' => 'Leave Permit Application already exists.'

      );

    } else {

      if ($this->save($data)) {

        $result = array(

          'ok'  => true,

          'msg' => 'Leave Permit Application has been saved.'

        );

      }

    }

    return $result;

  }

  public function getAllLeavePermitApplication($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $date = @$conditions['date'];

    return "SELECT

        LeavePermitApplication.*

      FROM

        leave_permit_applications as LeavePermitApplication

      WHERE

        LeavePermitApplication.visible = true $date AND

        (LeavePermitApplication.name LIKE '%$search%')        

      ORDER BY

        LeavePermitApplication.name ASC     

    ";

  }

  public function countAllLeavePermitApplication($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        leave_permit_applications as LeavePermitApplication

      WHERE

        LeavePermitApplication.visible = true $date AND

        (LeavePermitApplication.name LIKE '%$search%')

        ORDER BY

        LeavePermitApplication.name ASC

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {



    $recursive = -1;


    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllLeavePermitApplication($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllLeavePermitApplication($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

