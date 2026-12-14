<?php

class OrPostingsController extends AppController {

  public $uses  = array(

    'OrPosting',

    'PayrollRequest'

  );

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index() {
 
    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND OrPosting.date = '$date'"; 

      $conditionsPrint .= '&date='.$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND OrPosting.date >= '$start' AND OrPosting.date <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('OrPosting'=>array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('OrPosting');
    
    // transform data

    $or = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $tmp = $data['OrPosting'];

        $or[] = array(

          'id'            => $tmp['id'],

          'code'          => $tmp['code'],

          'pay_gen_code'  => $tmp['pay_gen_code'],

          'payroll_code'  => $tmp['payroll_code'],

          'or_number'     => $tmp['or_number'],

          'payroll_amount'=> $tmp['payroll_amount'],

          'or_date'       => fdate($tmp['or_date'],'m/d/Y'),

          'remarks'       => $tmp['remarks'],

        );

      }

    }

    $response = array(

      'ok'         => true,

      'data'       => $or,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['OrPosting']

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
  
  public function view($id = null) {

    $data = $this->OrPosting->find('first', array(

      'conditions' => array(

        'OrPosting.id' => $id

      )

    ));

    $data['OrPosting']['or_date'] = isset($data['OrPosting']['or_date']) ? fdate($data['OrPosting']['or_date'],'m/d/Y') : null;

    $data['OrPosting']['date'] = isset($data['OrPosting']['date']) ? fdate($data['OrPosting']['date'],'m/d/Y') : null;

    $data['OrPosting']['payroll_date'] = isset($data['OrPosting']['payroll_date']) ? fdate($data['OrPosting']['payroll_date'],'m/d/Y') : null;

    $data['OrPosting']['payroll_request_id_old'] = isset($data['OrPosting']['payroll_request_id']) ? $data['OrPosting']['payroll_request_id'] : null;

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
  
  public function add() {

    $main = $this->request->data['OrPosting'];

    $main['or_date'] = isset($main['or_date'])? date('Y-m-d', strtotime($main['or_date'])) : null;

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])) : null;

    $main['payroll_date'] = isset($main['payroll_date'])? date('Y-m-d', strtotime($main['payroll_date'])) : null;

    if ($this->OrPosting->save($main)) {  

      //REMOVING PAYROLL UPON ADDING IN DROPDOWN

      if(isset($main['payroll_request_id'])){

        $this->PayrollRequest->create();
   
        $this->PayrollRequest->save(array(
   
          'id'    => $main['payroll_request_id'],
   
          'or_id' => $this->OrPosting->getLastInsertId()
   
        ));

      }

      //END PAYROLL DTR UPON ADDING IN DROPDOWN

      $response = array(

       'ok'  => true,

       'msg' => 'Or posting has been saved.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Or posting', 'Add',$main['code']); 

    }

    $this->set(array(

      'response'    => $response,

      '_serialize'  => 'response'

    ));

  }
  
  public function edit($id = null) {

    $main = $this->request->data['OrPosting'];

    $main['or_date'] = isset($main['or_date'])? date('Y-m-d', strtotime($main['or_date'])) : null;

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])) : null;

    $main['payroll_date'] = isset($main['payroll_date'])? date('Y-m-d', strtotime($main['payroll_date'])) : null;

    if ($this->OrPosting->save($main)) {  

      if(isset($main['payroll_request_id_old'])){

        $this->PayrollRequest->create();
   
        $this->PayrollRequest->save(array(
   
          'id'    => $main['payroll_request_id_old'],
   
          'or_id' => NULL
   
        ));

      }

      //REMOVING PAYROLL UPON ADDING IN DROPDOWN

      if(isset($main['payroll_request_id'])){

        $this->PayrollRequest->create();
   
        $this->PayrollRequest->save(array(
   
          'id'    => $main['payroll_request_id'],
   
          'or_id' => $id
   
        ));

      }

      //END PAYROLL DTR UPON ADDING IN DROPDOWN

      $response = array(

        'ok'   => true,

        'msg'  => 'Or Posting has been updated.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Or Posting','Edit',$main['code']); 

    } else {

      $response = array(

        'ok'   => false,

        'msg'  => 'Or Posting cannot be saved this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
  
  public function delete($id = null) {

    $main = $this->OrPosting->findById($id);

    if ($this->OrPosting->hide($id)) {

      $response = array(

        'ok'   => true,

        'data' => $id

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Or Posting', 'Delete',$main['OrPosting']['code']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $id

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
 
}?>
