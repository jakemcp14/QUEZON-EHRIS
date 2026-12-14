<?php
class Payable extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $useTable = false;

  public function getTotalHdmfPayable($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $employeeStatus = @$conditions['employeeStatus'];

    $data = $this->query("SELECT

        IFNULL(SUM(Payable.loanPayment),0) as amount

      FROM

        employees as Employee LEFT JOIN 

        employment_statuses as EmploymentStatus ON EmploymentStatus.id = Employee.employmentStatusId LEFT JOIN

        (

          SELECT 

            PayrollRecord.date,

            PayrollRecordSub.*,

            IFNULL(Payment.payment,0) as loanPayment

          FROM  

            accounting_entries as AccountingEntry LEFT JOIN 

            payroll_records as PayrollRecord ON AccountingEntry.payroll_record_id = PayrollRecord.id LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id LEFT JOIN 

            (

              SELECT 

                PayrollRecrodDeduction.payroll_record_sub_id,

                IFNULL(SUM(PayrollRecrodDeduction.amount),0) as payment

              FROM  

                payroll_record_deductions as PayrollRecrodDeduction LEFT JOIN 

                loans as Loan ON Loan.id = PayrollRecrodDeduction.loan_id 

              WHERE 

                PayrollRecrodDeduction.visible = true AND 

                Loan.visible = true AND 

                Loan.loan_type_id IN (69,78,79)

              GROUP BY

                PayrollRecrodDeduction.payroll_record_sub_id

            ) as Payment ON Payment.payroll_record_sub_id = PayrollRecordSub.id

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true AND 

            AccountingEntry.visible = true 

          GROUP BY 

            PayrollRecordSub.employee_id

        ) as Payable ON Payable.employee_id = Employee.id

      WHERE

        Employee.visible = true  $employeeStatus AND

        Payable.loanPayment > 0 AND 

        ( 

          CONCAT(Employee.lastName, ', ', Employee.firstName,' ', Employee.middleName) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%'

        )
        
    ");

    return $data;

  }

  public function getAllHdmfPayable($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $employeeStatus = @$conditions['employeeStatus'];

    return "SELECT

        Employee.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,

        Payable.loanPayment,

        Payable.dvNo,

        EmploymentStatus.name

      FROM

        employees as Employee LEFT JOIN 

        employment_statuses as EmploymentStatus ON EmploymentStatus.id = Employee.employmentStatusId LEFT JOIN

        (

          SELECT 

            PayrollRecord.date,

            PayrollRecordSub.*,

            IFNULL(Payment.payment,0) as loanPayment,

            AccountingEntry.code as dvNo

          FROM  

            accounting_entries as AccountingEntry LEFT JOIN 

            payroll_records as PayrollRecord ON AccountingEntry.payroll_record_id = PayrollRecord.id LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id LEFT JOIN 

            (

              SELECT 

                PayrollRecrodDeduction.payroll_record_sub_id,

                IFNULL(SUM(PayrollRecrodDeduction.amount),0) as payment

              FROM  

                payroll_record_deductions as PayrollRecrodDeduction LEFT JOIN 

                loans as Loan ON Loan.id = PayrollRecrodDeduction.loan_id 

              WHERE 

                PayrollRecrodDeduction.visible = true AND 

                Loan.visible = true AND 

                Loan.loan_type_id IN (69,78,79)

              GROUP BY

                PayrollRecrodDeduction.payroll_record_sub_id

            ) as Payment ON Payment.payroll_record_sub_id = PayrollRecordSub.id

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true AND 

            AccountingEntry.visible = true 

          GROUP BY 

            PayrollRecordSub.employee_id

        ) as Payable ON Payable.employee_id = Employee.id

      WHERE

        Employee.visible = true  $employeeStatus AND

        Payable.loanPayment > 0 AND 

        ( 

          CONCAT(Employee.lastName, ', ', Employee.firstName,' ', Employee.middleName) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%'

        )

      ORDER BY 

        Employee.employmentStatusId ASC, full_name ASC
        
    ";

  }

  public function countAllHdmfPayable($conditions = array()) {

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $employeeStatus = @$conditions['employeeStatus'];

    return "SELECT

        count(*) as total

      FROM

        employees as Employee LEFT JOIN 

        employment_statuses as EmploymentStatus ON EmploymentStatus.id = Employee.employmentStatusId LEFT JOIN

        (

          SELECT 

            PayrollRecord.date,

            PayrollRecordSub.*,

            IFNULL(Payment.payment,0) as loanPayment

          FROM  

            accounting_entries as AccountingEntry LEFT JOIN 

            payroll_records as PayrollRecord ON AccountingEntry.payroll_record_id = PayrollRecord.id LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id LEFT JOIN 

            (

              SELECT 

                PayrollRecrodDeduction.payroll_record_sub_id,

                IFNULL(SUM(PayrollRecrodDeduction.amount),0) as payment

              FROM  

                payroll_record_deductions as PayrollRecrodDeduction LEFT JOIN 

                loans as Loan ON Loan.id = PayrollRecrodDeduction.loan_id 

              WHERE 

                PayrollRecrodDeduction.visible = true AND 

                Loan.visible = true AND 

                Loan.loan_type_id IN (69,78,79)

              GROUP BY

                PayrollRecrodDeduction.payroll_record_sub_id

            ) as Payment ON Payment.payroll_record_sub_id = PayrollRecordSub.id

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true AND 

            AccountingEntry.visible = true 

          GROUP BY 

            PayrollRecordSub.employee_id

        ) as Payable ON Payable.employee_id = Employee.id

      WHERE

        Employee.visible = true  $employeeStatus AND

        Payable.loanPayment > 0 AND 

        ( 

          CONCAT(Employee.lastName, ', ', Employee.firstName,' ', Employee.middleName) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%'

        )

    ";

  }

  public function getTotalSssPayable($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $employeeStatus = @$conditions['employeeStatus'];

    $data = $this->query("SELECT

        IFNULL(SUM(Payable.loanPayment),0) as amount

      FROM

        employees as Employee LEFT JOIN 

        employment_statuses as EmploymentStatus ON EmploymentStatus.id = Employee.employmentStatusId LEFT JOIN

        (

          SELECT 

            PayrollRecord.date,

            PayrollRecordSub.*,

            IFNULL(Payment.payment,0) as loanPayment

          FROM  

            accounting_entries as AccountingEntry LEFT JOIN 

            payroll_records as PayrollRecord ON AccountingEntry.payroll_record_id = PayrollRecord.id LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id LEFT JOIN 

            (

              SELECT 

                PayrollRecrodDeduction.payroll_record_sub_id,

                IFNULL(SUM(PayrollRecrodDeduction.amount),0) as payment

              FROM  

                payroll_record_deductions as PayrollRecrodDeduction LEFT JOIN 

                loans as Loan ON Loan.id = PayrollRecrodDeduction.loan_id 

              WHERE 

                PayrollRecrodDeduction.visible = true AND 

                Loan.visible = true AND 

                Loan.loan_type_id IN (81)

              GROUP BY

                PayrollRecrodDeduction.payroll_record_sub_id

            ) as Payment ON Payment.payroll_record_sub_id = PayrollRecordSub.id

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true AND

            AccountingEntry.visible = true AND 

            Payment.payment > 0

          GROUP BY 

            PayrollRecordSub.employee_id

        ) as Payable ON Payable.employee_id = Employee.id

      WHERE

        Employee.visible = true  $employeeStatus AND

        Payable.loanPayment > 0 AND 

        ( 

          CONCAT(Employee.lastName, ', ', Employee.firstName,' ', Employee.middleName) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%'

        )
        
    ");

    return $data;

  }

  public function getAllSssPayable($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $employeeStatus = @$conditions['employeeStatus'];

    return "SELECT

        Employee.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,

        Payable.loanPayment,

        EmploymentStatus.name,

        EmployeePds.sss,

        Payable.dvNo

      FROM

        employees as Employee LEFT JOIN 

        employment_statuses as EmploymentStatus ON EmploymentStatus.id = Employee.employmentStatusId LEFT JOIN

        (

          SELECT 

            EmployeePds.*

          FROM 

            employee_pds as EmployeePds 

          WHERE 

            EmployeePds.visible = true

        ) as EmployeePds ON EmployeePds.employeeId = Employee.id LEFT JOIN

        (

          SELECT 

            PayrollRecord.date,

            PayrollRecordSub.*,

            IFNULL(Payment.payment,0) as loanPayment,

            AccountingEntry.code as dvNo

          FROM  

            accounting_entries as AccountingEntry LEFT JOIN 

            payroll_records as PayrollRecord ON AccountingEntry.payroll_record_id = PayrollRecord.id LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id LEFT JOIN 

            (

              SELECT 

                PayrollRecrodDeduction.payroll_record_sub_id,

                IFNULL(SUM(PayrollRecrodDeduction.amount),0) as payment

              FROM  

                payroll_record_deductions as PayrollRecrodDeduction LEFT JOIN 

                loans as Loan ON Loan.id = PayrollRecrodDeduction.loan_id 

              WHERE 

                PayrollRecrodDeduction.visible = true AND 

                Loan.visible = true AND 

                Loan.loan_type_id = 81 

              GROUP BY

                PayrollRecrodDeduction.payroll_record_sub_id

            ) as Payment ON Payment.payroll_record_sub_id = PayrollRecordSub.id

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true AND 

            AccountingEntry.visible = true AND 

            Payment.payment > 0

          GROUP BY 

            PayrollRecordSub.employee_id

        ) as Payable ON Payable.employee_id = Employee.id

      WHERE

        Employee.visible = true  $employeeStatus AND

        Payable.loanPayment > 0 AND 

        ( 

          CONCAT(Employee.lastName, ', ', Employee.firstName,' ', Employee.middleName) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%'

        )

      ORDER BY 

        Employee.employmentStatusId ASC, full_name ASC
        
    ";

  }

  public function countAllSssPayable($conditions = array()) {

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $employeeStatus = @$conditions['employeeStatus'];

    return "SELECT

        count(*) as total

      FROM

        employees as Employee LEFT JOIN 

        employment_statuses as EmploymentStatus ON EmploymentStatus.id = Employee.employmentStatusId LEFT JOIN

        (

          SELECT 

            PayrollRecord.date,

            PayrollRecordSub.*,

            IFNULL(Payment.payment,0) as loanPayment

          FROM  

            accounting_entries as AccountingEntry LEFT JOIN 

            payroll_records as PayrollRecord ON AccountingEntry.payroll_record_id = PayrollRecord.id LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id LEFT JOIN 

            (

              SELECT 

                PayrollRecrodDeduction.payroll_record_sub_id,

                IFNULL(SUM(PayrollRecrodDeduction.amount),0) as payment

              FROM  

                payroll_record_deductions as PayrollRecrodDeduction LEFT JOIN 

                loans as Loan ON Loan.id = PayrollRecrodDeduction.loan_id 

              WHERE 

                PayrollRecrodDeduction.visible = true AND 

                Loan.visible = true AND 

                Loan.loan_type_id IN (81)

              GROUP BY

                PayrollRecrodDeduction.payroll_record_sub_id

            ) as Payment ON Payment.payroll_record_sub_id = PayrollRecordSub.id

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true AND 

            AccountingEntry.visible = true AND 

            Payment.payment > 0

          GROUP BY 

            PayrollRecordSub.employee_id

        ) as Payable ON Payable.employee_id = Employee.id

      WHERE

        Employee.visible = true  $employeeStatus AND

        Payable.loanPayment > 0 AND 

        ( 

          CONCAT(Employee.lastName, ', ', Employee.firstName,' ', Employee.middleName) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%'

        )

    ";

  } 

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    if(@$extra['extra']['type'] == 'pagibig'){

      $sql .= $this->getAllHdmfPayable($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'sss'){

      $sql .= $this->getAllSssPayable($extra['extra']['conditions']);

    }

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    if(@$extra['extra']['type'] == 'pagibig'){

      $sql .= $this->countAllHdmfPayable($extra['extra']['conditions']);
      
    }elseif(@$extra['extra']['type'] == 'sss'){

      $sql .= $this->countAllSssPayable($extra['extra']['conditions']);

    }

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}