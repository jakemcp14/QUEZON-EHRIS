<?php

class TypeOfLeave extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

	public function validSave($data) {

    $result = array();

    // transform data

    $data['code'] = slug(@$data['name']);

    $data['name'] = properCase(@$data['name']);

    $data['description'] = strtolower(@$data['description']);



	    $existingConditions = array();

	    $existingConditions['code LIKE'] = strtolower($data['name']);

	    $existingConditions['name LIKE'] = $data['name'];

	    $existingConditions['visible'] = true;

	    

	    if (isset($data['id']))

	      $existingConditions['id !='] = $data['id'];



	    $existing = $this->existing($existingConditions);



	    if ($existing) {

	      $result = array(

	        'ok'  => false,

	        'msg' => 'TypeOfLeave already exists.',

	      );

	      return $result;

	    } else {

	      if ($this->save($data)) {

	        $result = array(

	          'ok'  => true,

	          'msg' => 'TypeOfLeave has been saved.'

	        );

	      }

	      return $result;

	    }    

  }

  public function getAllTypeOfLeaves($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        TypeOfLeave.*

      FROM

        type_of_leaves as TypeOfLeave

      WHERE

        TypeOfLeave.visible = true  AND

        (

          TypeOfLeave.name       LIKE  '%$search%'

        )

      ORDER BY 

        TypeOfLeave.id ASC
        
    ";

  }

  public function countAllTypeOfLeaves($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        type_of_leaves as TypeOfLeave

      WHERE

        TypeOfLeave.visible = true  AND

        (

          TypeOfLeave.name       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllTypeOfLeaves($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllTypeOfLeaves($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}