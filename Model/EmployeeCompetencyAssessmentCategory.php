<?php

class EmployeeCompetencyAssessmentCategory extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'EmployeeCompetencyAssessmentDescription' => array(

      'foreignKey' => 'employee_competency_assessment_category_id'

    ),

  );

}