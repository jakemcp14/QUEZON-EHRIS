<?php

class PlantillaSection extends AppModel {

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

        'msg' => 'Section already exists.'

      );

    } else {

      if ($this->save($data)) {

        $result = array(

          'ok'  => true,

          'msg' => 'Section has been saved.'

        );

      }

    }

    return $result;

  }

  public function getAllPlantillaSection($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $date = @$conditions['date'];

    return "SELECT

        PlantillaSection.*

      FROM

        plantilla_sections as PlantillaSection

      WHERE

        PlantillaSection.visible = true $date AND

        (PlantillaSection.name LIKE '%$search%')        

      ORDER BY

        PlantillaSection.id ASC     

    ";

  }

  public function countAllPlantillaSection($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        plantilla_sections as PlantillaSection

      WHERE

        PlantillaSection.visible = true $date AND

        (PlantillaSection.name LIKE '%$search%')

        ORDER BY

        PlantillaSection.name ASC

    ";
  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPlantillaSection($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPlantillaSection($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

