<?php
class EmployeeTraining extends AppModel {
  public $actsAs = array('Containable');
  public $recursive = -1;

  public $belongsTo = array(
    'Employee' => array(
      'foreignKey' => 'employeeId'
    ),
    'Training' => array(
      'foreignKey' => 'trainingId'
    ),
  );

  public function getExisting($trainingId = null){
    $data = $this->find('all', array(
      'contain' => array(
        'Employee' => array(
        'conditions' =>array(
          'Employee.visible'=>true
          )  
        ),
        'Training' => array(
          'conditions'=> array(
            'Training.visible'=>true
            )
          )
        ),
        'conditions' => array(
          'EmployeeTraining.trainingId' => $trainingId,
          'EmployeeTraining.visible' => true 
          )
      ));
    
    foreach ($data as $key){
      $datas[] = $key['Employee']['id'];
    }
    
    return @$datas;
  
  }
  
}
  