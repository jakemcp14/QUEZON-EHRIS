<?php

class PerformanceManagementsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'PerformanceManagement',

    'Employee'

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

      $conditions['date'] = "AND PerformanceManagement.date = '$date'";

    }  

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; $end = $this->request->query['endDate'];

      $conditions['date'] = " AND PerformanceManagement.date >= '$start' AND PerformanceManagement.date <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

    }

    $this->paginate = array('PerformanceManagement'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('PerformanceManagement');

    $performance = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $Performance){

        $p_management = $Performance['PerformanceManagement'];

        $performance[] = array(

          'id'            => $p_management['id'],
     
          'date'          => fdate($p_management['date'],'m/d/Y'),

          'code'            => $p_management['code'],

          'name'          => $Performance[0]['full_name'],

          'staff'          => $p_management['staff'],

          'memo'       => $p_management['memo'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$performance,

      'paginator'=>$this->request->params['paging']['PerformanceManagement']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['PerformanceManagement'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->PerformanceManagement->save($main)) {

    
      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Management has beed successfully saved.',

        'data' => $this->request->data,

      );

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Performance Management cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->PerformanceManagement->find('first',array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          )

        )

      ),

        'conditions' => array(

         'PerformanceManagement.id'    => $id,

          'PerformanceManagement.visible' => true,

        )

    ));


    $data['PerformanceManagement']['date'] = !is_null($data['PerformanceManagement']['date'])? date('m/d/Y', strtotime($data['PerformanceManagement']['date'])):null;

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

    $main = $this->request->data['PerformanceManagement'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->PerformanceManagement->save($main)) {
  
      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Management has beed successfully updated.',

        'data' => $this->request->data,

      );

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Performance Management cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    if($this->PerformanceManagement->hide($id)){

      $response = array(

        'ok'   => true,

        'msg'  => 'Performance Management has been removed.',

        'data' => $id,

      );

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Performance Management cannot be remove this time',

        'data' => $id,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

}

?>