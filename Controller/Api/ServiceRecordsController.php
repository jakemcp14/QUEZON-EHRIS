<?php

App::uses('EmployeesController', 'Controller');

class ServiceRecordsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Employee',

    'Casual', 

    'PlantillaPersonnel',

    'JobOrder'

  );

  public function index(){

    $employeeId = $this->Session->read('Auth.User.employeeId');

    $employee = $this->Employee->find('first', array(

      'contain' => array(

        'PlantillaOffice' => array('name'),

        'PlantillaPosition' => array('name'),

        'EmployeeChildren' => array(

          'conditions' => array(

            'EmployeeChildren.visible' => true  

          )  

        ),

        'EmployeeService' => array(

          'conditions' => array(

            'EmployeeService.visible' => true  

          )  

        ),

        'EmployeeVoluntary' => array(

          'conditions' => array(

            'EmployeeVoluntary.visible' => true  

          )  

        ),

        'EmployeeLearning' => array(

          'conditions' => array(

            'EmployeeLearning.visible' => true  

          )  

        ),

        'EmployeeOther' => array(

          'conditions' => array(

            'EmployeeOther.visible' => true  

          )  

        ),

        'EmployeeReference' => array(

          'conditions' => array(

            'EmployeeReference.visible' => true  

          )  

        ),

        'EmployeePreviousEmployer' => array(

          'conditions' => array(

            'EmployeePreviousEmployer.visible' => true  

          )  

        ),

        'EmployeeSalary' => array(

          'conditions' => array(

            'EmployeeSalary.visible' => true  

          )  

        ),

        'EmployeeBonus' => array(

          'conditions' => array(

            'EmployeeBonus.visible' => true  

          )  

        ),

        'EmployeePds' => array (

          'conditions' => array(

            'EmployeePds.visible' => true  

          ) 

        ),

        'EmployeeFileAppointment' => array(

          'conditions' => array(

            'EmployeeFileAppointment.visible' => true

          ),

        ),

        'EmployeeFileAssumption' => array(

          'conditions' => array(

            'EmployeeFileAssumption.visible' => true

          ),

        ),

        'EmployeeFileEligibility' => array(

          'conditions' => array(

            'EmployeeFileEligibility.visible' => true

          ),

        ),

        'EmployeeFileDiploma' => array(

          'conditions' => array(

            'EmployeeFileDiploma.visible' => true

          ),

        ),

        'EmployeeFileDisciplinary' => array(

          'conditions' => array(

            'EmployeeFileDisciplinary.visible' => true

          ),

        ),

        'EmployeeFileMarriage' => array(

          'conditions' => array(

            'EmployeeFileMarriage.visible' => true

          ),

        ),

        'EmployeeFileDesignation' => array(

          'conditions' => array(

            'EmployeeFileDesignation.visible' => true

          ),

        ),

        'EmployeeFileMedical' => array(

          'conditions' => array(

            'EmployeeFileMedical.visible' => true

          ),

        ),

        'EmployeeFileNbi' => array(

          'conditions' => array(

            'EmployeeFileNbi.visible' => true

          ),

        ),

        'EmployeeFileAdjustment' => array(

          'conditions' => array(

            'EmployeeFileAdjustment.visible' => true

          ),

        ),

        'EmployeeFileIncrement' => array(

          'conditions' => array(

            'EmployeeFileIncrement.visible' => true

          ),

        ),

        'EmployeeFileOath' => array(

          'conditions' => array(

            'EmployeeFileOath.visible' => true

          ),

        ),

        'EmployeeFileDescription' => array(

          'conditions' => array(

            'EmployeeFileDescription.visible' => true

          ),

        ),

        'EmployeeFileOther' => array(

          'conditions' => array(

            'EmployeeFileOther.visible' => true

          ),

        ),

        'EmploymentStatus' => array('name'),

      ),

      'conditions' => array(

        'Employee.id' => $employeeId,

        'Employee.visible' => 1

      ),

       
    ));

    if(!empty($employee)){

      $employee['Employee']['date_of_birth'] = !empty($employee['Employee']['date_of_birth']) ? date('m/d/Y', strtotime($employee['Employee']['date_of_birth'])) : null;

    }

    $plantilla_pernsonnel = $this->Employee->query("

      SELECT 

        PlantillaPersonnel.*

      FROM 

        plantilla_personnels as PlantillaPersonnel

      WHERE 

        PlantillaPersonnel.employee_id = $employeeId AND

        PlantillaPersonnel.visible = true

    ");

    $datasPersonnel = array();

    $date_from = '';

    $date_to = '';

    $separation_date = 'N/A';

    $employee_status = '';

    $salary = '';

    if(!empty($plantilla_pernsonnel)){

      foreach ($plantilla_pernsonnel as $data){

        if($data['PlantillaPersonnel']['date_from'] != null || $data['PlantillaPersonnel']['date_from'] != ''){

          $date_from = $data['PlantillaPersonnel']['date_from'];

        }else{

          $date_from = $data['PlantillaPersonnel']['date_appointment'];

        }

        if($data['PlantillaPersonnel']['date_to'] != null || $data['PlantillaPersonnel']['date_to'] != ''){

          $date_to = date('m-d-y', strtotime($data['PlantillaPersonnel']['date_to']));

          $separation_date = date('m/d/Y', strtotime($data['PlantillaPersonnel']['date_to']));

        }else{

          $date_to = 'PRESENT';

        }

        if($data['PlantillaPersonnel']['appointment_status'] == 'REGULAR'){

          $employee_status = 'PERMANENT';

          $salary = $data['PlantillaPersonnel']['actual'] / 12;

        }else{

          $employee_status = $data['PlantillaPersonnel']['appointment_status'];

          $salary = $data['PlantillaPersonnel']['daily_wage'];

        }

        $datasPersonnel[] = array(

          'position'          =>  $data['PlantillaPersonnel']['position_name'],

          'employee_status'   =>  $employee_status,

          'office_name'       =>  $data['PlantillaPersonnel']['office_name'],

          'from'              =>  date('m-d-y', strtotime($date_from)),

          'to'                =>  $date_to,

          'separation_date'   =>  $separation_date,

          'salary'            =>  $salary,

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'datasPersonnel' => $datasPersonnel,

      'employee' => $employee

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

}


