<?php

class PlantillaItem extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'PlantillaPosition' => array(

    'foreignKey' => 'PlantillaPositionId'
 
    )

  );

  public function validSave($data){

    $result = array();

    // transform data

    $data['item_num']       = properCase(@$data['item_num']);

    $existingConditions = array();

    $existingConditions['item_num'] = $data['item_num'];

    $existingConditions['visible'] = true;   

    if (isset($data['id']))

      $existingConditions['id !='] = $data['id'];

    $existing = $this->existing($existingConditions);

    if ($existing) {

      $result = array(

        'ok'  => false,

        'msg' => 'Office already exists.'

      );

    } else {

      if ($this->save($data)) {

        $result = array(

          'ok'  => true,

          'msg' => 'Office has been saved.'

        );

      }

    }

    return $result;

  }

  public function getAllPlantillaItem($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $date = @$conditions['date'];

    return "SELECT

        PlantillaItem.*

      FROM

        plantilla_items as PlantillaItem 

      WHERE

        PlantillaItem.visible = true $date AND

        PlantillaItem.item_num LIKE '%$search%'       

      ORDER BY

        PlantillaItem.orderBy ASC   

    ";

  }

  public function countAllPlantillaItem($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        plantilla_items as PlantillaItem

      WHERE

        PlantillaItem.visible = true $date AND

        PlantillaItem.item_num LIKE '%$search%'

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPlantillaItem($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPlantillaItem($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

