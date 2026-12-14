<?php
class PhilhealthsController extends AppController {
  
  public $uses = array(

    'Philhealth',

    'PhilHealthPayment'

  );

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index () {

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    // paginate data

    $this->paginate = array('Philhealth' => array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions' => $conditions)

    ));

    $tmpData = $this->paginate('Philhealth');

    $response = array(

      'ok'        => true,

      'data'      => $tmpData,

      'paginator' => $this->request->params['paging']['Philhealth']

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function view($id = null) {

    $phil = $this->Philhealth->findById($id);

    $response = array(

      'ok'   => true,

      'data' => $phil,

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function add() {

    $philhealth  = $this->request->data['Philhealth'];

    if ($this->Philhealth->save($philhealth)) {

      if(@$philhealth['edit'] == 'edit'){

        $this->loadModel('UserLog');

        $this->UserLog->addLogs('Philhealth', 'Edit'); 

      }else{

        $this->loadModel('UserLog');

        $this->UserLog->addLogs('Philhealth', 'Add'); 

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Philhealth has been saved.',

        'data' => $this->request->data

      );

    } else {

      $response = array(

        'ok'  => true,

        'msg' => 'Philhealth cannot be save this time.',

        'data'=> $this->request->data

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function delete($id = null) {

    if ($this->Philhealth->hide($id)) {
      
      //getting Philhealths

      $Philhealths = $this->Philhealth->findById($id);
    
      //user-logs tracking of delete
		
    	$userlog['UserLog']['userId'] = $this->Session->read('Auth.User.id');
    
      $userlog['UserLog']['action'] = "Delete";
    
      $userlog['UserLog']['description'] = $this->Session->read('Auth.User.last_name') .", " .$this->Session->read('Auth.User.first_name')." ".$this->Session->read('Auth.User.middle_name')." has delete Philhealth id ".$Philhealths['Philhealth']['id'] ;
  	
      $this->loadModel('UserLog');
	  
      $this->UserLog->create();
    
      $this->UserLog->save($userlog['UserLog']);	
      
      $response = array(

        'ok'  => true,

        'msg' => 'Philhealth has been removed.',
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Philhealth', 'Delete'); 

    } else {

      $response = array(

        'ok'  => true,

        'msg' => 'Philhealth cannot be deleted this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function api_PhilHealthPayment(){

    $this->request->data['PhilHealthPayment']['employee_id'] = $this->request->data['employee_id'];

    $this->request->data['PhilHealthPayment']['payAmount'] = $this->request->data['payAmount'];

    $this->request->data['PhilHealthPayment']['payMonth'] = $this->request->data['payPeriod'] == 'second' ? $this->request->data['payMonth'].'-16' : $this->request->data['payMonth'].'-01';
    
    $this->request->data['PhilHealthPayment']['payPeriod'] = $this->request->data['payPeriod'];
    
    $this->request->data['PhilHealthPayment']['date_paid'] = $this->request->data['date_paid'];
    
    if ($this->PhilHealthPayment->save($this->request->data['PhilHealthPayment'])){

      $response = array(

        'ok' => true,

        'msg' => 'PhilHealthPayment Added!',

        'data' => $this->request->data,

        'date' => $this->request->data['payMonth'].'-01'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('PhilHealthPayment', 'Add');

    } else{

      $response = array(

        'ok'  =>false,

        'msg'=>'Cannot Pay!',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'
      
    ));
    
  }

  public function viewPhilHealthDetails($rate = 0) {

    $phil = $this->Philhealth->get_range($rate);
  
    return $phil;
  
    // $response = array(
  
    //   'ok'   => true,
  
    //   'data' => $phil,
  
    // );
    
    // $this->set(array(
  
    //   'response'   => $response,
  
    //   '_serialize' => 'response'
  
    // ));
  
  }
  
  
}    

