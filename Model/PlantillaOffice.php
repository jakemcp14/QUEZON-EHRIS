<?php

class PlantillaOffice extends AppModel {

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

  public function getAllPlantillaOffice($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $date = @$conditions['date'];

    return "SELECT

        PlantillaOffice.*

      FROM

        plantilla_offices as PlantillaOffice

      WHERE

        PlantillaOffice.visible = true $date AND

        (

          PlantillaOffice.name LIKE '%$search%' OR

          PlantillaOffice.certify LIKE '%$search%' OR

          PlantillaOffice.approver LIKE '%$search%' OR

          PlantillaOffice.confirmee LIKE '%$search%'

        )        

      ORDER BY

        PlantillaOffice.id ASC     

    ";

  }

  public function countAllPlantillaOffice($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        plantilla_offices as PlantillaOffice

      WHERE

        PlantillaOffice.visible = true $date AND

        (

          PlantillaOffice.name LIKE '%$search%' OR

          PlantillaOffice.certify LIKE '%$search%' OR

          PlantillaOffice.approver LIKE '%$search%' OR

          PlantillaOffice.confirmee LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {



    $recursive = -1;


    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPlantillaOffice($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPlantillaOffice($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

