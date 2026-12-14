<?php

App::uses('AppModel', 'Model');

class Register extends AppModel {

  public $actsAs = array('Containable');

  public function beforeSave($options = array()) {

    if (isset($this->data[$this->alias]['password'])) {

      $this->data[$this->alias]['password'] = AuthComponent::password($this->data[$this->alias]['password']);

    }

    return true;

  }

  public function validSave($data){

    $result = array();

    // transform data

    $data['username']       = properCase(@$data['username']);

    $existingConditions = array();

    $existingConditions['username'] = $data['username'];

    $existingConditions['visible'] = true;

    if (isset($data['id']))

      $existingConditions['id !='] = $data['id'];

    $existing = $this->existing($existingConditions);

    if ($existing) {

      $response = array(

        'ok'  => false,

        'msg' => 'Username already exists.'

      );

    } else {

      if ($this->save($data)) {

        $response = array(

          'ok'  => true,

          'msg' => 'Success.'

        );

      }

    }

    return $response;

  }

  public function getAllRegister($conditions=array()) {

    $condition = @$conditions['date'];

    // var_dump($condition);

    $search = addslashes(@$conditions['search']);

    return "SELECT

        Register.*

      FROM

        registers as Register

      WHERE

        Register.visible = true $condition AND

       (Register.username LIKE '%$search%' OR

        Register.employee_num LIKE '%$search%' OR

        Register.created LIKE '%$search%' OR

        Register.contact_no LIKE '%$search%' OR

        Register.email LIKE '%$search%' OR

        Register.approve LIKE '%$search%' OR

        Register.first_name LIKE '%$search%' OR

        Register.last_name LIKE '%$search%')

      ORDER BY

        Register.employee_num ASC

    ";

  }

  public function countAllRegister($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        registers as Register

      WHERE

        Register.visible = true $condition AND

       (Register.username LIKE '%$search%' OR

        Register.employee_num LIKE '%$search%' OR

        Register.created LIKE '%$search%' OR

        Register.contact_no LIKE '%$search%' OR

        Register.email LIKE '%$search%' OR

        Register.approve LIKE '%$search%' OR

        Register.first_name LIKE '%$search%' OR

        Register.last_name LIKE '%$search%')

        ORDER BY

        Register.employee_num ASC

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllRegister($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllRegister($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];  

  }

}