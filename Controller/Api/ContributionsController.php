<?php 
class ContributionsController extends AppController {
	
  public $uses  = array(

    'Contribution',

    'Payable',

    'Employee',

    'SocialSecuritySystem'

  );

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }
  
  public function index($id = null) {
    
    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions
    
    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=".$search;

    }

    $monthFilter = date('Y-m'); 

    $month = date('F Y');

    $conditions['date'] = "AND PayrollRecord.month = '$monthFilter'";

    if (isset($this->request->query['startDate'])) {
 
      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $monthFilter = date('Y-m', strtotime($this->request->query['startDate'])); 

      $conditions['date'] = "AND PayrollRecord.month = '$monthFilter'";

      $month = date('F Y', strtotime($this->request->query['startDate'])); 

      $printCondition .= "&startDate=".$start;

    }

    $conditions['employeeStatus'] = '';

    if (isset($this->request->query['employeeStatus'])) {

      $employeeStatus = $this->request->query['employeeStatus'];
      
      if($employeeStatus == 5){

        $conditions['employeeStatus'] = "AND Employee.employmentStatusId = $employeeStatus";

      }elseif($employeeStatus == 6){

        $conditions['employeeStatus'] = "AND Employee.employmentStatusId = $employeeStatus";

      }

      $printCondition .= '&employeeStatus='.$employeeStatus;

    }

    $this->paginate = array('Contribution' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'pagibig'

      )

    ));

    $tmpData = $this->paginate('Contribution');

    $data = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $data[] = array(

          'id'       => $datas['Employee']['id'],

          'name'     => $datas[0]['full_name'],

          'ee'       => $datas['Contribution']['pag_ibig'],

          'er'       => 100,

          'total'    => $datas['Contribution']['pag_ibig'] + 100,

        );

      }

    }

    $total = array(

      'er' => Set::extract('0.0.amount',$this->Contribution->getTotalHdmfContribution($conditions)),

      'ee' => Set::extract('0.0.amount',$this->Contribution->getTotalHdmfContribution($conditions)),

      'grandTotal' => Set::extract('0.0.amount',$this->Contribution->getTotalHdmfContribution($conditions)) + Set::extract('0.0.amount',$this->Contribution->getTotalHdmfContribution($conditions)),

    );
    
    $response = array(

      'ok'        => true,  

      'data'      => $data,

      'total'     => $total,

      'month'     => $month,

      'printCondition' => $printCondition,

      'paginator' => $this->request->params['paging']['Contribution']

    );

    $this->set(array(

      'response' => $response,

      '_serialize'=>'response'

    ));

  }

  public function api_pagibig_payable($id = null) {
    
    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions
    
    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=".$search;

    }

    $monthFilter = date('Y-m'); 

    $month = date('F Y');

    $conditions['date'] = "AND PayrollRecord.month = '$monthFilter'";

    if (isset($this->request->query['startDate'])) {
 
      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $monthFilter = date('Y-m', strtotime($this->request->query['startDate'])); 

      $conditions['date'] = "AND PayrollRecord.month = '$monthFilter'";

      $month = date('F Y', strtotime($this->request->query['startDate'])); 

      $printCondition .= "&startDate=".$start;

    }

    $conditions['employeeStatus'] = '';

    if (isset($this->request->query['employeeStatus'])) {

      $employeeStatus = $this->request->query['employeeStatus'];
      
      if($employeeStatus == 5){

        $conditions['employeeStatus'] = "AND Employee.employmentStatusId = $employeeStatus";

      }elseif($employeeStatus == 6){

        $conditions['employeeStatus'] = "AND Employee.employmentStatusId = $employeeStatus";

      }

      $printCondition .= '&employeeStatus='.$employeeStatus;

    }

    $this->paginate = array('Payable' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'pagibig'

      )

    ));

    $tmpData = $this->paginate('Payable');

    $data = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        // var_dump($datas['Payable']['loanPayment']);

        $data[] = array(

          'id'       => $datas['Employee']['id'],

          'name'     => $datas[0]['full_name'],

          'amount'   => $datas['Payable']['loanPayment']

        );

      }

    }
    
    $response = array(

      'ok'        => true,  

      'data'      => $data,

      'total'     => Set::extract('0.0.amount',$this->Payable->getTotalHdmfPayable($conditions)),

      'month'     => $month,

      'printCondition' => $printCondition,

      'paginator' => $this->request->params['paging']['Payable']

    );

    $this->set(array(

      'response' => $response,

      '_serialize'=>'response'

    ));

  } 

  public function api_philhealth() {

    //with pagination

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=".$search;

    }

    $monthFilter = date('Y-m'); 

    $month = date('F Y');

    $conditions['date'] = "AND PayrollRecord.month = '$monthFilter'";

    if (isset($this->request->query['startDate'])) {
 
      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $monthFilter = date('Y-m', strtotime($this->request->query['startDate'])); 

      $conditions['date'] = "AND PayrollRecord.month = '$monthFilter'";

      $month = date('F Y', strtotime($this->request->query['startDate'])); 

      $printCondition .= "&startDate=".$start;

    }

    $conditions['employeeStatus'] = '';

    if (isset($this->request->query['employeeStatus'])) {

      $employeeStatus = $this->request->query['employeeStatus'];
      
      if($employeeStatus == 5){

        $conditions['employeeStatus'] = "AND Employee.employmentStatusId = $employeeStatus";

      }elseif($employeeStatus == 6){

        $conditions['employeeStatus'] = "AND Employee.employmentStatusId = $employeeStatus";

      }

      $printCondition .= '&employeeStatus='.$employeeStatus;

    }

    $this->paginate = array('Contribution' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'philhealth'

      )

    ));

    $tmpData = $this->paginate('Contribution');

    $data = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $data[] = array(

          'id'       => $datas['Employee']['id'],

          'philhealth_no' => $datas['EmployeePds']['philhealth_no'],

          'name'     => $datas[0]['full_name'],

          'gross'    => $datas['Contribution']['rate_per_month'],

          'ee'       => $datas['Contribution']['philhealth'],

          'er'       => $datas['Contribution']['philhealth'],

          'total'    => $datas['Contribution']['philhealth'] + $datas['Contribution']['philhealth'],

        );

      }

    }

    $total = array(

      'gross' => Set::extract('0.0.gross',$this->Contribution->getTotalPhilhealthContribution($conditions)),

      'er' => Set::extract('0.0.amount',$this->Contribution->getTotalPhilhealthContribution($conditions)),

      'ee' => Set::extract('0.0.amount',$this->Contribution->getTotalPhilhealthContribution($conditions)),

      'grandTotal' => Set::extract('0.0.amount',$this->Contribution->getTotalPhilhealthContribution($conditions)) + Set::extract('0.0.amount',$this->Contribution->getTotalPhilhealthContribution($conditions)),

    );
    
    $response = array(

      'ok'        => true,  

      'data'      => $data,

      'total'     => $total,

      'month'     => $month,

      'printCondition' => $printCondition,

      'paginator' => $this->request->params['paging']['Contribution']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function api_sss() {

    //with pagination

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=".$search;

    }

    $start = date('Y-m').'-01'; 

    $monthFilter = date('Y-m'); 

    $month = date('F Y');

    $conditions['date'] = "AND PayrollRecord.month = '$monthFilter'";

    $first_cutOff = date('m').'.15.'.date('Y');

    $second_cutOff = date('m.t.Y');

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $monthFilter = date('Y-m', strtotime($this->request->query['startDate'])); 

      $conditions['date'] = "AND PayrollRecord.month = '$monthFilter'";

      $month = date('F Y', strtotime($this->request->query['startDate'])); 

      $first_cutOff = date('m', strtotime($this->request->query['startDate'])).'.15.'.date('Y', strtotime($this->request->query['startDate']));

      $second_cutOff = date('m.t.Y', strtotime($this->request->query['endDate']));

      $printCondition .= "&startDate=".$start."&endDate=".$end;

    }

    $conditions['employeeStatus'] = '';

    if (isset($this->request->query['employeeStatus'])) {

      $employeeStatus = $this->request->query['employeeStatus'];
      
      if($employeeStatus == 5){

        $conditions['employeeStatus'] = "AND Employee.employmentStatusId = $employeeStatus";

      }elseif($employeeStatus == 6){

        $conditions['employeeStatus'] = "AND Employee.employmentStatusId = $employeeStatus";

      }

      $printCondition .= '&employeeStatus='.$employeeStatus;

    }

    $this->paginate = array('Contribution' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'sss'

      )

    ));

    $tmpData = $this->paginate('Contribution');

    $data = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $data[] = array(

          'id'       => $datas['Employee']['id'],

          'sss'      => $datas['EmployeePds']['sss'],

          'name'     => $datas[0]['full_name'],

          'first_cutOff'  => $datas[0]['first'],

          'second_cutOff' => $datas[0]['second'],

          'ee_regular' => $datas['Contribution']['ee_regular'],

          'ee_mandatory' => $datas['Contribution']['ee_mandatory'],

          'total_ee' => $datas['Contribution']['total_ee'],

          'er_regular' => $datas['Contribution']['er_regular'],

          'er_mandatory' => $datas['Contribution']['er_mandatory'],

          'total_er' => $datas[0]['total_er'],

          'er_employee' => $datas['Contribution']['er_employee'],

          'gross'    => $datas['Contribution']['rate_per_month'],

          'total'    => $datas[0]['totalContribution'],

        );

      }

    }

    $total = array(

      'first' => Set::extract('0.0.first',$this->Contribution->getTotalSssContribution($conditions)),

      'second' => Set::extract('0.0.second',$this->Contribution->getTotalSssContribution($conditions)),

      'gross' => Set::extract('0.0.gross',$this->Contribution->getTotalSssContribution($conditions)),

      'ee_regular' => Set::extract('0.0.ee_regular',$this->Contribution->getTotalSssContribution($conditions)),

      'ee_mandatory' => Set::extract('0.0.ee_mandatory',$this->Contribution->getTotalSssContribution($conditions)),

      'total_ee' => Set::extract('0.0.total_ee',$this->Contribution->getTotalSssContribution($conditions)),

      'er_regular' => Set::extract('0.0.er_regular',$this->Contribution->getTotalSssContribution($conditions)),

      'er_mandatory' => Set::extract('0.0.er_mandatory',$this->Contribution->getTotalSssContribution($conditions)),

      'total_er' => Set::extract('0.0.total_er',$this->Contribution->getTotalSssContribution($conditions)),

      'er_employee' => Set::extract('0.0.er_employee',$this->Contribution->getTotalSssContribution($conditions)),

      'totalContribution' => Set::extract('0.0.totalContribution',$this->Contribution->getTotalSssContribution($conditions)),

    );
    
    $response = array(

      'ok'        => true,  

      'data'      => $data,

      'total'     => $total,

      'month'     => $month,

      'first_cutOff'  => $first_cutOff,

      'second_cutOff' => $second_cutOff,

      'printCondition' => $printCondition,

      'paginator' => $this->request->params['paging']['Contribution']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function api_sss_payable($id = null) {
    
    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions
    
    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=".$search;

    }

    $month = date('F Y');

    $monthFilter = date('Y-m'); 

    $conditions['date'] = "AND PayrollRecord.month = '$monthFilter'";

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $monthFilter = date('Y-m', strtotime($this->request->query['startDate'])); 

      $conditions['date'] = "AND PayrollRecord.month = '$monthFilter'";

      $month = date('F Y', strtotime($this->request->query['startDate'])); 

      $printCondition .= "&startDate=".$start;

    }

    $conditions['employeeStatus'] = '';

    if (isset($this->request->query['employeeStatus'])) {

      $employeeStatus = $this->request->query['employeeStatus'];
      
      if($employeeStatus == 5){

        $conditions['employeeStatus'] = "AND Employee.employmentStatusId = $employeeStatus";

      }elseif($employeeStatus == 6){

        $conditions['employeeStatus'] = "AND Employee.employmentStatusId = $employeeStatus";

      }

      $printCondition .= '&employeeStatus='.$employeeStatus;

    }

    $this->paginate = array('Payable' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'sss'

      )

    ));

    $tmpData = $this->paginate('Payable');

    $data = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $data[] = array(

          'id'       => $datas['Employee']['id'],

          'name'     => $datas[0]['full_name'],

          'sss'      => $datas['EmployeePds']['sss'],

          'amount'   => $datas['Payable']['loanPayment']

        );

      }

    }
    
    $response = array(

      'ok'        => true,  

      'data'      => $data,

      'total'     => Set::extract('0.0.amount',$this->Payable->getTotalSssPayable($conditions)),

      'month'     => $month,

      'printCondition' => $printCondition,

      'paginator' => $this->request->params['paging']['Payable']

    );

    $this->set(array(

      'response' => $response,

      '_serialize'=>'response'

    ));

  } 

}