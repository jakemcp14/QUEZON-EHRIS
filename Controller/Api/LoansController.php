<?php 
class LoansController extends AppController {
	
  public $uses  = array(

    'Loan',

    'LoanPayment', 

    'Employee'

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

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND Loan.date = '$date'"; 

      $printCondition .= "&date=".$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND Loan.date >= '$start' AND Loan.date <= '$end'";

      $printCondition .= "&startDate=".$start."&endDate=".$end;

    }

    $conditions['loan_type_id'] = '';

    if (isset($this->request->query['loan_type_id'])) {

      $loan_type_id = $this->request->query['loan_type_id'];

      $conditions['loan_type_id'] = "AND Loan.loan_type_id = $loan_type_id";

      $printCondition .= '&loan_type_id='.$loan_type_id;

    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];
      
      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND Loan.employee_id = $employee_id";

      $printCondition .= '&per_employee='.$per_employee;

    }

    $conditions['main'] = '';

    // if (isset($this->request->query['main'])) {

    //   $main = $this->request->query['main'];
      
    //   if($main == 'true'){

    //     $conditions['main'] = "AND Loan.loan_type_id NOT IN (69,78,79,80,81)";

    //   }elseif($main == 'hdmf'){

    //     $conditions['main'] = "AND Loan.loan_type_id IN (69,78,79)";

    //   }elseif($main == 'coop'){

    //     $conditions['main'] = "AND Loan.loan_type_id = 80";

    //   }elseif($main == 'sss'){

    //     $conditions['main'] = "AND Loan.loan_type_id = 81";

    //   }

    //   $printCondition .= '&main='.$main;

    // }

    $this->paginate = array('Loan'=>array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Loan');



    $loans = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $loans[] = array(

          'id'       => $datas['Loan']['id'],

          'name'     => $datas[0]['full_name'],

          'employeeNumber' => $datas['Employee']['employeeNumber'],

          'code'     => $datas['Loan']['code'],

          'amount'   => $datas['Loan']['amount'],

          'type'     => $datas['LoanType']['name'],

          'balance'  => $datas[0]['balance'],

          'deduction' => $datas[0]['deduction'],

          'date'     => fdate($datas['Loan']['date'],'m/d/Y'),

        );

      }

    }

    $total = array(

      'amount' => Set::extract('0.0.amount',$this->Loan->getTotalLoans($conditions)),

      'balance' => Set::extract('0.0.balance',$this->Loan->getTotalLoans($conditions)),

      'deduction' => Set::extract('0.0.deduction',$this->Loan->getTotalLoans($conditions)),

    );
    
    $response = array(

      'ok'        => true,  

      'data'      => $loans,

      'total'     => $total,

      'printCondition'      => $printCondition,

      'paginator' => $this->request->params['paging']['Loan']

    );

    $this->set(array(

      'response' => $response,

      '_serialize'=>'response'

    ));

  }
    
  public function add(){

    $loan = $this->request->data['Loan'];   

    $loan['date'] = isset($loan['date'])? date('Y-m-d', strtotime($loan['date'])):null;  

    $loan['due_date'] = isset($loan['due_date'])? date('Y-m-d', strtotime($loan['due_date'])):null;     

    if ($this->Loan->save($loan)) {

      $response = array(

        'ok'  =>  true,

        'msg' => 'Loan has been saved.',

        'data'=>  $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Loan', 'Add',$loan['code']); 

    } else {

      $response = array(

        'ok'  =>  false,

        'msg' => 'Not saved!',

        'data'=>  $this->request->data,

      );        
      
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' =>'response'

    ));

  }

	public function view($id = null) {

    $data = $this->Loan->find('first', array(

      'contain' => array(

        'LoanPayment' => array(

          'conditions' => array(

            'LoanPayment.visible' => true,

          ),

        ),

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          )

        ),

        'LoanType' => array(

          'conditions' => array(

            'LoanType.visible' => true

          )

        ),

      ),

      'conditions' => array(

        'Loan.visible' => true,

        'Loan.id' => $id

      )

    ));

    $data['Loan']['date'] = isset($data['Loan']['date']) ? fdate($data['Loan']['date'],'m/d/Y') : null;

    $data['Loan']['due_date'] = isset($data['Loan']['due_date']) ? fdate($data['Loan']['due_date'],'m/d/Y') : null;

    $data['Loan']['employee_name'] = isset($data['Employee']['full_name']) ? $data['Employee']['full_name'] : null;

    $data['Loan']['totalPaid'] = 0;

    if(!empty($data['LoanPayment'])){

      foreach($data['LoanPayment'] as $key => $payment){

        $data['LoanPayment'][$key]['date_paid'] = isset($payment['date_paid']) ? fdate($payment['date_paid'],'m/d/Y') : null;

        $data['Loan']['totalPaid'] += $payment['payAmount'];

      }

    }

    $data['Loan']['date'] = isset($data['Loan']['date']) ? fdate($data['Loan']['date'],'m/d/Y') : null;

    $data['Loan']['balance'] = (float)($data['Loan']['amount']) - (float)($data['Loan']['totalPaid']);

    $response = array(

      'ok'   => true,

      'data' => $data,

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

	}
    
  public function edit($id = null){

    $loan = $this->request->data['Loan'];   

    $loan['closed'] = false;

    $loan['hold'] = false;

    $loan['date'] = isset($loan['date'])? date('Y-m-d', strtotime($loan['date'])):null;

    $loan['due_date'] = isset($loan['due_date'])? date('Y-m-d', strtotime($loan['due_date'])):null;       

    if ($this->Loan->save($loan)) {
    
      $response = array(

        'ok'  => true,

        'msg' => 'Loan has been updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Loan', 'Edit',$loan['code']); 

    } else{

      $response = array(

        'ok'  => false,

        'msg' => 'Not updated!',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response,
 
      '_serialize' => 'response'
      
    ));
    
  }  

  public function delete($id = null){
    
    $main = $this->Loan->findById($id);

    if($this->Loan->hide($id)){

      $response = array(

        'ok'  => true,

        'msg' => 'Loan has been deleted.',

        'data'=> $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Loan', 'Delete',@$main['Loan']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Loan cannot be deleted this time.',

        'data'=> $id,

      );

    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
    
  }  

  public function api_LoanPayment(){

    $data = $this->request->data['LoanPayment'];

    $data['date_paid'] = isset($data['date_paid'])? date('Y-m-d', strtotime($data['date_paid'])):null;  
 
    if ($this->LoanPayment->save($data)) {

      if(@$data['edit'] == 1){

        $this->loadModel('UserLog');

        $this->UserLog->addLogs('Loan Payment', 'Edit',@$data['reference']); 

      }else{

        $this->loadModel('UserLog');

        $this->UserLog->addLogs('Loan Payment', 'Add',@$data['reference']); 

      }
 
      $response = array(

        'ok'  =>true,

        'msg'=>'Loan Payment has been successfully saved.',

      );

 
    } else{
  
      $response = array(
  
        'ok'  =>false,

        'msg'=>'Loan Payment cannot be save this time.',

        'data'=>$this->request->data,
  
      );
  
    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function api_LoanPaymentDelete($id = null){

    $data = $this->LoanPayment->findById($id);

    if($this->LoanPayment->hide($id)){

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Loan Payment', 'Delete',@$data['LoanPayment']['reference']); 

      $response = array(

        'ok'  => true,

        'msg' => 'Loan Payment has been successfully deleted.',

        'data'=> $id,

      );

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Loan Payment cannot be deleted this time.',

        'data'=> $id,

        );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'


    ));
 
  }  

  public function api_closed($id = null) {

    $loanData = $this->Loan->findById($id);

    $loan['id'] = $id;

    $loan['closed'] = true;

    if($this->Loan->save($loan)){

      $response = array(

        'ok'=>true,

        'data'=>$loan,

        'message' => 'Loan has been successfully closed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Loan', 'Close',$loanData['Loan']['code']); 

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_hold($id = null) {

    $loanData = $this->Loan->findById($id);

    $loan['id'] = $id;

    $loan['hold'] = true;

    if($this->Loan->save($loan)){

      $response = array(

        'ok'=>true,

        'data'=>$loan,

        'message' => 'Loan has been successfully hold.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Loan', 'Hold',$loanData['Loan']['code']); 

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

}