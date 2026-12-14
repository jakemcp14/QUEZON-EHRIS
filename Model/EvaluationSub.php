<?php

class EvaluationSub extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'EvaluationSubBehaviour' => array(

      'foreignKey' => 'evaluation_sub_id'

    ),

  );

}