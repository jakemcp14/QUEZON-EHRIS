<?php

class PlantillaDivision extends AppModel {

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

        'msg' => 'Division already exists.'

      );

    } else {

      if ($this->save($data)) {

        $result = array(

          'ok'  => true,

          'msg' => 'Division has been saved.'

        );


      }

    }

    return $result;

  }

  public function getAllPlantillaDivision($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $date = @$conditions['date'];

    return "SELECT

        PlantillaDivision.*

      FROM

        plantilla_divisions as PlantillaDivision

      WHERE

        PlantillaDivision.visible = true $date AND

        (PlantillaDivision.name LIKE '%$search%')        

      ORDER BY

        PlantillaDivision.id ASC     

    ";

  }

  public function countAllPlantillaDivision($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        plantilla_divisions as PlantillaDivision

      WHERE

        PlantillaDivision.visible = true $date AND

        (PlantillaDivision.name LIKE '%$search%')

        ORDER BY

        PlantillaDivision.name ASC

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPlantillaDivision($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPlantillaDivision($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

