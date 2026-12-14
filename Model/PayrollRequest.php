<?php
App::uses('AppModel', 'Model');

class PayrollRequest extends AppModel {

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

    'PurchaseOrder' => array(

      'foreignKey' => 'purchaseOrderId'

    ),

    'Project' => array(

      'foreignKey' => 'projectId'

    ),

    'PayrollRecord' 

  );

  public function get($code = null) {
    
    $id = null;
    
    $data = $this->find('first', array(
    
      'conditions' => array(
    
        'PaymentRequest.code LIKE' => $code
    
      )
    
    ));

    $id = !empty($data)? $data['PaymentRequest']['id'] : null;

    return $id;

  }

  public function getAllPayrollRequests($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $type = isset($conditions['type']) ? $conditions['type']:'' ;

    return "SELECT

        PayrollRequest.id,

        PayrollRequest.code,

        PayrollRequest.employee_name,

        PayrollRecord.pay_type,

        PayrollRecord.startDate,

        PayrollRecord.endDate,

        PayrollRecord.code as payroll_code,

        Employee.firstName,

        Employee.lastName,

        PayrollRequest.amount,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,

        PayrollRequest.date,

        PayrollRequest.approved_by_id,

        PayrollRequest.disapproved_by_id

      FROM

        payroll_requests as PayrollRequest LEFT JOIN 

        payroll_records as PayrollRecord ON PayrollRequest.payroll_record_id = PayrollRecord.id LEFT JOIN 

        employees as Employee ON Employee.id = PayrollRequest.employee_id

      WHERE

        PayrollRequest.visible = true AND

        PayrollRecord.visible = true AND

        Employee.visible = true $date $type AND

        (

          PayrollRecord.type LIKE          '%$search%' OR

          PayrollRecord.pay_type LIKE          '%$search%' OR

          PayrollRequest.code   LIKE          '%$search%' OR

          PayrollRecord.code   LIKE          '%$search%' OR

          CONCAT(PayrollRequest.code, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )

      ORDER BY 

        PayrollRequest.code DESC
        
    ";

  }

  public function countAllPayrollRequests($conditions = array()) {

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $type = isset($conditions['type']) ? $conditions['type']:'' ;

    return "SELECT

        count(*) as total

      FROM

        payroll_requests as PayrollRequest LEFT JOIN 

        payroll_records as PayrollRecord ON PayrollRequest.payroll_record_id = PayrollRecord.id LEFT JOIN 

        employees as Employee ON Employee.id = PayrollRequest.employee_id

      WHERE

        PayrollRequest.visible = true AND

        PayrollRecord.visible = true AND

        Employee.visible = true $date $type AND

        (

          PayrollRecord.type LIKE          '%$search%' OR

          PayrollRecord.pay_type LIKE          '%$search%' OR

          PayrollRequest.code   LIKE          '%$search%' OR

          PayrollRecord.code   LIKE          '%$search%' OR

          CONCAT(PayrollRequest.code, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPayrollRequests($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPayrollRequests($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }
  
}

?>