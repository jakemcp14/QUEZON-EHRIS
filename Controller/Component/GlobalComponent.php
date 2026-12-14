<?php

App::uses('CakeEmail', 'Network/Email');

App::uses('CakeSession', 'Model/Datasource');

class GlobalComponent extends Component {

  // public function GenerateLeave(){

  //   $this->LeaveCreditComputation = ClassRegistry::init('LeaveCreditComputation');

  //   $this->LeaveCredit = ClassRegistry::init('LeaveCredit');

  //   $leave = $this->LeaveCredit->find('all',array(

  //     'conditions' => array(

  //       'LeaveCredit.visible' => true

  //     ),

  //   ));

  //   $currentYear = date('Y');

  //   $c_start = date('Y-m', strtotime(date('Y-m-d'))).'-01';

  //   $month_end = date('Y-m-d',(strtotime('-1 day',strtotime ($c_start))));

  //   if(!empty($leave)){

  //     foreach ($leave as $key => $value) {

  //       $id = $value['LeaveCredit']['id'];

  //       $tmp = $this->LeaveCreditComputation->find('count', array(

  //         'conditions' => array(

  //           'LeaveCreditComputation.leave_credit_id' => $id,

  //           'LeaveCreditComputation.monthly_credit' => 1,

  //           'LeaveCreditComputation.visible' => true,

  //           'LeaveCreditComputation.period' => $month_end

  //         )

  //       ));
        
  //       //leave credits

  //       if($tmp == 0){

  //         $this->LeaveCreditComputation->create();

  //         $this->LeaveCreditComputation->save(array(

  //           'monthly_credit'  => 1,
            
  //           'leave_credit_id' => $id,

  //           'particulars'     => 'Month of '.date("F", strtotime($month_end)),

  //           'period'          => $month_end,

  //           'vl_earned'       => 1.25,

  //           'sl_earned'       => 1.25

  //         ));

  //       }

  //       // FOR ADDING OF SPL EVERY YEAR

  //       $tmp_spl = $this->LeaveCreditComputation->find('count', array(

  //         'conditions' => array(

  //           'LeaveCreditComputation.leave_credit_id' => $id,

  //           'LeaveCreditComputation.spl_wp >' => 0,

  //           'LeaveCreditComputation.spl_wp !=' => 'NULL',

  //           'LeaveCreditComputation.visible' => true,

  //           'YEAR(LeaveCreditComputation.period)' => $currentYear

  //         )

  //       ));
        
  //       //leave credits

  //       if($tmp_spl == 0){

  //         $this->LeaveCreditComputation->create();

  //         $this->LeaveCreditComputation->save(array(
            
  //           'leave_credit_id' => $id,

  //           'particulars'     => 'Month of January',

  //           'period'          => $currentYear.'-01-01',

  //           'spl_wp'          => 3,

  //         ));

  //       }

  //     }

  //   }

  // }

  public function GenerateLeave()
{
    $this->LeaveCreditComputation = ClassRegistry::init('LeaveCreditComputation');
    $this->LeaveCredit = ClassRegistry::init('LeaveCredit');

    $leave = $this->LeaveCredit->find('all', array(
        'conditions' => array(
            'LeaveCredit.visible' => true
        ),
    ));

    $currentYear = date('Y');
    $c_start = date('Y-m') . '-01'; // First day of the current month

    if (!empty($leave)) {
        foreach ($leave as $key => $value) {
            $id = $value['LeaveCredit']['id'];

            // Check if leave credit for this month already exists
            $tmp = $this->LeaveCreditComputation->find('count', array(
                'conditions' => array(
                    'LeaveCreditComputation.leave_credit_id' => $id,
                    'LeaveCreditComputation.monthly_credit' => 1,
                    'LeaveCreditComputation.visible' => true,
                    'LeaveCreditComputation.period' => $c_start // Start of the current month
                )
            ));

            // Grant monthly leave credits at the start of the month
            if ($tmp == 0) {
                $this->LeaveCreditComputation->create();
                $this->LeaveCreditComputation->save(array(
                    'monthly_credit'  => 1,
                    'leave_credit_id' => $id,
                    'particulars'     => 'Month of ' . date("F", strtotime($c_start)),
                    'period'          => $c_start, // First day of the current month
                    'vl_earned'       => 1.25,
                    'sl_earned'       => 1.25
                ));
            }

            // Check for SPL (Special Leave) yearly addition
            $tmp_spl = $this->LeaveCreditComputation->find('count', array(
                'conditions' => array(
                    'LeaveCreditComputation.leave_credit_id' => $id,
                    'LeaveCreditComputation.spl_wp >' => 0,
                    'LeaveCreditComputation.spl_wp NOT ' => null, 
                    'LeaveCreditComputation.visible' => true,
                    'LeaveCreditComputation.period LIKE' => "$currentYear%"
                )
            ));

            // Grant SPL at the start of the year
            if ($tmp_spl == 0) {
                $this->LeaveCreditComputation->create();
                $this->LeaveCreditComputation->save(array(
                    'leave_credit_id' => $id,
                    'particulars'     => 'Start of Year Leave Credit',
                    'period'          => $currentYear . '-01-01',
                    'spl_wp'          => 3,
                ));
            }
        }
    }
}


  public function UpadateSalaryGrade($type = null){

    $this->PlantillaPersonnel = ClassRegistry::init('PlantillaPersonnel');

    $this->PlantillaSalarySchedule = ClassRegistry::init('PlantillaSalarySchedule');

    $this->PlantillaPosition = ClassRegistry::init('PlantillaPosition');

    $currentYear = date('Y');

    $salary_grades = $this->PlantillaSalarySchedule->find('all', array(

      'conditions' => array(

        'PlantillaSalarySchedule.visible' => true,

        'YEAR(PlantillaSalarySchedule.schedule)' => $currentYear

      )

    ));

    if(!empty($salary_grades)){

      foreach ($salary_grades as $key => $value) {

        $grade_id = $value['PlantillaSalarySchedule']['id'];

        $grade = $value['PlantillaSalarySchedule']['step'];
        
        $employees = $this->PlantillaPersonnel->query("

          UPDATE 

            employees as Employee LEFT JOIN 

            plantilla_personnels as PlantillaPersonnel ON PlantillaPersonnel.employee_id = Employee.id

          SET 

            PlantillaPersonnel.salary_grade_id = $grade_id

          WHERE 

            Employee.visible = true AND 

            Employee.employmentStatusId = 5 AND 

            PlantillaPersonnel.salary_grade = '$grade'

        ");

        $positions = $this->PlantillaPosition->query("

          UPDATE 

            plantilla_positions as PlantillaPosition 

          SET 

            PlantillaPosition.salary_grade_id = $grade_id

          WHERE 

            PlantillaPosition.visible = true AND 

            PlantillaPosition.salary_grade = '$grade'

        ");

      }

    }

  }

  public function CheckSubjectForNosi($type = null){

    $this->PlantillaPersonnel = ClassRegistry::init('PlantillaPersonnel');

    $this->PlantillaOffice = ClassRegistry::init('PlantillaOffice');

    $this->Employee = ClassRegistry::init('Employee');

    $this->Settings = ClassRegistry::init('Settings');

    $currentDate = date('Y-m-d');

    $plantilla_personnels = $this->PlantillaPersonnel->query("

      SELECT 

        PlantillaPersonnel.*

      FROM 

        plantilla_personnels as PlantillaPersonnel

      WHERE 

        PlantillaPersonnel.visible = true AND PlantillaPersonnel.appointment_status = 'REGULAR' AND 

        ('$currentDate' >= DATE_ADD(

          CASE WHEN PlantillaPersonnel.emailed_date IS NOT NULL 
     
            THEN PlantillaPersonnel.emailed_date 
     
            ELSE PlantillaPersonnel.date_appointment 
       
          END, INTERVAL 3 YEAR
       
        ))

    ");

    if(!empty($plantilla_personnels)){

      foreach ($plantilla_personnels as $key => $value) {

        $office_approver = $this->PlantillaOffice->findById($value['PlantillaPersonnel']['office_id']);

        //EMAIL VERIFICATION

        if(!empty($office_approver)){

          $approver = $this->Employee->getEmployee($office_approver['PlantillaOffice']['approver_id']);

          if(!empty($approver)){

            $approver_name = strtoupper($approver['Employee']['firstName'].' '.$approver['Employee']['lastName']);

            $item_number = strtoupper($value['PlantillaPersonnel']['item_number']);

            $employee_name = strtoupper($value['PlantillaPersonnel']['employee_name']);

            $position = strtoupper($value['PlantillaPersonnel']['position_name']);

            $email = @$approver['Employee']['personal_email'];

            if(isset($email)){

              if($email != ''){

                $Email = new CakeEmail();

                $Email->emailFormat('html');

                $Email->template('subject-for-nosi', 'mytemplate');

                $_SESSION['name'] = $approver_name; 

                $_SESSION['item_number'] = $item_number; 

                $_SESSION['employee_name'] = $employee_name; 

                $_SESSION['position'] = $position; 

                $Email->to($email, $approver_name);

                $Email->subject('Notification of Employees Eligible for Step Increment');

                $Email->from(array($this->Settings('email') => 'EHRMIS'));

                $Email->send();



              }

            }

          }

        }

        //EMAIL VERIFICATION

        //UPDATE EMAILED DATE IN PLANTILLA PERSONNEL

          $this->PlantillaPersonnel->save(array(

            'id' => $value['PlantillaPersonnel']['id'],

            'emailed_date' => date('Y-m-d')

          ));

        //END 

      }

    }

  }
  
  public function Settings($setting){

    $this->Setting = ClassRegistry::init('Setting');

    $data = $this->Setting->find('first', array(

      'conditions'=>array(

        'Setting.code' => $setting

      )

    ));

    if(count($data) > 0) {

      return $data['Setting']['value'];

    }

    else { return null; }

  }

  public function Signatory($type = null){

    $this->Signatory = ClassRegistry::init('Signatory');

    $data = $this->Signatory->find('first',array(

      'contain' => array(

        'Employee' => array(

          'PlantillaPosition' => array(

            'conditions' => array(

              'PlantillaPosition.visible' => true

            ),

          ),

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

        'EmployeeCertify' => array(

          'PlantillaPosition' => array(

            'conditions' => array(

              'PlantillaPosition.visible' => true

            ),

          ),

          'conditions' => array(

            'EmployeeCertify.visible' => true
            
          ),

        ),

        'EmployeeGuarantee' => array(

          'PlantillaPosition' => array(

            'conditions' => array(

              'PlantillaPosition.visible' => true

            ),

          ),

          'conditions' => array(

            'EmployeeGuarantee.visible' => true
            
          ),

        ),

        'EmployeeConfirm' => array(

          'PlantillaPosition' => array(

            'conditions' => array(

              'PlantillaPosition.visible' => true

            ),

          ),

          'conditions' => array(

            'EmployeeConfirm.visible' => true
            
          ),

        ),

      ),

      'conditions' => array(

        'Signatory.module' => $type,

        'Signatory.visible' => true

      ),

    ));

    if(count($data) > 0) {

      return $data;

    }

    else { return null; }

  }
  

   public function BranchSettings($setting){

      $this->Branch = ClassRegistry::init('Branch'); 

      $this->Setting = ClassRegistry::init('Setting'); 

      $this->BranchSetting = ClassRegistry::init('BranchSetting'); 

      $id = $this->Setting->find('first',array('conditions'=>array('code'=>$setting)));

      $data = $this->BranchSetting->find('first',array(

        'conditions'=>array(

          'BranchSetting.branchId' => $this->Branch->checkBranch('id'),

          'BranchSetting.settingId' => $id['Setting']['id']          

        )));



      if(count($data) > 0) {

            return $data['BranchSetting']['value'];

        }

        else { return null; }

   } 



  public function paymentSchedule($data = array()){

    $result = array();

    

    $amount = isset($data['amount']) ? $data['amount'] : 0;

    $interestType = isset($data['interestType']) ? $data['interestType'] : 'annual';

    $interest = isset($data['interest']) ? $data['interest'] : 0;

    

    $paymentType = isset($data['paymentType']) ? $data['paymentType'] : 3;

    $months = isset($data['months']) ? $data['months'] : 0;

    $years = isset($data['years']) ? $data['years'] : 0;

    

    $type = isset($data['type']) ? $data['type'] : 1;

    $typeSub = isset($data['typeSub']) ? $data['typeSub'] : 1;

    

    

    $totalMonths = $months + ($years/12);

    $interestRate = $interestType == 'annual'? $interest : $interest*12;

    

    

    if($paymentType == 1){

      $paymentCount = $totalMonths * 4;

      $interestRate = ($interestRate/12)/4;

    }elseif($paymentType == 2){

      $paymentCount = $totalMonths * 2;

      $interestRate = ($interestRate/12)/2;

    }elseif($paymentType == 3){

      $paymentCount = $totalMonths * 1;

      $interestRate = ($interestRate/12);

    }elseif($paymentType == 4){

      $paymentCount = $totalMonths/4;

      $interestRate = ($interestRate/4);

    }elseif($paymentType == 5){

      $paymentCount = $totalMonths/6;

      $interestRate = ($interestRate/2);

    }elseif($paymentType == 6){

      $paymentCount = $totalMonths/12;

      $interestRate = $interestRate;

    }

    

    

    if($type == 1){

      

      $totalInterest = $amount * (($paymentCount*$interestRate)/100);

      $principal = $amount/$paymentCount;

      $interest = $totalInterest/$paymentCount;

      $installment = $principal + $interest;

      

      for($i=1; $i<=$paymentCount; $i++){

        $balance = $amount - ($principal * $i);

        $data = array(

          'balance'=>$balance,

          'principal'=>$principal,

          'interest'=>$interest,

          'penalty'=>0,

          'installment'=>$installment

        );

        $result[] = $data;

      }

      

    }elseif($type == 2){

      

      if($typeSub == 1){

        $amountPerPayment =  (($interestRate/100) * $amount * (pow(1 + ($interestRate/100), $paymentCount))) / ((pow(1 + ($interestRate/100), $paymentCount)) - 1);

        $totalBalance = $amount;

        for($i=1; $i<=$paymentCount; $i++){

          

          $interest =  $totalBalance * $interestRate/100;

          $principal = $amountPerPayment - $interest;

          $balance = $totalBalance - $principal;

          

          $data = array(

            'balance'=>$balance,

            'principal'=>$principal,

            'interest'=>$interest,

            'penalty'=>0,

            'installment'=>$amountPerPayment

          );

          $totalBalance -= $principal;

          

          $result[] = $data;

        }

      }elseif($typeSub == 2){

        $principal =  $amount/$paymentCount;

        $totalBalance = $amount;

        for($i=1; $i<=$paymentCount; $i++){

          

          $interest =  $totalBalance * $interestRate/100;

          $amountPerPayment = $principal + $interest;

          $balance = $totalBalance - $principal;

          

          $data = array(

            'balance'=>$balance,

            'principal'=>$principal,

            'interest'=>$interest,

            'penalty'=>0,

            'installment'=>$amountPerPayment

          );

          $totalBalance -= $principal;

          

          $result[] = $data;

        }

      }elseif($typeSub == 3){

        $totalInterest = $amount * (($paymentCount*$interestRate)/100);

        $principal = $amount/$paymentCount;

        $interest = $totalInterest/$paymentCount;

        $installment = $principal + $interest;

        

        for($i=1; $i<=$paymentCount; $i++){

          $balance = $amount - ($principal * $i);

          $data = array(

            'balance'=>$balance,

            'principal'=>$principal,

            'interest'=>$interest,

            'penalty'=>0,

            'installment'=>$installment

          );

          $result[] = $data;

        }

      }

    }

    

    return $result;

  }





  public function TotalArr($arrs = array(), $field){

    $total = 0;

    foreach($arrs as $arr){

      $total += $arr[$field];

    }

    return $total;

  }

}