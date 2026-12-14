<?php

class TrainingEvaluation extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'TrainingRecomendation'  => array(

      'foreignKey'  => 'training_recommendation_id'

    ),

    'Employee'  => array(

      'foreignKey'  => 'employee_id'

    )

  );

  public $hasMany = array(

    'TrainingEvaluationSub'  => array(

      'foreignKey'  => 'te_id'

    )

  );

  public function getAllTraining($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        TrainingEvaluation.*,

        TrainingRecommendation.*,

        TrainingTitle.*,

        Resource.*,

        Employee.employeeNumber,

        CONCAT(Employee.lastName, ', ', IFNULL(Employee.firstName,''),'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

      FROM

        training_evaluations as TrainingEvaluation LEFT JOIN

        (

          SELECT

            Employee.*

          FROM
            
            employees as Employee

          WHERE

            Employee.visible

        )as Employee ON Employee.id = TrainingEvaluation.employee_id LEFT JOIN

        (

          SELECT

            TrainingRecommendation.*

          FROM
            
            training_recomendations as TrainingRecommendation

          WHERE

            TrainingRecommendation.visible

        )as TrainingRecommendation ON TrainingRecommendation.id = TrainingEvaluation.training_recommendation_id LEFT JOIN 

        (

          SELECT

            TrainingTitle.*

          FROM
            
            training_titles as TrainingTitle

          WHERE

            TrainingTitle.visible

        )as TrainingTitle ON TrainingTitle.id = TrainingRecommendation.TrainingTitleId LEFT JOIN  

        (

          SELECT

            Resource.*

          FROM
            
            resources as Resource

          WHERE

            Resource.visible

        )as Resource ON TrainingRecommendation.ResourceId = Resource.id

      WHERE

        TrainingEvaluation.visible = true $date AND

        (

          TrainingEvaluation.reference LIKE '%$search%' OR

          Employee.employeeNumber   LIKE          '%$search%' OR

          CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

         CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )

      GROUP BY

        TrainingEvaluation.id

      ORDER BY

        TrainingEvaluation.reference DESC

    ";

  }

  public function countAllTraining($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT count(*) as total FROM(

      SELECT

        TrainingEvaluation.id

      FROM

        training_evaluations as TrainingEvaluation LEFT JOIN

        (

          SELECT

            Employee.*

          FROM
            
            employees as Employee

          WHERE

            Employee.visible

        )as Employee ON Employee.id = TrainingEvaluation.employee_id LEFT JOIN

        (

          SELECT

            TrainingRecommendation.*

          FROM
            
            training_recomendations as TrainingRecommendation

          WHERE

            TrainingRecommendation.visible

        )as TrainingRecommendation ON TrainingRecommendation.id = TrainingEvaluation.training_recommendation_id LEFT JOIN 

        (

          SELECT

            TrainingTitle.*

          FROM
            
            training_titles as TrainingTitle

          WHERE

            TrainingTitle.visible

        )as TrainingTitle ON TrainingTitle.id = TrainingRecommendation.TrainingTitleId LEFT JOIN  

        (

          SELECT

            Resource.*

          FROM
            
            resources as Resource

          WHERE

            Resource.visible

        )as Resource ON TrainingRecommendation.ResourceId = Resource.id

      WHERE

        TrainingEvaluation.visible = true $date AND

        (

          TrainingEvaluation.reference LIKE '%$search%' OR

          Employee.employeeNumber   LIKE          '%$search%' OR

          CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

         CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )

      GROUP BY

        TrainingEvaluation.id

    ) as TrainingEvaluation ";

  }

    public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllTraining($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllTraining($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}