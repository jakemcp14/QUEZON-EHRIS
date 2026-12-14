<?php
class TmpEmployee extends AppModel {
  
  public $actsAs = array('Containable');
  
  public $belongsTo = array(

    'EmploymentStatus' => array(

      'foreignKey' => 'employmentStatusId'

    ),

  );
  
  public $virtualFields = array(

    'full_name' => 'CONCAT(TmpEmployee.lastName, " ", TmpEmployee.firstName,IFNULL(CONCAT(" ",TmpEmployee.middleName),""))',

    'proper_name' => 'CONCAT(TmpEmployee.firstName," ",IFNULL(CONCAT(" ",TmpEmployee.middleName,"."),"")," ",TmpEmployee.lastName)',

    'residential_address' => 'CONCAT(IFNULL(TmpEmployee.residential_house_no,"")," ",IFNULL(TmpEmployee.residential_street,"")," ",IFNULL(TmpEmployee.residential_subdivision,"")," ",IFNULL(TmpEmployee.residential_barangay,"")," ",IFNULL(TmpEmployee.residential_city,"")," ",IFNULL(TmpEmployee.residential_province,"")," ",IFNULL(TmpEmployee.residential_zip,""))',

    'permanent_address' => 'CONCAT(IFNULL(TmpEmployee.permanent_house_no,"")," ",IFNULL(TmpEmployee.permanent_street,"")," ",IFNULL(TmpEmployee.permanent_subdivision,"")," ",IFNULL(TmpEmployee.permanent_barangay,"")," ",IFNULL(TmpEmployee.permanent_city,"")," ",IFNULL(TmpEmployee.permanent_province,"")," ",IFNULL(TmpEmployee.permanent_zip,""))',

    // 'spouseName' => 'CONCAT(IFNULL(EmployeePds.spouselastName,""), " ", IFNULL(EmployeePds.spousefirstName,""),IFNULL(CONCAT(" ",EmployeePds.spousemiddleName),""))',

    // 'fatherName' => 'CONCAT(IFNULL(EmployeePds.fatherlastName,""), " ", IFNULL(EmployeePds.fatherfirstName,""),IFNULL(CONCAT(" ",EmployeePds.fathermiddleName),""))',

    // 'motherName' => 'CONCAT(IFNULL(EmployeePds.motherlastName,""), " ", IFNULL(EmployeePds.motherfirstName,""),IFNULL(CONCAT(" ",EmployeePds.mothermiddleName),""))',

  );  
  
  public function validSave($data) {

    $result = array();

    // validate username
    if (validate(@$data['lastName'])) {

      $result = array(

        'ok'  => false,

        'msg' => 'lastName is required.'

      );

    } else {

      $existingConditions = array();

      $existingConditions['lastName LIKE'] = $data['lastName'];

      $existingConditions['firstName LIKE'] = $data['firstName'];

      $existingConditions['visible'] = true;

      if (isset($data['id']))

        $existingConditions['id !='] = $data['id'];

      $existing = $this->existing($existingConditions);

      if ($existing) {

        $result = array(

          'ok'  => false,

          'msg' => 'Employee has already exists.'

        );

      } else {

        if ($this->save($data)) {

          $result = array(

            'ok'  => true,

            'msg' => 'Employee has been saved.'

          );

        }

      }

    }

    return $result;
    
  }

  public function getEmployee($id = null){

    $data = $this->Employee->find('first', array(

      'contain' => array(

        'PlantillaOffice' => array(

          'conditions' => array(

            'PlantillaOffice.visible' => true

          ),

        ),

        'PlantillaPosition' => array(

          'conditions' => array(

            'PlantillaPosition.visible' => true

          ),

        ),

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

        'EmploymentStatus' => array('name'),

      ),

      'conditions' => array(

        'Employee.id' => $id

      ),

       
    ));
    
    return $data;

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllEmployees($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllEmployees($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }
}
