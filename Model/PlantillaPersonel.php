<?php

class PlantillaPersonel extends AppModel {

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'PlantillaOffice' => array(

    'foreignKey' => 'officeId'
 
    ),

    'PlantillaItem' => array(

    'foreignKey' => 'item_numberId'
 
    ),

    'PlantillaPosition' => array(

    'foreignKey' => 'positionId'
 
    ),

    'PlantillaSalarySchedule' => array(

    'foreignKey' => 'salary_scheduleId'
 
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

        'msg' => 'Plantilla Personel already exists.'

      );

    } else {

      if ($this->save($data)) {

        $result = array(

          'ok'  => true,

          'msg' => 'Plantilla Personel has been saved.'

        );

      }

    }

    return $result;

  }

  public function getAllPlantillaPersonel($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $date = @$conditions['date'];

    return "SELECT

        DISTINCT PlantillaPersonel.*

      FROM

        plantilla_personels as PlantillaPersonel

      LEFT join

     
          plantilla_personel_subs as PlantillaPersonelSub

      

       ON PlantillaPersonelSub.plantilla_personel_id = PlantillaPersonel.id

      WHERE

        PlantillaPersonel.visible = true $date AND

        (PlantillaPersonel.office_name LIKE '%$search%' OR

         PlantillaPersonelSub.item_num LIKE '%$search%')        

      ORDER BY

        PlantillaPersonel.office_name ASC     

    ";

  }

  public function countAllPlantillaPersonel($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        plantilla_personels as PlantillaPersonel

      LEFT join

   

          plantilla_personel_subs as PlantillaPersonelSub

       ON PlantillaPersonelSub.plantilla_personel_id = PlantillaPersonel.id

      WHERE

        PlantillaPersonel.visible = true $date AND

        (PlantillaPersonel.office_name LIKE '%$search%' OR

         PlantillaPersonelSub.item_num LIKE '%$search%')        

      ORDER BY

        PlantillaPersonel.office_name ASC

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {



    $recursive = -1;


    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPlantillaPersonel($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPlantillaPersonel($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

