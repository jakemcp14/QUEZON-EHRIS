<?php
class EmployeeProject extends AppModel {
  public $actsAs = array('Containable');
  public $recursive = -1;

  public $belongsTo = array(
    'Employee' => array(
      'foreignKey' => 'employeeId'
    ),
    'Seminar' => array(
      'foreignKey' => 'seminarId'
    ),
  );

  public function getExisting($seminarId = null){
    $data = $this->find('all', array(
      'contain' => array(
        'Employee' => array(
        'conditions' =>array(
          'Employee.visible'=>true
          )  
        ),
        'Seminar' => array(
          'conditions'=> array(
            'Seminar.visible'=>true
            )
          )
        ),
        'conditions' => array(
          'EmployeeSeminar.seminarId' => $seminarId,
          'EmployeeSeminar.visible' => true 
          )
      ));
    
    foreach ($data as $key){
      $datas[] = $key['Employee']['id'];
    }
    
    return @$datas;
  
  }
  
}
  