<?php

class MembershipPoliciesController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'MembershipPolicy'

  );
  
  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(MembershipPolicy.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(MembershipPolicy.date) >= '$start' AND DATE(MembershipPolicy.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('MembershipPolicy' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('MembershipPolicy');

    $assesments = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['MembershipPolicy'];

        $assesments[] = array(

          'id'            => $tmp['id'],
     
          'policy'        => $tmp['policy'],
     
          'date'          => fdate($tmp['date'],'m/d/Y'),

          'remarks'       => $tmp['remarks'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$assesments,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['MembershipPolicy']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['MembershipPolicy'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->MembershipPolicy->save($main)) {

      $id = $this->MembershipPolicy->getLastInsertId();

      $response = array(

        'ok'   => true,

        'msg'  => 'Membership Policy has beed successfully saved.',

        'data' => $this->request->data,

      );

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Membership Policy cannot be save this time.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Membership Policy', 'Add',$main['policy']); 

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->MembershipPolicy->find('first',array(

      'conditions' => array(

        'MembershipPolicy.id' => $id,

        'MembershipPolicy.visible' => true,

      )

    ));


    $data['MembershipPolicy']['date'] = !is_null($data['MembershipPolicy']['date'])? date('m/d/Y', strtotime($data['MembershipPolicy']['date'])):null;

    $response = array(

      'ok'    =>true,

      'msg'   =>'View!.',

      'data'  =>$data,

    );

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){

    $main = $this->request->data['MembershipPolicy'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->MembershipPolicy->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Membership Policy has beed successfully updated.',

        'data' => $this->request->data,

      );

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Membership Policy cannot be updated this time.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Membership Policy', 'Edit',$main['policy']); 

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->request->data['MembershipPolicy'];

    if($this->MembershipPolicy->hide($id)){

      $response = array(

        'ok'   => true,

        'msg'  => 'Membership Policy has been removed.',

        'data' => $id,

      );

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Membership Policy cannot be remove this time',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Membership Policy', 'Delete',$main['policy']); 

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

}

?>