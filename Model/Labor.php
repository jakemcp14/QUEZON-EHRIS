<?php
class Labor extends AppModel {
 
  public $recursive = -1;

  public $actsAs = array('Containable');
  
  public $validate = array();

  public $hasMany = array(

    'LaborChildren'  =>  array(

      'foreignKey' => 'laborId'

    ),

    'ProjectPersonel' => array(

      'foreignKey' => 'laborId'

    ),

    'OvertimeRequest' => array(

      'foreignKey' => 'laborId'

    ),

    'DailyTimeRecord' => array(

      'foreignKey' => 'laborId'

    ),

    'CashAdvance'  =>  array(

      'foreignKey' => 'labor_id'

    ),

    'Vale'  =>  array(

      'foreignKey' => 'labor_id'

    ),

    'Store'  =>  array(

      'foreignKey' => 'labor_id'

    ),

    'Meal'  =>  array(

      'foreignKey' => 'labor_id'

    ),

    'PersonalPropertyEquipment'  =>  array(

      'foreignKey' => 'employee_id'

    ),

    'EmployeePerformance'  =>  array(

      'foreignKey' => 'labor_id'

    ),     

  );

  public $belongsTo = array(

    'EmployeePosition' => array(

      'foreignKey' => 'positionId'

    ),

  );

  public $hasOne = array(

    'LaborPds'  =>  array(

      'foreignKey' => 'laborId'

    ),

  );
  
  public $virtualFields = array(

    'full_name' => 'CONCAT(Labor.lastName, " ", Labor.firstName,IFNULL(CONCAT(" ",Labor.middleName),""))',
    
  ); 
  
  public function validSave($data) {

    $result = array();

    // validate username
    if (validate(@$data['lastName'])) {

      $result = array(

        'ok'  => false,

        'msg' => 'lastName is required.'

      );

    } else {

      $existingConditions = array();

      $existingConditions['lastName LIKE'] = $data['lastName'];

      $existingConditions['firstName LIKE'] = $data['firstName'];

      $existingConditions['visible'] = true;

      if (isset($data['id']))

        $existingConditions['id !='] = $data['id'];

      $existing = $this->existing($existingConditions);

      if ($existing) {

        $result = array(

          'ok'  => false,

          'msg' => 'Labor has already exists.'

        );

      } else {

        if ($this->save($data)) {

          $result = array(

            'ok'  => true,

            'msg' => 'Labor has been saved.'

          );

        }

      }

    }

    return $result;

  }

  public function getAllLaborers($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        Labor.id,

        Labor.personnelNumber,

        Labor.firstName,

        Labor.lastName,

        CONCAT(Labor.lastName, ', ', Labor.firstName,'', IFNULL(CONCAT(' ',Labor.middleName), '')) as full_name,

        Labor.date,

        Labor.status


      FROM

        labors as Labor

      WHERE

        Labor.visible = true $date  AND
        (

          Labor.personnelNumber   LIKE          '%$search%' OR

           CONCAT(Labor.personnelNumber, ' - ', Labor.lastName, ' ', Labor.firstName, '',IFNULL(CONCAT(', ',Labor.middleName),'')) LIKE '%$search%' OR

           CONCAT(Labor.lastName, ' ', Labor.firstName,'', IFNULL(CONCAT(', ',Labor.middleName), '')) LIKE '%$search%' OR 

           CONCAT(Labor.firstName, ' ', Labor.lastName)  LIKE '%$search%' OR

           CONCAT(Labor.lastName, ' ', Labor.firstName)  LIKE '%$search%'

        )

      ORDER BY 

        full_name ASC
        
    ";

  }

  public function countAllLaborers($conditions = array()) {

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        labors as Labor

       WHERE

        Labor.visible = true $date  AND

        (

          Labor.personnelNumber     LIKE          '%$search%' OR

           CONCAT(Labor.personnelNumber, ' - ', Labor.lastName, ' ', Labor.firstName, '',IFNULL(CONCAT(', ',Labor.middleName),'')) LIKE '%$search%' OR

           CONCAT(Labor.lastName, ' ', Labor.firstName,'', IFNULL(CONCAT(', ',Labor.middleName), '')) LIKE '%$search%' OR 

           CONCAT(Labor.firstName, ' ', Labor.lastName)  LIKE '%$search%' OR

           CONCAT(Labor.lastName, ' ', Labor.firstName)  LIKE '%$search%'

        )

        
      ORDER BY 

        Labor.firstName ASC,

        Labor.lastName ASC,

        Labor.middleName ASC

      ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllLaborers($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllLaborers($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }
  
}
