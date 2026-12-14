<?php
class PlantillaSalarySchedule extends AppModel {

  public $actsAs = array('Containable');

  public function getAllPlantillaSalarySchedule($conditions=array()) {

    $search = addslashes(@$conditions['search']);

    $date = @$conditions['date'];
    $year = isset($conditions['year']) ? $conditions['year']:'';

    return "SELECT

        PlantillaSalarySchedule.*

      FROM

        plantilla_salary_schedules as PlantillaSalarySchedule

      WHERE

        PlantillaSalarySchedule.visible = true $date $year AND

        

       PlantillaSalarySchedule.step LIKE '%$search%'
     
      ORDER BY

        CAST(PlantillaSalarySchedule.step as decimal) ASC
    ";

  }

  public function countAllPlantillaSalarySchedule($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        plantilla_salary_schedules as PlantillaSalarySchedule
       
      WHERE

         PlantillaSalarySchedule.visible = true $date AND

        (PlantillaSalarySchedule.step LIKE '%$search%')

      ORDER BY

        PlantillaSalarySchedule.step ASC
        
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPlantillaSalarySchedule($extra['extra']['conditions']);
   
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPlantillaSalarySchedule($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}