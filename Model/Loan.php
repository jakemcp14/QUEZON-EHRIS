<?php
class Loan extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee'  =>  array(

      'foreignKey' => 'employee_id'

    ), 

    'LoanType'  =>  array(

      'foreignKey' => 'loan_type_id'

    )

  );
   
  public $hasMany = array(

    'LoanPayment'  =>  array(

      'foreignKey' => 'loan_id'

    )

  );  

  public function getTotalLoans($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $loan_type_id = @$conditions['loan_type_id'];

    $employeeId = @$conditions['employeeId'];

    $main = @$conditions['main'];

    $data = $this->query("SELECT

        IFNULL(SUM(Loan.amount),0) as amount,

        IFNULL(SUM(IFNULL(Loan.amount,0) - IFNULL(LoanPayment.totalPaid,0)),0) as balance,

        IFNULL(SUM(IFNULL(Loan.deduct,0) + IFNULL(Loan.deduct_two,0)),0) as deduction

      FROM

        loans as Loan LEFT JOIN 

        loan_types as LoanType ON LoanType.id = Loan.loan_type_id LEFT JOIN

        employees as Employee ON Employee.id = Loan.employee_id LEFT JOIN

        (

          SELECT 

            LoanPayment.loan_id,

            IFNULL(SUM(LoanPayment.payAmount),0) as totalPaid

          FROM

            loan_payments as LoanPayment  

          WHERE

            LoanPayment.visible  = true 

          GROUP BY

            LoanPayment.loan_id

        )as LoanPayment ON LoanPayment.loan_id = Loan.id

      WHERE

        Employee.visible = true AND

        -- Employee.employmentStatusId IN (21, 17) AND

        LoanType.visible = true AND

        Loan.visible = true $date $loan_type_id $employeeId $main AND

        ( 

          Loan.code  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ', ', Employee.firstName,' ', Employee.middleName) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          Loan.type LIKE '%$search%' OR

          Loan.amount LIKE '%$search%' OR

          LoanType.name LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%'

        )
        
    ");

    return $data;

  }

  public function getAllLoans($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $loan_type_id = @$conditions['loan_type_id'];

    $employeeId = @$conditions['employeeId'];

    $main = @$conditions['main'];

    return "SELECT

        Loan.id,
    
        Loan.code,

        Loan.amount,

        LoanType.name,

        Employee.employeeNumber,

        Employee.firstName,

        Employee.lastName,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,

        Loan.type,

        Loan.date,

        IFNULL(Loan.amount,0) - IFNULL(LoanPayment.totalPaid,0) as balance,

        IFNULL(Loan.deduct,0) + IFNULL(Loan.deduct_two,0) as deduction

      FROM

        loans as Loan LEFT JOIN 

        loan_types as LoanType ON LoanType.id = Loan.loan_type_id LEFT JOIN

        employees as Employee ON Employee.id = Loan.employee_id LEFT JOIN

        (

          SELECT 

            LoanPayment.loan_id,

            IFNULL(SUM(LoanPayment.payAmount),0) as totalPaid

          FROM

            loan_payments as LoanPayment  

          WHERE

            LoanPayment.visible  = true 

          GROUP BY

            LoanPayment.loan_id

        )as LoanPayment ON LoanPayment.loan_id = Loan.id

      WHERE

        Employee.visible = true AND

        -- Employee.employmentStatusId IN (21, 17) AND

        LoanType.visible = true AND

        Loan.visible = true $date $loan_type_id $employeeId $main AND

        ( 

          Loan.code  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ', ', Employee.firstName,' ', Employee.middleName) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          Loan.type LIKE '%$search%' OR

          Loan.amount LIKE '%$search%' OR

          LoanType.name LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%'

        )

      ORDER BY 

        full_name ASC
        
    ";

  }

  public function countAllLoans($conditions = array()) {

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $loan_type_id = @$conditions['loan_type_id'];

    $employeeId = @$conditions['employeeId'];

    $main = @$conditions['main'];

    return "SELECT

        count(*) as total

       FROM

        loans as Loan LEFT JOIN 

        loan_types as LoanType ON LoanType.id = Loan.loan_type_id LEFT JOIN

        employees as Employee ON Employee.id = Loan.employee_id

      WHERE

        Employee.visible = true AND

        LoanType.visible = true AND

        Loan.visible = true $date $loan_type_id $employeeId $main AND

        ( 

          Loan.code  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ', ', Employee.firstName,' ', Employee.middleName) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

          Loan.type LIKE '%$search%' OR

          Loan.amount LIKE '%$search%' OR

          LoanType.name LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllLoans($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllLoans($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}