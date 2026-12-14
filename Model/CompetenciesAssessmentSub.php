<?php

class CompetenciesAssessmentSub extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'CompetenciesAssessmentAnswer' => array(

      'foreignKey' => 'sub_id'

    ),

  );

}