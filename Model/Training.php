<?php
class Training extends AppModel {
  
  public $actsAs = array('Containable');
	
  public $belongsTo = array(
    'Employee' => array(
      'foreignKey' => 'employeeId'
    ),
		
  );

  public $hasMany = array(
    'User' => array(
      'foreignKey' => 'employeeId',
    ),
		'Training' => array(
			'foreignKey' => 'employeeId'
		),
	 'EmployeeTraining' => array(
      'foreignKey' => 'trainingId'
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
      'msg' => 'Training name is required.'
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
        'msg' => 'Training already exists.'
      );
    } else {
      if ($this->save($data)) {
        $result = array(
          'ok'  => true,
          'msg' => 'Training has been saved.'
        );
      }
    }
  }

  return $result;

  }

  public function getAllTrainings($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        Training.id,
    
        Training.name,

        Training.room,

        Training.date

      FROM

        trainings as Training

      WHERE

        Training.visible = true $date AND

        (

          Training.name      LIKE    '%$search%'  OR

          Training.room      LIKE    '%$search%' 

        )

      ORDER BY

        Training.created DESC
        
    ";

  }

  public function countAllTrainings($conditions = array()) {

    $date = @$conditions['date'];

    $search = @$conditions['search'];
    
    return "SELECT

        count(*) as total

      FROM

        trainings as Training

      WHERE

        Training.visible = true $date AND

        (

          Training.name      LIKE    '%$search%'  OR

          Training.room      LIKE    '%$search%' 

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllTrainings($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllTrainings($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}
