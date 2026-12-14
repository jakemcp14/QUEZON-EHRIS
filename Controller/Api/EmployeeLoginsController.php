<?php

use Cake\Mailer\Email;

class EmployeeLoginsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

    $this->Auth->allow('add');

  }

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

      $conditions['date'] = "AND DATE(Register.created) = '$date'"; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND DATE(Register.created) >= '$start' AND DATE(Register.created) <= '$end'";

    }

    $this->paginate = array('Register'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('Register');

    $registers = array();

    foreach ($tmpData as $datas){

    $registers[] = array(

      'id'           =>  $datas['Register']['id'],

      'employee_num'           =>  $datas['Register']['employee_num'],

      'name'           =>  $datas['Register']['first_name'].' '.$datas['Register']['last_name'],

      'email'           =>  $datas['Register']['email'],

      'contact_no'           =>  $datas['Register']['contact_no'],

      'username'         =>  $datas['Register']['username'],

      'status'   => $datas['Register']['approve'],

      'date'     =>  date('m/d/Y',strtotime($datas['Register']['created'])),


      );

    }

    $response = array(

        'ok'=>true,

        'msg'=>'index',

        'data'=>@$registers,

        'paginator'=>$this->request->params['paging']['Register']

      );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function view($id = null) {

    $conditions = array();

    $conditions['Register.visible'] = true;

    $conditions['Register.id'] = $id;
    
    $datas = $this->Register->find('first',array(

      'conditions' => $conditions,

    ));

    $datas['Register']['created'] = !is_null($datas['Register']['created'])? date('m/d/Y', strtotime($datas['Register']['created'])):null;

    $response = array(

      'ok'        => true,

      'data'      => $datas,

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function add(){
    
    $response = $this->Register->validSave($this->request->data['Register']);
      
    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'
        
    ));

  }

  public function edit($id = null){

    $this->request->data['Register']['created'] = isset($this->request->data['Register']['created'])? date('Y/m/d', strtotime($this->request->data['Register']['created'])):null;

    if($this->Register->save($this->request->data['Register'])) {

        $response = array(

        'ok'  =>true,

        'msg' =>'Registration Updated.',

        'data'=>$this->request->data,

      );

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Registration is no Updated.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    if($this->Register->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Registration Deleted!.',

        'data'=>$id,

      );

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Registration Not Deleted!.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_approve($id = null){

    $this->Register->query("

      UPDATE 

        registers

      SET

        approve = 1

      WHERE 

        id = $id

    ");

    $response = array(

      'response'=>true,

      'message'=>'Approved Registration'

    );

    // $this->loadModel('UserLog');

    // $this->UserLog->addLogs('Register', 'Approve');
    
    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $this->Register->query("

      UPDATE 

        registers

      SET

        approve = 2

      WHERE 

        id = $id

    ");


    $response = array(

      'response'=>true,

      'message'=>'Disapprove Registration'

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

  // public function api_reset($id = null) {

  //   $data = $this->BusinessPermitApplication->findById($id);

  //   $wdata['UserLog']['action'] = "Approved";

  //   $wdata['UserLog']['refno'] = $data['BusinessPermitApplication']['code'];

  //   $wdata['UserLog']['description'] = "MTOP (Approval)";
    
  //   $this->loadModel('UserLog');

  //   $this->UserLog->create();

  //   $this->UserLog->save($wdata['UserLog']);


  //   $this->BusinessPermitApplication->save(array(

  //     'id' => $id,

  //     'approved' => true
  //   ));
  
  //   $response = array(

  //     'response' => true,

  //     'msg' => 'Data succesfully approved.'

  //   );

  //   $this->set(array(

  //     'response'=> $response,

  //     '_serialize' => 'response'

  //   ));
  
  // }  
  

}