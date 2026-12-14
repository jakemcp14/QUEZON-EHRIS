<?php

class PlantillaPosition extends AppModel {

	public $actsAs = array('Containable');

  public $hasOne = array(

    'PublicationVacantPosition' => array(

      'foreignKey' => 'PublicationVacantPositionId'

    )

  );

  public $belongsTo = array(

    'PlantillaSalarySchedule'=> array(

      'foreignKey' => 'salary_grade_id'

    ),

    'PlantillaOffice'=> array(

      'foreignKey' => 'office_id'

    ),

    'PlantillaItem'=> array(

      'foreignKey' => 'item_number_id'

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

        'msg' => 'Position already exists.'

      );

    } else {

      if ($this->save($data)) {

        $result = array(

          'ok'  => true,

          'msg' => 'Position has been saved.'

        );

      }

    }

    return $result;

  }

  public function getAllPlantillaPosition($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $date = @$conditions['date'];

    return "SELECT

        PlantillaPosition.*

      FROM

        plantilla_positions as PlantillaPosition

      WHERE

        PlantillaPosition.visible = true $date AND

        (

          PlantillaPosition.name LIKE '%$search%' OR

          PlantillaPosition.item_number LIKE '%$search%' 

        )        

      ORDER BY

        CAST(PlantillaPosition.item_number AS DECIMAL)  ASC     

    ";

  }

  public function countAllPlantillaPosition($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        plantilla_positions as PlantillaPosition

      WHERE

        PlantillaPosition.visible = true $date AND

        (

          PlantillaPosition.name LIKE '%$search%' OR

          PlantillaPosition.item_number LIKE '%$search%' 

        ) 

        ORDER BY

        PlantillaPosition.name ASC

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPlantillaPosition($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPlantillaPosition($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

