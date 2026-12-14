<?php

class TypeOfIncentive extends AppModel {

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

	        'msg' => 'Type Of Incentive already exists.',

	      );

	      return $result;

	    } else {

	      if ($this->save($data)) {

	        $result = array(

	          'ok'  => true,

	          'msg' => 'Type Of Incentive has been saved.'

	        );

	      }

	      return $result;

	    }    

  }

  public function getAllTypeOfIncentive($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        TypeOfIncentive.*

      FROM

        type_of_incentives as TypeOfIncentive

      WHERE

        TypeOfIncentive.visible = true  AND

        (

          TypeOfIncentive.name       LIKE  '%$search%'

        )

      ORDER BY 

        TypeOfIncentive.id ASC
        
    ";

  }

  public function countAllTypeOfIncentive($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        type_of_incentives as TypeOfIncentive

      WHERE

        TypeOfIncentive.visible = true  AND

        (

          TypeOfIncentive.name       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllTypeOfIncentive($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllTypeOfIncentive($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}