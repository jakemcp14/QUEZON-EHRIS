<?php

class PasswordRequest extends AppModel {

	public $actsAs = array('Containable');

  public $hasOne = array(

    'Crud'       => array(

    'foreignKey' => 'crudStatusId'

    )

  );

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

        'msg' => 'Request already exists.'

      );

    } else {

      if ($this->save($data)) {

        $result = array(

          'ok'  => true,

          'msg' => 'Request has been saved.'

        );

      }

    }

    return $result;

  }

  public function getAllPasswordRequest($conditions=array()) {

    $search = addslashes(@$conditions['search']);

    $date = @$conditions['date'];

    return "SELECT

        PasswordRequest.*

      FROM

        password_requests as PasswordRequest

      WHERE

        PasswordRequest.visible = true $date AND

        (PasswordRequest.emp_num LIKE '%$search%' OR

         PasswordRequest.contact LIKE '%$search%' OR

         PasswordRequest.email LIKE '%$search%')        

      ORDER BY

        PasswordRequest.emp_num ASC     

    ";

  }

  public function countAllPasswordRequest($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        password_requests as PasswordRequest

      WHERE

        PasswordRequest.visible = true $date AND

        (PasswordRequest.emp_num LIKE '%$search%')

        ORDER BY

        PasswordRequest.emp_num ASC 

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {



    $recursive = -1;


    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPasswordRequest($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPasswordRequest($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

