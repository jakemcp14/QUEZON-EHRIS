<?php

class ServiceRecord extends AppModel {

  public $actsAs = array('Containable');

ServiceRecord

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

        'msg' => 'Service Record already exists.'

      );

    } else {

      if ($this->save($data)) {

        $result = array(

          'ok'  => true,

          'msg' => 'Service Record has been saved.'

        );

      }

    }

    return $result;

  }

  public function getAllServiceRecord($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $date = @$conditions['date'];

    return "SELECT

        ServiceRecord.*

      FROM

        service_records as ServiceRecord

      WHERE

        ServiceRecord.visible = true $date AND

        (ServiceRecord.name LIKE '%$search%')        

      ORDER BY

        ServiceRecord.name ASC     

    ";

  }

  public function countAllServiceRecord($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        service_records as ServiceRecord

      WHERE

        ServiceRecord.visible = true $date AND

        (ServiceRecord.name LIKE '%$search%')

        ORDER BY

        ServiceRecord.name ASC

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {



    $recursive = -1;


    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllServiceRecord($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllServiceRecord($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

