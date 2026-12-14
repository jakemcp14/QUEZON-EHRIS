<?php
class Seminar extends AppModel {
	public $actsAs = array('Containable');
	
	public $validate = array();
	
	public $belongsTo = array(
		'Employee' => array(
			'foreignKey' => 'employeeId'
		),
	);
	
	
	public $hasMany = array(
		'UserProject' => array(
			'foreignKey' => 'seminarId'
		),
		'UserLog' => array(
			'foreignKey' => 'seminarId'
		),
		'UserPermission' => array(
			'foreignKey' => 'seminarId'
		),
		    'User' => array(
      'foreignKey' => 'seminarId',
    ),
    'EmployeeSeminar' => array(
      'foreignKey' => 'seminarId'
    ),
    
	);
	
	public $recursive = -1;
  
	public function validSave($data) {
  $result = array();

  // transform data
  $data['name']  = properCase(@$data['name']);

  // validate name
  if (validate($data['name'])) {
    $result = array(
      'ok'  => false,
      'msg' => 'Seminar name is required.'
    );

  } else {
    $existingConditions = array();
    $existingConditions['name LIKE'] = $data['name'];
    $existingConditions['visible']   = true;

    if (isset($data['id']))
      $existingConditions['id !='] = $data['id'];

    $existing = $this->existing($existingConditions);

    if ($existing) {
      $result = array(
        'ok'  => false,
        'msg' => 'Seminar already exists.'
      );
    } else {
      if ($this->save($data)) {
        $result = array(
          'ok'  => true,
          'msg' => 'Seminar has been saved.'
        );
      }
    }
  }

  return $result;

  }

  public function getAllSeminars($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        Seminar.id,
    
        Seminar.name,

        Seminar.location,

        Seminar.date

      FROM

        seminars as Seminar

      WHERE

        Seminar.visible = true $date AND

        (

          Seminar.name      LIKE    '%$search%'  OR

          Seminar.location      LIKE    '%$search%' 

        )

      ORDER BY

        Seminar.created DESC
        
    ";

  }

  public function countAllSeminars($conditions = array()) {

    $date = @$conditions['date'];

    $search = @$conditions['search'];
    
    return "SELECT

        count(*) as total

      FROM

        seminars as Seminar

      WHERE

        Seminar.visible = true $date AND

        (

          Seminar.name      LIKE    '%$search%'  OR

          Seminar.location      LIKE    '%$search%' 

        ) 
        
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllSeminars($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllSeminars($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }
	
}
