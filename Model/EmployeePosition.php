<?php
class EmployeePosition extends AppModel {

  public $hasMany = array(

    'Member' => array(

      'foreignKey' => 'employmentPositionId'

    ),

  );

  public $belongsTo = array(

    'Department' => array(

      'foreignKey' => 'departmentId'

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

  public function getAllEmployeePositions($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        EmployeePosition.id,

        EmployeePosition.name,

        Department.name


      FROM

        employee_positions as EmployeePosition LEFT JOIN

        departments as Department ON Department.id = EmployeePosition.departmentId

      WHERE

        EmployeePosition.visible = true  AND
        (

          EmployeePosition.name   LIKE          '%$search%' OR

          Department.name LIKE                '%$search%'

        )

      ORDER BY 

        EmployeePosition.name ASC
        
    ";

  }

  public function countAllEmployeePositions($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        employee_positions as EmployeePosition LEFT JOIN

        departments as Department ON Department.id = EmployeePosition.departmentId

      WHERE

        EmployeePosition.visible = true  AND
        (

          EmployeePosition.name   LIKE          '%$search%' OR

          Department.name LIKE                '%$search%'

        )

      ORDER BY 

        EmployeePosition.name ASC

      ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllEmployeePositions($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllEmployeePositions($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}


