<?php 
class PayrollRecordSub extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $hasMany = array(

    'PayrollRecordAllowance'  =>  array(

      'foreignKey' => 'payroll_record_sub_id'

    ), 

    'PayrollRecordDeduction'  =>  array(

      'foreignKey' => 'payroll_record_sub_id'

    ), 

  );

  public $belongsTo = array(

    'PayrollRecord' => array(

      'foreignKey' => 'payroll_record_id'

    ),   

    'EmploymentStatus' => array(

      'foreignKey' => 'employmentStatusId'

    ),   

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),   

  );

  public function get_sub($id = null,$subId = null){

    $data = $this->PayrollRecord->find('first',array(

      'contain' => array(

        'PlantillaOffice',

        'EmploymentStatus',

        'PayrollRecordSub' => array(

          'PayrollRecordAllowance' => array(

            'conditions' => array(

              'PayrollRecordAllowance.visible' => true

            ),

          ),

          'PayrollRecordDeduction' => array(

            'conditions' => array(

              'PayrollRecordDeduction.visible' => true

            ),

          ),

          'conditions' => array(

            'PayrollRecordSub.visible' => true,

            'PayrollRecordSub.selected' => 1

          ),

          'order' => array(

            'PayrollRecordSub.full_name' => 'ASC'

          ),

        ),

      ),

      'conditions' => array(

        'PayrollRecord.id' => $id

      )

    ));

    if (!empty($data)) {

      $con_id = "";

      if (!is_null($subId)) {
       
        $con_id = " AND PayrollRecordSub.id = '$subId' ";
       
      }

      if(!empty($data['PayrollRecordSub'])){

        foreach ($data['PayrollRecordSub'] as $key => $value) {

          $data['PayrollRecordSub'][$key]['date_appointment'] = !is_null($value['date_appointment'])? date('m/d/Y', strtotime($value['date_appointment'])):null;

        }

      }

      $data['PayrollRecord']['startDate'] = isset($data['PayrollRecord']['startDate']) ? fdate($data['PayrollRecord']['startDate'],'m/d/Y') : null;

      $data['PayrollRecord']['endDate'] = isset($data['PayrollRecord']['endDate']) ? fdate($data['PayrollRecord']['endDate'],'m/d/Y') : null;

      $data['PayrollRecord']['date'] = isset($data['PayrollRecord']['date']) ? fdate($data['PayrollRecord']['date'],'m/d/Y') : null;

      $data['PayrollRecord']['daily_time_record_id_old'] = isset($data['PayrollRecord']['daily_time_record_id']) ? $data['PayrollRecord']['daily_time_record_id'] : null;

    }  
    
    return $data;

  }

}
