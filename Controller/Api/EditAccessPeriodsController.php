<?php

class EditAccessPeriodsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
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

    $this->paginate = array('EditAccessPeriod' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('EditAccessPeriod');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['EditAccessPeriod'];

        $dataAll[] = array(

          'id'   => $tmp['id'],

          'year' => $tmp['year'],

          'period' => fdate($tmp['date_from'],'m/d/Y').' - '.fdate($tmp['date_to'],'m/d/Y')

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['EditAccessPeriod']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['EditAccessPeriod'];

    $main['date_from'] = fdate($main['date_from'],'Y-m-d');

    $main['date_to'] = fdate($main['date_to'],'Y-m-d');

    if($this->EditAccessPeriod->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Edit Access Period has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Edit Access Period', 'Add',$main['year']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Edit Access Period cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->EditAccessPeriod->find('first',array(

      'conditions' => array(

        'EditAccessPeriod.id' => $id,

        'EditAccessPeriod.visible' => true,

      )

    ));

    $data['EditAccessPeriod']['date_from'] = fdate($data['EditAccessPeriod']['date_from'],'m/d/Y');

    $data['EditAccessPeriod']['date_to'] = fdate($data['EditAccessPeriod']['date_to'],'m/d/Y');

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

    $main = $this->request->data['EditAccessPeriod'];

    $main['date_from'] = fdate($main['date_from'],'Y-m-d');

    $main['date_to'] = fdate($main['date_to'],'Y-m-d');

    if($this->EditAccessPeriod->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Edit Access Period has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Edit Access Period', 'Edit',$main['year']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Edit Access Period cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->EditAccessPeriod->findById($id);

    if($this->EditAccessPeriod->hide($id)){

      $response = array(

        'ok'   => true,

        'msg'  => 'Edit Access Period has been successfully deleted.',

        'data' => $main,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Edit Access Period', 'Delete',$main['EditAccessPeriod']['year']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Edit Access Period cannot be remove this time',

        'data' => $main,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

}

?>