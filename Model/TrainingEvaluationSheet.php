<?php

class TrainingEvaluationSheet extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'PlantillaOffice' => array(

      'foreignKey' => 'officeId'

    ),

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

  );

  public $hasMany = array(

    'TrainingEvaluationSheetSub'  => array(

      'foreignKey'  => 'ltes_id'

    ),

  );

  public function getAllData($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $type = @$conditions['type'];

    return "SELECT

        TrainingEvaluationSheet.*,

        PlantillaOffice.name,

        CONCAT(Employee.lastName, ', ', IFNULL(Employee.firstName,''),'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

      FROM

        training_evaluation_sheets as TrainingEvaluationSheet LEFT JOIN

        plantilla_offices as PlantillaOffice ON TrainingEvaluationSheet.officeId = PlantillaOffice.id LEFT JOIN

        employees as Employee ON Employee.id = TrainingEvaluationSheet.employee_id

      WHERE

        Employee.visible = true AND

        TrainingEvaluationSheet.visible = true AND

        PlantillaOffice.visible = true $condition $type AND

        (

          TrainingEvaluationSheet.reference LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' OR

          Employee.employeeNumber   LIKE          '%$search%' OR

           CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

           CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

           CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

           CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        ) 

      GROUP BY

        TrainingEvaluationSheet.id

      ORDER BY

        TrainingEvaluationSheet.reference DESC

    ";

  }

  public function countAllData($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $type = @$conditions['type'];

    return "SELECT count(*) as total FROM(

      SELECT

        TrainingEvaluationSheet.id

      FROM

        training_evaluation_sheets as TrainingEvaluationSheet LEFT JOIN

        plantilla_offices as PlantillaOffice ON TrainingEvaluationSheet.officeId = PlantillaOffice.id LEFT JOIN

        employees as Employee ON Employee.id = TrainingEvaluationSheet.employee_id

      WHERE

        Employee.visible = true AND

        TrainingEvaluationSheet.visible = true AND

        PlantillaOffice.visible = true $condition $type AND

        (

          TrainingEvaluationSheet.reference LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' OR

          Employee.employeeNumber   LIKE          '%$search%' OR

           CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

           CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

           CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

           CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        ) 

      GROUP BY

        TrainingEvaluationSheet.id

    ) as TrainingEvaluationSheet ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllData($extra['extra']['conditions']);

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