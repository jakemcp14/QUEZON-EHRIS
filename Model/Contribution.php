<?php
class Contribution extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $useTable = false;

  public function getTotalHdmfContribution($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $employeeStatus = @$conditions['employeeStatus'];

    $data = $this->query("SELECT

        IFNULL(SUM(Contribution.pag_ibig),0) as amount

      FROM

        employees as Employee LEFT JOIN 

        employment_statuses as EmploymentStatus ON EmploymentStatus.id = Employee.employmentStatusId LEFT JOIN

        (

          SELECT 

            PayrollRecord.date,

            PayrollRecordSub.pag_ibig,

            PayrollRecordSub.employee_id,

            AccountingEntry.code as dvNo,

            AccountingEntry.id,

            AccountingEntrySub.credit

          FROM  

            accounting_entries as AccountingEntry LEFT JOIN 

            payroll_records as PayrollRecord ON AccountingEntry.payroll_record_id = PayrollRecord.id LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id LEFT JOIN 

            (

              SELECT 

                AccountingEntrySub.*

              FROM

                accounting_entry_subs as AccountingEntrySub

              WHERE 

                AccountingEntrySub.visible = true AND 

                AccountingEntrySub.account_id = 113

            ) as AccountingEntrySub ON AccountingEntrySub.accounting_entry_id = AccountingEntry.id

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true AND 

            AccountingEntry.visible = true 

          GROUP BY 

            PayrollRecordSub.employee_id

        ) as Contribution ON Contribution.employee_id = Employee.id

      WHERE

        Employee.visible = true  $employeeStatus AND

        Contribution.pag_ibig > 0 AND 

        ( 

          CONCAT(Employee.lastName, ', ', Employee.firstName,' ', Employee.middleName) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%'

        )
        
    ");

    return $data;

  }

  public function getAllHdmfContributions($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $employeeStatus = @$conditions['employeeStatus'];

    return "SELECT

        Employee.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,

        Contribution.pag_ibig,

        EmploymentStatus.name,

        Contribution.credit,

        Contribution.dvNo

      FROM

        employees as Employee LEFT JOIN 

        employment_statuses as EmploymentStatus ON EmploymentStatus.id = Employee.employmentStatusId LEFT JOIN

        (

          SELECT 

            PayrollRecord.date,

            PayrollRecordSub.pag_ibig,

            PayrollRecordSub.employee_id,

            AccountingEntry.code as dvNo,

            AccountingEntry.id,

            AccountingEntrySub.credit

          FROM  

            accounting_entries as AccountingEntry LEFT JOIN 

            payroll_records as PayrollRecord ON AccountingEntry.payroll_record_id = PayrollRecord.id LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id LEFT JOIN 

            (

              SELECT 

                AccountingEntrySub.*

              FROM

                accounting_entry_subs as AccountingEntrySub

              WHERE 

                AccountingEntrySub.visible = true AND 

                AccountingEntrySub.account_id = 113

            ) as AccountingEntrySub ON AccountingEntrySub.accounting_entry_id = AccountingEntry.id

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true AND 

            AccountingEntry.visible = true 

          GROUP BY 

            PayrollRecordSub.employee_id

        ) as Contribution ON Contribution.employee_id = Employee.id

      WHERE

        Employee.visible = true  $employeeStatus AND

        Contribution.pag_ibig > 0 AND 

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

  public function countAllHdmfContributions($conditions = array()) {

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

            PayrollRecordSub.pag_ibig,

            PayrollRecordSub.employee_id,

            AccountingEntry.code as dvNo,

            AccountingEntry.id,

            AccountingEntrySub.credit

          FROM  

            accounting_entries as AccountingEntry LEFT JOIN 

            payroll_records as PayrollRecord ON AccountingEntry.payroll_record_id = PayrollRecord.id LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id LEFT JOIN 

            (

              SELECT 

                AccountingEntrySub.*

              FROM

                accounting_entry_subs as AccountingEntrySub

              WHERE 

                AccountingEntrySub.visible = true AND 

                AccountingEntrySub.account_id = 113

            ) as AccountingEntrySub ON AccountingEntrySub.accounting_entry_id = AccountingEntry.id

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true AND 

            AccountingEntry.visible = true 

          GROUP BY 

            PayrollRecordSub.employee_id

        ) as Contribution ON Contribution.employee_id = Employee.id

      WHERE

        Employee.visible = true  $employeeStatus AND

        Contribution.pag_ibig > 0 AND 

        ( 

          CONCAT(Employee.lastName, ', ', Employee.firstName,' ', Employee.middleName) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%'

        )

    ";

  }

  public function getTotalPhilhealthContribution($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $employeeStatus = @$conditions['employeeStatus'];

    $data = $this->query("SELECT

        IFNULL(SUM(Contribution.philhealth),0) as amount,

        IFNULL(SUM(Contribution.rate_per_month),0) as gross
 
      FROM

        employees as Employee LEFT JOIN 

        (

          SELECT 

            PayrollRecord.date,

            PayrollRecordSub.*

          FROM  

            payroll_records as PayrollRecord LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id 

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true  

        ) as Contribution ON Contribution.employee_id = Employee.id

      WHERE

        Employee.visible = true  $employeeStatus AND

        Contribution.philhealth > 0 AND 

        ( 

          CONCAT(Employee.lastName, ', ', Employee.firstName,' ', Employee.middleName) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%'

        )
        
    ");

    return $data;

  }

  public function getAllPhilhealthContributions($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $employeeStatus = @$conditions['employeeStatus'];

    return "SELECT

        Employee.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,

        Contribution.philhealth,

        Contribution.rate_per_month,

        EmployeePds.philhealth as philhealth_no,

        EmploymentStatus.name,

        Contribution.credit,

        Contribution.dvNo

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

            PayrollRecordSub.philhealth,

            PayrollRecordSub.rate_per_month,

            PayrollRecordSub.employee_id,

            AccountingEntry.code as dvNo,

            AccountingEntry.id,

            AccountingEntrySub.credit

          FROM  

            accounting_entries as AccountingEntry LEFT JOIN 

            payroll_records as PayrollRecord ON AccountingEntry.payroll_record_id = PayrollRecord.id LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id LEFT JOIN 

            (

              SELECT 

                AccountingEntrySub.*

              FROM

                accounting_entry_subs as AccountingEntrySub

              WHERE 

                AccountingEntrySub.visible = true AND 

                AccountingEntrySub.account_id = 113

            ) as AccountingEntrySub ON AccountingEntrySub.accounting_entry_id = AccountingEntry.id

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true AND 

            AccountingEntry.visible = true 

          GROUP BY 

            PayrollRecordSub.employee_id

        ) as Contribution ON Contribution.employee_id = Employee.id

      WHERE

        Employee.visible = true  $employeeStatus AND

        Contribution.philhealth > 0 AND 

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

  public function countAllPhilhealthContributions($conditions = array()) {

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $employeeStatus = @$conditions['employeeStatus'];

    return "SELECT

        count(*) as total

      FROM

        employees as Employee LEFT JOIN 

        (

          SELECT 

            PayrollRecord.date,

            PayrollRecordSub.*

          FROM  

            payroll_records as PayrollRecord LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id 

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true  

        ) as Contribution ON Contribution.employee_id = Employee.id

      WHERE

        Employee.visible = true  $employeeStatus AND

        Contribution.philhealth > 0 AND 

        ( 

          CONCAT(Employee.lastName, ', ', Employee.firstName,' ', Employee.middleName) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%'

        )

    ";

  }

  public function getTotalSssContribution($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $employeeStatus = @$conditions['employeeStatus'];

    $data = $this->query("SELECT

        IFNULL(SUM(Contribution.rate_per_month),0) as gross,

        IFNULL(SUM(FirstCutOff.gross),0) as first,

        IFNULL(SUM(SecondCutOff.gross),0) as second,

        IFNULL(SUM(Contribution.ee_regular),0) as ee_regular, 

        IFNULL(SUM(Contribution.ee_mandatory),0) as ee_mandatory, 

        IFNULL(SUM(Contribution.total_ee),0) as total_ee, 

        IFNULL(SUM(Contribution.er_regular),0) as er_regular, 

        IFNULL(SUM(Contribution.er_mandatory),0) as er_mandatory, 

        IFNULL(SUM(Contribution.total_er),0) + IFNULL(SUM(Contribution.er_employee),0) as total_er, 

        IFNULL(SUM(Contribution.er_employee),0) as er_employee,

        IFNULL(SUM(Contribution.total_ee),0) + IFNULL(SUM(Contribution.total_er),0) + IFNULL(SUM(Contribution.er_employee),0) as totalContribution
 
      FROM

        employees as Employee LEFT JOIN 

        (

          SELECT 

            PayrollRecord.date,

            PayrollRecordSub.*

          FROM  

            accounting_entries as AccountingEntry LEFT JOIN 

            payroll_records as PayrollRecord ON AccountingEntry.payroll_record_id = PayrollRecord.id LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id 

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true AND 

            AccountingEntry.visible = true 

        ) as Contribution ON Contribution.employee_id = Employee.id LEFT JOIN

        (

          SELECT 

            PayrollRecord.date,

            PayrollRecordSub.*

          FROM  

            payroll_records as PayrollRecord LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id 

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true AND 

            PayrollRecord.selectPeriod = 'first' 

        ) as FirstCutOff ON FirstCutOff.employee_id = Employee.id LEFT JOIN

        (

          SELECT 

            PayrollRecord.date,

            PayrollRecordSub.*

          FROM  

            payroll_records as PayrollRecord LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id 

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true AND 

            PayrollRecord.selectPeriod = 'second' 

        ) as SecondCutOff ON SecondCutOff.employee_id = Employee.id

      WHERE

        Employee.visible = true  $employeeStatus AND

        Contribution.sss > 0 AND 

        ( 

          CONCAT(Employee.lastName, ', ', Employee.firstName,' ', Employee.middleName) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%'

        )
        
    ");

    return $data;

  }

  public function getAllSssContributions($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $employeeStatus = @$conditions['employeeStatus'];

    return "SELECT

        Employee.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,

        Contribution.rate_per_month,

        IFNULL(FirstCutOff.gross,0) as first,

        IFNULL(SecondCutOff.gross,0) as second,

        Contribution.ee_regular,

        Contribution.ee_mandatory,

        Contribution.total_ee,

        Contribution.er_regular,

        Contribution.er_mandatory,

        IFNULL(Contribution.total_er + Contribution.er_employee,0) as total_er,

        Contribution.er_employee,



        IFNULL(Contribution.total_ee + Contribution.total_er + Contribution.er_employee,0) as totalContribution,

        EmployeePds.sss as sss,

        EmploymentStatus.name,

        Contribution.dvNo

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

            AccountingEntry.code as dvNo

          FROM  

            accounting_entries as AccountingEntry LEFT JOIN 

            payroll_records as PayrollRecord ON AccountingEntry.payroll_record_id = PayrollRecord.id LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id 

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true AND 

            AccountingEntry.visible = true 

        ) as Contribution ON Contribution.employee_id = Employee.id LEFT JOIN

        (

          SELECT 

            PayrollRecord.date,

            PayrollRecordSub.*

          FROM  

            payroll_records as PayrollRecord LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id 

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true AND 

            PayrollRecord.selectPeriod = 'first' 

        ) as FirstCutOff ON FirstCutOff.employee_id = Employee.id LEFT JOIN

        (

          SELECT 

            PayrollRecord.date,

            PayrollRecordSub.*

          FROM  

            payroll_records as PayrollRecord LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id 

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true AND 

            PayrollRecord.selectPeriod = 'second' 

        ) as SecondCutOff ON SecondCutOff.employee_id = Employee.id

      WHERE

        Employee.visible = true  $employeeStatus AND

        Contribution.sss > 0 AND 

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

  public function countAllSssContributions($conditions = array()) {

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $employeeStatus = @$conditions['employeeStatus'];

    return "SELECT

        count(*) as total

      FROM

        employees as Employee LEFT JOIN 

        (

          SELECT 

            PayrollRecord.date,

            PayrollRecordSub.*

          FROM  

            accounting_entries as AccountingEntry LEFT JOIN 

            payroll_records as PayrollRecord ON AccountingEntry.payroll_record_id = PayrollRecord.id LEFT JOIN

            payroll_record_subs as PayrollRecordSub ON PayrollRecord.id = PayrollRecordSub.payroll_record_id 

          WHERE 

            PayrollRecordSub.visible = true $date AND

            PayrollRecordSub.selected = true AND 

            PayrollRecord.visible = true AND 

            AccountingEntry.visible = true 

        ) as Contribution ON Contribution.employee_id = Employee.id

      WHERE

        Employee.visible = true  $employeeStatus AND

        Contribution.sss > 0 AND 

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

      $sql .= $this->getAllHdmfContributions($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'philhealth'){

      $sql .= $this->getAllPhilhealthContributions($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'sss'){

      $sql .= $this->getAllSssContributions($extra['extra']['conditions']);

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

      $sql .= $this->countAllHdmfContributions($extra['extra']['conditions']);
      
    }elseif(@$extra['extra']['type'] == 'philhealth'){

      $sql .= $this->countAllPhilhealthContributions($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'sss'){

      $sql .= $this->countAllSssContributions($extra['extra']['conditions']);

    }

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}