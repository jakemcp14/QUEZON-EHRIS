<?php
class PlantillaPersonnel extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'PlantillaPersonnelImage' => array(

      'foreignKey' => 'plantilla_personnel_id'

    ),

    'CoterminousImage' => array(

      'foreignKey' => 'plantilla_personnel_id'

    ),

    'CasualImage' => array(

      'foreignKey' => 'casual_id'

    ),

    'JobOrderImage' => array(

      'foreignKey' => 'job_order_id'

    ),

    'ContractServiceImage' => array(

      'foreignKey' => 'contract_service_id'

    ),

    'OutsourceImage' => array(

      'foreignKey' => 'outsource_id'

    ),

    'ContractualImage' => array(

      'foreignKey' => 'contractual_id'

    ),

    'ProbationaryImage' => array( 

      'foreignKey' => 'probationary_id'

    )

  );

  public function getAllPlantillaPersonnel($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $expired = isset($conditions['expired']) ? $conditions['expired']: '';

    $appointment_status = @$conditions['appointment_status'];
    
    return "SELECT

        PlantillaPersonnel.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

        Employee.*,

        EmployeePds.tin,

        PlantillaPosition.name

      FROM

        plantilla_personnels as PlantillaPersonnel LEFT JOIN 

        employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

        employee_pds as EmployeePds ON EmployeePds.employeeId = Employee.id LEFT JOIN

        plantilla_positions as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId

      WHERE

        PlantillaPersonnel.visible = true $date $position_id $office_id $appointment_status $expired AND

        Employee.visible = true AND

        EmployeePds.visible = true AND 

        PlantillaPosition.visible = true AND

        (

          PlantillaPersonnel.employee_name LIKE '%$search%' OR

          PlantillaPersonnel.item_number LIKE '%$search%' OR

          PlantillaPersonnel.position_name LIKE '%$search%' OR

          PlantillaPersonnel.office_name LIKE '%$search%' OR

          PlantillaPersonnel.authorized LIKE '%$search%' OR

          PlantillaPersonnel.actual LIKE '%$search%' OR

          PlantillaPersonnel.step LIKE '%$search%'  OR

          PlantillaPersonnel.level LIKE '%$search%' OR

          PlantillaPersonnel.attribution LIKE '%$search%' OR

          PlantillaPersonnel.eligibility LIKE '%$search%'

        )

      ORDER BY

        PlantillaPersonnel.id ASC
    ";

  }

  public function countAllPlantillaPersonnel($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $appointment_status = @$conditions['appointment_status'];

    $expired = isset($conditions['expired']) ? $conditions['expired']: '';

    return "SELECT count(*) as total FROM (

      SELECT 

        PlantillaPersonnel.id

      FROM

        plantilla_personnels as PlantillaPersonnel LEFT JOIN 

        employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

        employee_pds as EmployeePds ON EmployeePds.employeeId = Employee.id LEFT JOIN

        plantilla_positions as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId

      WHERE

        PlantillaPersonnel.visible = true $date $position_id $office_id $appointment_status $expired AND

        Employee.visible = true AND

        EmployeePds.visible = true AND 

        PlantillaPosition.visible = true AND

        (

          PlantillaPersonnel.employee_name LIKE '%$search%' OR

          PlantillaPersonnel.item_number LIKE '%$search%' OR

          PlantillaPersonnel.position_name LIKE '%$search%' OR

          PlantillaPersonnel.office_name LIKE '%$search%' OR

          PlantillaPersonnel.authorized LIKE '%$search%' OR

          PlantillaPersonnel.actual LIKE '%$search%' OR

          PlantillaPersonnel.step LIKE '%$search%'  OR

          PlantillaPersonnel.level LIKE '%$search%' OR

          PlantillaPersonnel.attribution LIKE '%$search%' OR

          PlantillaPersonnel.eligibility LIKE '%$search%'

        )
        
    ) as PlantillaPersonnel ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPlantillaPersonnel($extra['extra']['conditions']);
   
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPlantillaPersonnel($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}