<?php

class OutsideService extends AppModel {

	public $actsAs = array('Containable');
	
	public $validate = array();
	
	public $belongsTo = array(

		'Employee'

	);
	
	public $recursive = -1;
  
	public function validSave($data) {

    $result = array();
    
    $existingConditions = array();

    $existingConditions['employee_id'] = $data['employee_id'];

    $existingConditions['date'] = $data['date'];

    $existingConditions['visible'] = true;
      
    if (isset($data['id'])) {

      $existingConditions['id !='] = $data['id'];

    }

    $existing = $this->existing($existingConditions);

    if ($existing) {

      $result = array(

        'ok'  => false,

        'msg' => 'Outside Service of that employee for that date already exists.'

      );

    } else {

      if ($this->save($data)) {

        $result = array(

          'ok'  => true,

          'id'=> isset($data['id']) ? $data['id'] : $this->getLastInsertId(),

          'msg' => 'Outside Service has been saved.'

        );

      }

    }

    return $result;
  
  }

  public function getAllOutsideServices($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        OutsideService.id,

        OutsideService.amount,

        Employee.firstName,

        Employee.lastName,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,

        OutsideService.date

      FROM

        outside_services as OutsideService LEFT JOIN 

        employees as Employee ON Employee.id = OutsideService.employee_id

      WHERE

        OutsideService.visible = true $date  AND

        (

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )

      ORDER BY 

        full_name ASC
        
    ";

  }

  public function countAllOutsideServices($conditions = array()) {

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        outside_services as OutsideService LEFT JOIN 

        employees as Employee ON Employee.id = OutsideService.employee_id

      WHERE

        OutsideService.visible = true $date  AND

        (

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllOutsideServices($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllOutsideServices($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }
	
}
