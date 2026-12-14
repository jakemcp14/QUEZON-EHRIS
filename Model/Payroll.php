<?php
class Payroll extends AppModel {
  public $useTable = false;
  public $actsAs = array('Containable');
  
    public $belongsTo = array(
    'Employee' => array(
      'foreignKey' => 'employeeId'
    )
  );
  
  public function generateCode() {

    $tmp  = $this->query("
       SELECT 
          MAX(CONVERT(SUBSTRING_INDEX(code,'-',-1),UNSIGNED INTEGER)) as code
        FROM
          payroll_records
        WHERE 
          visible = true
    ");

    return 'PAYROLL-' . str_pad($tmp[0][0]['code'] + 1, 7, "0", STR_PAD_LEFT);

  }

  public function get_workingDays($periodFrom=null,$periodTo=null) {
    $endDate = strtotime($periodTo);
    $startDate = strtotime($periodFrom);  

    $days = ($endDate - $startDate) / 86400 + 1;

    $no_full_weeks = floor($days / 7);
    $no_remaining_days = fmod($days, 7);

    $the_first_day_of_week = date("N", $startDate);
    $the_last_day_of_week = date("N", $endDate);

    if ($the_first_day_of_week <= $the_last_day_of_week) {
        if ($the_first_day_of_week <= 6 && 6 <= $the_last_day_of_week) $no_remaining_days--;
        if ($the_first_day_of_week <= 7 && 7 <= $the_last_day_of_week) $no_remaining_days--;
    }
    else {
        if ($the_first_day_of_week == 7) {
            $no_remaining_days--;
            if ($the_last_day_of_week == 6) {
                $no_remaining_days--;
            }
        }
        else {
            $no_remaining_days -= 2;
        }
    }

   $workingDays = $no_full_weeks * 5;
    if ($no_remaining_days > 0 ) { $workingDays += $no_remaining_days;}
    
    return $workingDays;
  }    
  
  public function get_taxes($status=null,$dependent=null,$taxableAmount=null) {
      $tax = 0; 
      $percent = 0;
      $fee = 0; 
      $sub = 0;
      
      if (($status== "single" && $dependent == 0) or ($status == "married" && $dependent == 0)) {

          if ($taxableAmount >= 50 && $taxableAmount < 4167)         {$percent = 0.0;  $fee =  0;      $sub = 0;}
          elseif ($taxableAmount >= 4167 && $taxableAmount < 5000)   {$percent = 0.05; $fee =  0;      $sub = 4167;}
          elseif ($taxableAmount >= 5000 && $taxableAmount < 6667)   {$percent = 0.10; $fee =  41.67;  $sub = 5000;}
          elseif ($taxableAmount >= 6667 && $taxableAmount < 10000)  {$percent = 0.15; $fee =  208.33; $sub = 6667;}
          elseif ($taxableAmount >= 10000 && $taxableAmount < 15833) {$percent = 0.20; $fee =  708.33; $sub = 10000;}
          elseif ($taxableAmount >= 15833 && $taxableAmount < 25000) {$percent = 0.25; $fee =  1875;   $sub = 15833;}
          elseif ($taxableAmount >= 25000 && $taxableAmount < 45833) {$percent = 0.30; $fee =  4166.67; $sub = 25000;}
          elseif ($taxableAmount > 45833)                            {$percent = 0.32; $fee =  10416.67; $sub = 45833;}
          
      }
      elseif (($status== "single" && $dependent == 1) or ($status == "married" && $dependent == 1)) {

          if ($taxableAmount >= 50 && $taxableAmount < 6250)         {$percent = 0.0;  $fee =  0;      $sub = 0;}
          elseif ($taxableAmount >= 6250 && $taxableAmount < 7083)   {$percent = 0.05; $fee =  0;      $sub = 6250;}
          elseif ($taxableAmount >= 7083 && $taxableAmount < 8750)   {$percent = 0.10; $fee =  41.67;  $sub = 7083;}
          elseif ($taxableAmount >= 8750 && $taxableAmount < 12083)  {$percent = 0.15; $fee =  208.33; $sub = 8750;}
          elseif ($taxableAmount >= 12083 && $taxableAmount < 17917) {$percent = 0.20; $fee =  708.33; $sub = 12083;}
          elseif ($taxableAmount >= 17917 && $taxableAmount < 27083) {$percent = 0.25; $fee =  1875;   $sub = 17917;}
          elseif ($taxableAmount >= 27083 && $taxableAmount < 47917) {$percent = 0.30; $fee =  4166.67; $sub = 27083;}
          elseif ($taxableAmount > 47917) {$percent = 0.32; $fee =  10416.67; $sub = 47917;}
          
      }       
      elseif (($status== "single" && $dependent == 2) or ($status == "married" && $dependent == 2)) {

          if ($taxableAmount >= 0 && $taxableAmount < 8333)         {$percent = 0.0;  $fee =  0;      $sub = 0;} 
          elseif ($taxableAmount >= 8333 && $taxableAmount < 9167)   {$percent = 0.05; $fee =  0;      $sub = 8333;}
          elseif ($taxableAmount >= 9167 && $taxableAmount < 10833)  {$percent = 0.10; $fee =  41.67;  $sub = 9167;}
          elseif ($taxableAmount >= 10833 && $taxableAmount < 14167) {$percent = 0.15; $fee =  208.33; $sub = 10833;}
          elseif ($taxableAmount >= 14167 && $taxableAmount < 20000) {$percent = 0.20; $fee =  708.33; $sub = 14167;}
          elseif ($taxableAmount >= 20000 && $taxableAmount < 29167) {$percent = 0.25; $fee =  1875;   $sub = 20000;}
          elseif ($taxableAmount >= 29167 && $taxableAmount < 50000) {$percent = 0.30; $fee =  4166.67; $sub = 29167;}
          elseif ($taxableAmount > 50000 ) {$percent = 0.32; $fee =  10416.67; $sub = 50000;}
          
      }
      elseif (($status== "single" && $dependent == 3) or ($status == "married" && $dependent == 3)) {

        if ($taxableAmount >= 0 && $taxableAmount < 10417)         {$percent = 0.0;  $fee =  0;      $sub = 0;}
        elseif ($taxableAmount >= 10417 && $taxableAmount < 11250) {$percent = 0.05; $fee =  0;      $sub = 10417;}
        elseif ($taxableAmount >= 11250 && $taxableAmount < 12917) {$percent = 0.10; $fee =  41.67;  $sub = 11250;}
        elseif ($taxableAmount >= 12917 && $taxableAmount < 16250) {$percent = 0.15; $fee =  208.33; $sub = 12917;}
        elseif ($taxableAmount >= 16250 && $taxableAmount < 22083) {$percent = 0.20; $fee =  708.33; $sub = 16250;}
        elseif ($taxableAmount >= 22083 && $taxableAmount < 31250) {$percent = 0.25; $fee =  1875;   $sub = 22083;}
        elseif ($taxableAmount >= 31250 && $taxableAmount < 52083) {$percent = 0.30; $fee =  4166.67; $sub = 31250;}
        elseif ($taxableAmount > 52083) {$percent = 0.32; $fee =  10416.67; $sub = 52083;}
        
      }
      elseif (($status== "single" && $dependent == 4) or ($status == "married" && $dependent == 4)) {

        if ($taxableAmount >= 0 && $taxableAmount < 12500)         {$percent = 0.0;  $fee =  0;      $sub = 0;}
        elseif ($taxableAmount >= 12500 && $taxableAmount < 13333) {$percent = 0.05; $fee =  0;      $sub = 12500;}
        elseif ($taxableAmount >= 13333 && $taxableAmount < 15000) {$percent = 0.10; $fee =  41.67;  $sub = 13333;}
        elseif ($taxableAmount >= 15000 && $taxableAmount < 18333) {$percent = 0.15; $fee =  208.33; $sub = 15000;}
        elseif ($taxableAmount >= 18333 && $taxableAmount < 24167) {$percent = 0.20; $fee =  708.33; $sub = 18333;}
        elseif ($taxableAmount >= 24167 && $taxableAmount < 33333) {$percent = 0.25; $fee =  1875;   $sub = 24167;}
        elseif ($taxableAmount >= 33333 && $taxableAmount < 54167) {$percent = 0.30; $fee =  4166.67; $sub = 33333;}
        elseif ($taxableAmount > 54167) {$percent = 0.32; $fee =  10416.67; $sub = 54167;}
        
      } 
      
      $tax = (($taxableAmount - $sub)*$percent) + $fee; 
      return $tax;
  }

  public function generate_payroll($conditions=array()) {

    $periodFrom = date('Y-m-01'); $periodTo = date('Y-m-15');
    $period  = null;
    $getMonth = null;
    $project_name = null;
    $type = null;
    $employees = array();
    
    if(isset($conditions['type'])) {
      $type=$conditions['type'];
      
      if ($conditions['type'] == 'staff') {
        if(isset($conditions['period'])){
          if ($conditions['period'] == 'first') {
            if(isset($conditions['month'])){
              $month = $conditions['month'];
              $getMonth = date('M',strtotime($month));
              $periodFrom = date('Y-'.$month.'-01'); $periodTo = date('Y-'.$month.'-15');  
              $period = 'first period';
            }
          } 
          else if ($conditions['period'] == 'second') {
            if(isset($conditions['month'])){
              $month = $conditions['month'];
              $getMonth = date('M',strtotime($month));
              $periodFrom = date('Y-'.$month.'-16'); 
              $last_day = date('t',strtotime($periodFrom));
              $periodTo = date('Y-'.$month.'-'.$last_day);
              $period = 'second period';  
            }
          }
        }

        $search = ''; 
        if (isset($conditions['search'])) {
          $search = $conditions['search'];
        }

        $employees = Set::extract('{n}.Employee',$this->query("SELECT * FROM( SELECT
            Employee.id,
            CONCAT(Employee.lastName, ' ', Employee.firstName,IFNULL(CONCAT(' ',Employee.middleName),'')) as full_name,
            Employee.rate,
            EmployeePds.civilStatus,
            EmployeePds.numberOfChildren,
            EmployeePosition.name as position,
            leaves.leave_types as leaves,
            IFNULL(OvertimeRequest.total_hours,0) as over_time,
            IFNULL(CashAdvancePayment.payAmount,0) as cashAdvance,
            IFNULL(ValePayment.payAmount,0) as vale,
            IFNULL(MealPayment.payAmount,0) as meal,
            IFNULL(LoanPayment.payAmount,0) as loan,
            IFNULL(PersonalPropertyEquipmentSub.amount,0) as total_ppe,
            IFNULL(CashAdvancePayment.payAmount,0) + IFNULL(ValePayment.payAmount,0) + IFNULL(MealPayment.payAmount,0) + IFNULL(LoanPayment.payAmount,0) + IFNULL(PersonalPropertyEquipmentSub.amount,0) as advances,
            IFNULL(DailyTimeRecordSub.hours_worked,0) as hours,
            IFNULL(DailyTimeRecordSub.days_of_work,0) as days_of_work,
            IFNULL(DailyTimeRecordSub.hours_worked,0) + IFNULL(OvertimeRequest.total_hours,0) as totalHours,
            Employee.rate * 26 as rate_per_month,
            Employee.rate / 8 as rate_per_hour,
            (IFNULL(DailyTimeRecordSub.hours_worked,0) + IFNULL(OvertimeRequest.total_hours,0)) * (Employee.rate / 8) as basic,
            ROUND(CASE '$period' WHEN 'second' THEN 5000*0.04 ELSE 0 END,2) as pag_ibig
          FROM
            employees as Employee LEFT JOIN
            (
              select GROUP_CONCAT(leaves.leave_type) as leave_types, employeeId from leaves where visible=true and id is not null and
              date >= '$periodFrom' AND endDate <= '$periodTo'
            ) as leaves ON Employee.id = leaves.employeeId LEFT JOIN
            (
              select * from employee_positions where visible = true
            ) as EmployeePosition on EmployeePosition.id = Employee.employeePositionId LEFT JOIN
            (
              SELECT * FROM employee_pds WHERE visible = true
            ) as EmployeePds on EmployeePds.employeeId = Employee.id LEFT JOIN
            (
              SELECT SUM(hours) as total_hours,employeeId FROM overtime_requests WHERE visible = true and status = true and
              date_request >= '$periodFrom' AND date_request <= '$periodTo' group by employeeId
            ) as OvertimeRequest on OvertimeRequest.employeeId = Employee.id LEFT JOIN
            (
              SELECT * FROM cash_advances WHERE visible = true and date <= '$periodTo'
            ) as CashAdvance on CashAdvance.employee_id = Employee.id LEFT JOIN
            (
              SELECT cash_advanceId,SUM(payAmount) as payAmount FROM cash_advance_payments WHERE visible = true group by cash_advanceId
            ) as CashAdvancePayment on CashAdvancePayment.cash_advanceId = CashAdvance.id LEFT JOIN
            (
              SELECT * FROM vales WHERE visible = true and date <= '$periodTo'
            ) as Vale on Vale.employee_id = Employee.id LEFT JOIN
            (
              SELECT vale_id,SUM(payAmount) as payAmount FROM vale_payments WHERE visible = true group by vale_id
            ) as ValePayment on ValePayment.vale_id = Vale.id LEFT JOIN
            (
              SELECT * FROM meals WHERE visible = true and date <= '$periodTo'
            ) as Meal on Meal.employee_id = Employee.id LEFT JOIN
            (
              SELECT meal_id,SUM(payAmount) as payAmount FROM meal_payments WHERE visible = true and 
              date_paid >= '$periodFrom' AND date_paid <= '$periodTo' group by meal_id
            ) as MealPayment on MealPayment.meal_id = Meal.id LEFT JOIN
            (
              SELECT * FROM loans WHERE visible = true and date <= '$periodTo'
            ) as Loan on Loan.employee_id = Employee.id LEFT JOIN
            (
              SELECT loan_id,SUM(payAmount) as payAmount FROM loan_payments WHERE visible = true and 
              date_paid >= '$periodFrom' AND date_paid <= '$periodTo' group by loan_id
            ) as LoanPayment on LoanPayment.loan_id = Loan.id LEFT JOIN
            (
              SELECT * FROM personal_property_equipments WHERE visible = true 
            ) as PersonalPropertyEquipment on PersonalPropertyEquipment.employee_id = Employee.id LEFT JOIN
            (
              SELECT personal_property_equipment_id,SUM(amount) as amount FROM personal_property_equipment_subs WHERE visible = true group by personal_property_equipment_id
            ) as PersonalPropertyEquipmentSub on PersonalPropertyEquipmentSub.personal_property_equipment_id = PersonalPropertyEquipment.id LEFT JOIN
            (
              SELECT * FROM daily_time_records WHERE visible = true and
              start_date >= '$periodFrom' AND end_date <= '$periodTo'
            ) as DailyTimeRecord on DailyTimeRecord.employeeId = Employee.id LEFT JOIN
            (
              SELECT daily_time_record_id,SUM(hours_worked) as hours_worked,count(*) as days_of_work FROM daily_time_record_subs WHERE visible = true group by daily_time_record_id
            ) as DailyTimeRecordSub on DailyTimeRecordSub.daily_time_record_id = DailyTimeRecord.id
          WHERE
            Employee.visible = true  AND    
            (
               Employee.employeeNumber LIKE           '%$search%' OR
               CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),''))  LIKE '%$search%' OR
               CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 
               CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR
               CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'
            )
          ORDER BY  
            full_name ASC
          ) as Employee  
        "));
      
           $totalDeduction = 0; $tax = 0;  $insurance = 0; $philhealth = 0; $socialSecuritySystem=0; $tax=0;
          if(isset($conditions['period'])){
            foreach ($employees as $key => $value) {
              if ($conditions['period'] == 'second') {
                $rate_per_month = $value['rate_per_month'];
                $philhealth = $this->Philhealth->get_range(floatval($rate_per_month));
                $pagIbig = number_format(5000*0.04,2);
                $socialSecuritySystem = $this->SocialSecuritySystem->get_sss_deduction(floatval($rate_per_month));
                $totalDeduction = $philhealth + $socialSecuritySystem + $pagIbig + floatval($value['advances']);

                $status = $value['civilStatus'];
                $dependent = $value['numberOfChildren']==''?0:$value['numberOfChildren'];
                $taxableAmount = $rate_per_month - $totalDeduction;  
                $tax = $this->Payroll->get_taxes($status,$dependent,$taxableAmount);
                $insurance = $philhealth + $socialSecuritySystem + $pagIbig + $tax;
              }

                $grandTotal = floatval($value['basic']) + $insurance;
                $netIncome  = $grandTotal - ($totalDeduction + $tax);

                $employees[$key]['philhealth'] = $philhealth;
                $employees[$key]['sss'] = $socialSecuritySystem;
                $employees[$key]['tax'] = $tax;
                $employees[$key]['net_income'] = $netIncome - floatval($value['advances']);
            }
          }

      } 

      else if($conditions['type'] == 'manpower'){

          // $this->loadModel('PersonnelRequest');

          $request_ids = '';
          if(isset($conditions['project_id'])) {
            $projId = $conditions['project_id'];
            
            $requestPersonnel = Set::extract('{n}.Labor',$this->query("
              SELECT * FROM (SELECT
                Labor.id,
                CONCAT(Labor.lastName, ' ', Labor.firstName,IFNULL(CONCAT(' ',Labor.middleName),'')) as value
              FROM
                personnel_requests as PersonnelRequest left join
                (
                  select
                    *
                  from   
                    project_personels
                  where
                    visible = true  
                ) as ProjectPersonel on  ProjectPersonel.personnelRequestId = PersonnelRequest.id left join
                (
                  select
                    *
                  from   
                    labors
                  where   
                    visible = true
                ) as Labor on Labor.id = ProjectPersonel.laborId
              where
                PersonnelRequest.visible = true and
                PersonnelRequest.approved = true and
                PersonnelRequest.projectId = $projId
              order by  
                PersonnelRequest.code DESC
              ) as Labor  
            "));


          // $this->loadModel('Project');
            // $project_name = '';
            $project_name = $this->query("SELECT * FROM projects as Project WHERE visible = true AND id = '$projId' ");
            $project_name = $project_name[0];
            //   'conditions' => array(
            //     'Project.visible' => true,
            //     'Project.id' => $projId,
            //   ),
            // ));

            $request = array();
            $personnel = array();

            if (count($requestPersonnel) > 0) {

              $request_ids = " AND Labor.id IN (" . implode(',',Set::extract('{n}.id',$requestPersonnel)) . ") ";
            }  
          } 
        
          if(isset($conditions['startDate'])){
            $periodFrom = $conditions['startDate']; 
          }

          if(isset($conditions['endDate'])){
            $periodTo = $conditions['endDate'];
          }

          $search = '';
          if (isset($conditions['search'])) {
              $search = $conditions['search'];
          }    

      $employees = Set::extract('{n}.Labor',$this->query("SELECT * FROM( SELECT
          Labor.id,
          CONCAT(Labor.lastName, ' ', Labor.firstName,IFNULL(CONCAT(' ',Labor.middleName),'')) as full_name,
          Labor.position,
          Labor.rate,
          IFNULL(OvertimeRequest.total_hours,0) as over_time,
          IFNULL(CashAdvancePayment.payAmount,0) as cashAdvance,
          IFNULL(ValePayment.payAmount,0) as vale,
          IFNULL(MealPayment.payAmount,0) as meal,
          IFNULL(PersonalPropertyEquipmentSub.amount,0) as total_ppe,
          IFNULL(CashAdvancePayment.payAmount,0) + IFNULL(ValePayment.payAmount,0) + IFNULL(MealPayment.payAmount,0) + IFNULL(PersonalPropertyEquipmentSub.amount,0) as advances,
          IFNULL(DailyTimeRecordSub.hours_worked,0) as hours,
          IFNULL(DailyTimeRecordSub.days_of_work,0) as days_of_work,
          IFNULL(DailyTimeRecordSub.hours_worked,0) + IFNULL(OvertimeRequest.total_hours,0) as totalHours,
          Labor.rate * 26 as rate_per_month,
          Labor.rate / 8 as rate_per_hour,
          (IFNULL(DailyTimeRecordSub.hours_worked,0) + IFNULL(OvertimeRequest.total_hours,0)) * (Labor.rate / 8) as basic,
          ((IFNULL(DailyTimeRecordSub.hours_worked,0) + IFNULL(OvertimeRequest.total_hours,0)) * (Labor.rate / 8)) - (IFNULL(CashAdvancePayment.payAmount,0) + IFNULL(ValePayment.payAmount,0) + IFNULL(MealPayment.payAmount,0) + IFNULL(PersonalPropertyEquipmentSub.amount,0)) as net_income
        FROM
          labors as Labor LEFT JOIN
          (
            SELECT SUM(hours) as total_hours,employeeId FROM overtime_requests WHERE visible = true and status = true and
            date_request >= '$periodFrom' AND date_request <= '$periodTo' group by employeeId
          ) as OvertimeRequest on OvertimeRequest.employeeId = Labor.id LEFT JOIN
          (
            SELECT * FROM cash_advances WHERE visible = true and date <= '$periodTo'
          ) as CashAdvance on CashAdvance.labor_id = Labor.id LEFT JOIN
          (
            SELECT cash_advanceId,SUM(payAmount) as payAmount FROM cash_advance_payments WHERE visible = true group by cash_advanceId
          ) as CashAdvancePayment on CashAdvancePayment.cash_advanceId = CashAdvance.id LEFT JOIN
          (
            SELECT * FROM vales WHERE visible = true and date <= '$periodTo'
          ) as Vale on Vale.labor_id = Labor.id LEFT JOIN
          (
            SELECT vale_id,SUM(payAmount) as payAmount FROM vale_payments WHERE visible = true group by vale_id
          ) as ValePayment on ValePayment.vale_id = Vale.id LEFT JOIN
          (
            SELECT * FROM meals WHERE visible = true and date <= '$periodTo'
          ) as Meal on Meal.labor_id = Labor.id LEFT JOIN
          (
            SELECT meal_id,SUM(payAmount) as payAmount FROM meal_payments WHERE visible = true and 
            date_paid >= '$periodFrom' AND date_paid <= '$periodTo' group by meal_id
          ) as MealPayment on MealPayment.meal_id = Meal.id LEFT JOIN
          (
            SELECT * FROM personal_property_equipments WHERE visible = true 
          ) as PersonalPropertyEquipment on PersonalPropertyEquipment.employee_id = Labor.id LEFT JOIN
          (
            SELECT personal_property_equipment_id,SUM(amount) as amount FROM personal_property_equipment_subs WHERE visible = true group by personal_property_equipment_id
          ) as PersonalPropertyEquipmentSub on PersonalPropertyEquipmentSub.personal_property_equipment_id = PersonalPropertyEquipment.id LEFT JOIN
          (
            SELECT * FROM project_personels WHERE visible = true 
          ) as ProjectPersonel on ProjectPersonel.employeeID = Labor.id LEFT JOIN
          (
            SELECT * FROM projects WHERE visible = true 
          ) as Project on Project.id = ProjectPersonel.projectId LEFT JOIN
          (
            SELECT * FROM daily_time_records WHERE visible = true and
            start_date >= '$periodFrom' AND end_date <= '$periodTo'
          ) as DailyTimeRecord on DailyTimeRecord.laborId = Labor.id LEFT JOIN
          (
            SELECT daily_time_record_id,SUM(hours_worked) as hours_worked,count(*) as days_of_work FROM daily_time_record_subs WHERE visible = true group by daily_time_record_id
          ) as DailyTimeRecordSub on DailyTimeRecordSub.daily_time_record_id = DailyTimeRecord.id
        WHERE
          Labor.visible = true 
          $request_ids AND 
          (
             CONCAT(Labor.lastName, ' ', Labor.firstName, '',IFNULL(CONCAT(', ',Labor.middleName),''))  LIKE '%$search%' OR
             CONCAT(Labor.lastName, ' ', Labor.firstName,'', IFNULL(CONCAT(', ',Labor.middleName), '')) LIKE '%$search%' OR 
             CONCAT(Labor.firstName, ' ', Labor.lastName)  LIKE '%$search%' OR
             CONCAT(Labor.lastName, ' ', Labor.firstName)  LIKE '%$search%'
          )
        GROUP BY
          Labor.id
        ORDER BY  
          full_name ASC
        ) as Labor  
      "));

      } 
    }  

    $totalBasic = 0;
    $totalCashAdvance = 0;
    $totalVale = 0;
    $totalMeal = 0;
    $totalPPE = 0;
    $totalAdvances = 0;
    $totalNetIncome = 0;
    foreach($employees as $employee){
      $totalBasic += $employee['basic'];
      $totalCashAdvance += $employee['cashAdvance'];
      $totalVale += $employee['vale'];
      $totalMeal += $employee['meal'];
      $totalPPE += $employee['total_ppe'];
      $totalAdvances += $employee['advances'];
      $totalNetIncome += $employee['net_income'];
    }    

    $result['employees'] = $employees;
    $result['type'] = $type;
    $result['totalBasic'] = $totalBasic;
    $result['totalCashAdvance'] = $totalCashAdvance;
    $result['totalVale'] = $totalVale;
    $result['totalMeal'] = $totalMeal;
    $result['totalPPE'] = $totalPPE;
    $result['totalAdvances'] = $totalAdvances;
    $result['totalNetIncome'] = $totalNetIncome;
    $result['project_name'] = $project_name;
    $result['periodFrom'] = $periodFrom;
    $result['periodTo'] = $periodTo;

    return $result;
  }
}


