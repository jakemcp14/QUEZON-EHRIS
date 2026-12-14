<?php

class SpecialPayrollGenerationsController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'SpecialPayrollGeneration',

    'PayrollRequest',

    'Account'

  );

  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND PayrollRequest.date = '$date'"; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND PayrollRequest.date >= '$start' AND PayrollRequest.date <= '$end'";

    }

    $conditions['type'] = "AND PayrollRecord.payroll_type = 'SPECIAL PAYROLL'";
    
    $this->paginate = array('PayrollRequest'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('PayrollRequest');

    $payrollRequests = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $payrollRequest = $data['PayrollRequest'];

        $payrollRequests[] = array(

          'id'            => $payrollRequest['id'],

          'code'          => $payrollRequest['code'],

          'payroll_code'  => $data['PayrollRecord']['payroll_code'],

          'amount'        => $payrollRequest['amount'],

          'date'          => fdate($payrollRequest['date'],'m/d/Y'),

          'approved_by_id'      => $payrollRequest['approved_by_id'],      

          'disapproved_by_id'   => $payrollRequest['disapproved_by_id'],  

          'employee_name' => $payrollRequest['employee_name']

        );

      }

    }
    $response = array(

        'ok'=>true,

        'msg'=>'index',

        'data'=>@$payrollRequests,

        'paginator'=>$this->request->params['paging']['PayrollRequest']

      );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $pr = $this->request->data['PayrollRequest'];

    $pr['date'] = isset($pr['date'])? date('Y-m-d', strtotime($pr['date'])) : null;

    if ($this->PayrollRequest->save($pr)) {  

      $response = array(

        'ok'  =>true,

        'msg' =>'Special Payroll has been successfully saved!',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Special Payroll Generation', 'Add',$pr['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Special Payroll cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null) {

    $data = $this->PayrollRequest->find('first', array(

      'contain' => array(

        'Employee',

        'PayrollRecord' => array(

          'PayrollRecordSub' => array(
            
            'conditions' => array(

              'PayrollRecordSub.visible' => true

            ),

          ),

        ),

      ),

      'conditions' => array(

        'PayrollRequest.id' => $id

      )

    ));

    $bank = $this->Account->findById($data['PayrollRequest']['bank']);

    $data['PayrollRequest']['bank_name'] = @$bank['Account']['code'].' - '.@$bank['Account']['name'];

    $data['PayrollRequest']['date'] = isset($data['PayrollRequest']['date']) ? fdate($data['PayrollRequest']['date'],'m/d/Y') : null;

    $data['PayrollRequest']['check_date'] = isset($data['PayrollRequest']['check_date']) ? fdate($data['PayrollRequest']['check_date'],'m/d/Y') : null;

    $data['PayrollRequest']['payroll_record_id_old'] = isset($data['PayrollRequest']['payroll_record_id']) ? $data['PayrollRequest']['payroll_record_id'] : null;


    if(!is_null($data['PayrollRequest']['approved_by_id']) && is_null($data['PayrollRequest']['disapproved_by_id'])){

      $data['PayrollRequest']['approvedStatus'] = true;

    }

    if(!is_null($data['PayrollRequest']['disapproved_by_id']) && is_null($data['PayrollRequest']['approved_by_id'])){

      $data['PayrollRequest']['disapprovedStatus']  = true;

    }

    $response = array(

      'ok'   => true,

      'data'  => $data,

      'msg'  => null,

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function edit($id = null){

    $pr = $this->request->data['PayrollRequest'];

    $pr['date'] = isset($pr['date'])? date('Y-m-d', strtotime($pr['date'])) : null;

    if ($this->PayrollRequest->save($pr)) {  

      if(isset($pr['payroll_record_id_old'])){

        $this->PayrollRecord->create();
   
        $this->PayrollRecord->save(array(
   
          'id'         => $pr['payroll_record_id_old'],
   
          'pay_gen_id' => NULL
   
        ));

      }

      //REMOVING PAYROLL UPON ADDING IN DROPDOWN

      if(isset($pr['payroll_record_id'])){

        $this->PayrollRecord->create();
   
        $this->PayrollRecord->save(array(
   
          'id'         => $pr['payroll_record_id'],
   
          'pay_gen_id' => $id
   
        ));

      }

      //END REMOVING PAYROLL UPON ADDING IN DROPDOWN

      $response = array(

        'ok'  => true,

        'msg' => 'Special Payroll has been updated.',
      
      );


      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Special Payroll Generation', 'Edit',$pr['code']); 


    }else{

      $response = array(

      'ok' =>false,

      'msg'=> 'Special Payroll cannot be updated this time.',

      'data' =>$this->request->data,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

      ));

  }

  public function delete($id = null){
    
    $main = $this->PayrollRequest->findById($id);

    if ($this->PayrollRequest->hide($id)){

    $response = array(

      'ok' =>true,

      'msg' =>'Special Payroll has been Deleted!',

      'data' =>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Special Payroll Generation', 'Delete',$main['PayrollRequest']['code']); 

    }else {

      $response = array(

      'ok' =>false,

      'msg'=> 'Special Payroll cannot be deleted this time',

      'data' =>$id,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

      ));

  }

}