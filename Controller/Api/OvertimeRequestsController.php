<?php
  class OvertimeRequestsController extends AppController {

  public $layout     = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter () {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index() {

    // default page 1
    
    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }
    
    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(OvertimeRequest.date_request) = '$search_date'"; 

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(OvertimeRequest.date_request) >= '$start' AND DATE(OvertimeRequest.date_request) <= '$end'";

    }

    $this->paginate = array('OvertimeRequest'=>array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('OvertimeRequest');

    $OvertimeRequests = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $OvertimeRequests[] = array(

          'id'             => $datas['OvertimeRequest']['id'],

          'control_number' => $datas['OvertimeRequest']['control_number'],

          'full_name'      => $datas[0]['full_name'],

          'date_request'   => fdate($datas['OvertimeRequest']['date_request'],'m/d/Y'),

          'hours'          => $datas['OvertimeRequest']['hours'],

          'status'         => $datas['OvertimeRequest']['status'],

        );

      }

    }


    $response = array(

      'ok'        =>   true,  

      'data'      => $OvertimeRequests,

      'paginator' => $this->request->params['paging']['OvertimeRequest']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }
    
  public function add() {
    
    $this->request->data['OvertimeRequest']['date_request'] = isset($this->request->data['OvertimeRequest']['date_request'])? date('Y-m-d', strtotime($this->request->data['OvertimeRequest']['date_request'])):null;

    $this->OvertimeRequest->save($this->request->data['OvertimeRequest']);

    $response = array(

      'ok'  => true,

      'msg' => 'Overtime Request has been added.',

      'data' => $this->request->data

    );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Overtime Request', 'Add'); 

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
  
  public function view($id = null) {

    // conditions
    $conditions = array();

    $conditions['OvertimeRequest.id'] = $id;

    $conditions['OvertimeRequest.visible'] = true;
    
    // load fuel request
    $data = $this->OvertimeRequest->find('first',array(

      'contain' => array(

        'Employee'  =>  array(

          'conditions'  =>  array(

            'Employee.visible'  => true

          )

        ),

        'Labor'  =>  array(

          'conditions'  =>  array(

            'Labor.visible'  => true

          )

        ),  

      ),

      'conditions' => $conditions

    ));

    $data['OvertimeRequest']['date_request'] = @date('m/d/Y', strtotime($data['OvertimeRequest']['date_request']));

    $response = array(

      'ok'         => true,

      'data'       => $data,

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
  
  public function edit($id = null) {
    
    $this->request->data['OvertimeRequest']['date_request'] = isset($this->request->data['OvertimeRequest']['date_request'])? date('Y-m-d', strtotime($this->request->data['OvertimeRequest']['date_request'])):null;

    if ($this->OvertimeRequest->save($this->request->data['OvertimeRequest'])) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Overtime Request has been updated.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Overtime Request', 'Edit');

    } else {

      $response = array(

        'ok'   => false,

        'msg'  => 'Overtime Request cannot be saved this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
  
  public function delete($id = null) {

    if ($this->OvertimeRequest->hide($id)) {

      $response = array(

        'ok'   => true,

        'data' => $id,

        'msg'  => 'Overtime Request successfully removed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Overtime Request', 'Delete');

    } else {

      $response = array(

        'ok'   => false,

        'data' => $id,

        'msg'  => 'Overtime Request cannot be remove this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
  
  public function api_approve($id = null){     //approval

	  if(isset($this->request->query['search'])){

      $conditions['OR'] = array(

        'OvertimeRequest.code LIKE' => '%' . $this->request->query['search'] . '%',

      );

    }
    
    $date_today = date('Y-m-d');
    
	  $this->OvertimeRequest->save(array(
   
      'id'=>$id,

      'status'=>true,

      'date_filed' => $date_today
      
      
    ));

    $response = array(

      'response' => true,

      'message' => 'approve application'

    );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Overtime Request', 'Approve');
    
    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
	}
    
}