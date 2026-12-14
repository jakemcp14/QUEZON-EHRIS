<?php

class TypeOfNationalAward extends AppModel {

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

	        'msg' => 'Type Of National Award already exists.',

	      );

	      return $result;

	    } else {

	      if ($this->save($data)) {

	        $result = array(

	          'ok'  => true,

	          'msg' => 'Type Of National Award has been saved.'

	        );

	      }

	      return $result;

	    }    

  }

  public function getAllTypeOfNationalAward($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        TypeOfNationalAward.*

      FROM

        type_of_national_awards as TypeOfNationalAward

      WHERE

        TypeOfNationalAward.visible = true  AND

        (

          TypeOfNationalAward.name       LIKE  '%$search%'

        )

      ORDER BY 

        TypeOfNationalAward.id ASC
        
    ";

  }

  public function countAllTypeOfNationalAward($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        type_of_national_awards as TypeOfNationalAward

      WHERE

        TypeOfNationalAward.visible = true  AND

        (

          TypeOfNationalAward.name       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllTypeOfNationalAward($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllTypeOfNationalAward($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}