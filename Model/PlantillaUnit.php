<?php
class PlantillaUnit extends AppModel {


	public $actsAs = array('Containable');

  public function getAllData($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $date = @$conditions['date'];

    return "SELECT

        PlantillaUnit.*

      FROM

        plantilla_units as PlantillaUnit

      WHERE

        PlantillaUnit.visible = true $date AND

        (PlantillaUnit.name LIKE '%$search%')        

      ORDER BY

        PlantillaUnit.id ASC     

    ";

  }

  public function countAllData($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        plantilla_units as PlantillaUnit

      WHERE

        PlantillaUnit.visible = true $date AND

        (PlantillaUnit.name LIKE '%$search%')

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllData($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllData($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

