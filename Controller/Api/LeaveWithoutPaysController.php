<?php

class LeaveWithoutPaysController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'PlantillaOffice',

    'LeaveWithoutPay'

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

      $conditions['date'] = "AND LeaveWithoutPay.date_from = '$date'"; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND LeaveWithoutPay.date_from >= '$start' AND LeaveWithoutPay.date_from <= '$end'";

    }



    $this->paginate = array('LeaveWithoutPay'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('LeaveWithoutPay');

    $without_pay = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $without_pay[] = array(

          'id'       => $datas['LeaveWithoutPay']['id'],

          'code'     => $datas['LeaveWithoutPay']['code'],

          'name'     => $datas['LeaveWithoutPay']['employee_name'],

          'num'     => $datas['LeaveWithoutPay']['emp_num'],

          'con'     => $datas['LeaveWithoutPay']['contact'],

          'office'     => $datas['PlantillaOffice']['name'],

          'reason'     => $datas['LeaveWithoutPay']['reason'],

          'other'     => $datas['LeaveWithoutPay']['other_reason'],

          'date'     => fdate($datas['LeaveWithoutPay']['date_filed'],'m/d/Y'),

          'from'     => fdate($datas['LeaveWithoutPay']['date_from'],'m/d/Y'),

          'to'     => fdate($datas['LeaveWithoutPay']['date_to'],'m/d/Y'),

        );

      }

    }

    $response = array(

        'ok'=>true,

        'msg'=>'index',

        'data'=>@$without_pay,

        'paginator'=>$this->request->params['paging']['LeaveWithoutPay']

      );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['LeaveWithoutPay'];

    $this->request->data['LeaveWithoutPay']['date_filed'] = isset($this->request->data['LeaveWithoutPay']['date_filed'])? date('Y/m/d', strtotime($this->request->data['LeaveWithoutPay']['date_filed'])):null;

    $this->request->data['LeaveWithoutPay']['date_from'] = isset($this->request->data['LeaveWithoutPay']['date_from'])? date('Y/m/d', strtotime($this->request->data['LeaveWithoutPay']['date_from'])):null;

    $this->request->data['LeaveWithoutPay']['date_to'] = isset($this->request->data['LeaveWithoutPay']['date_to'])? date('Y/m/d', strtotime($this->request->data['LeaveWithoutPay']['date_to'])):null;

    if($this->LeaveWithoutPay->save($this->request->data['LeaveWithoutPay'])) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Leave Without Pay has been Saved!.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Leave without Pay', 'Add',$main['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Leave Without Pay cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->LeaveWithoutPay->find('first',array(

      'contain'    => array(

        'PlantillaOffice' => array('name'),

      ),

        'conditions' => array(

        'LeaveWithoutPay.id'    => $id,

        'LeaveWithoutPay.visible' => true,

        )

    ));


    $data['LeaveWithoutPay']['date_filed'] = !is_null($data['LeaveWithoutPay']['date_filed'])? date('m/d/Y', strtotime($data['LeaveWithoutPay']['date_filed'])):null;

    $data['LeaveWithoutPay']['date_from'] = !is_null($data['LeaveWithoutPay']['date_from'])? date('m/d/Y', strtotime($data['LeaveWithoutPay']['date_from'])):null;

    $data['LeaveWithoutPay']['date_to'] = !is_null($data['LeaveWithoutPay']['date_to'])? date('m/d/Y', strtotime($data['LeaveWithoutPay']['date_to'])):null;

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

    $main = $this->request->data['LeaveWithoutPay'];

    $main['date_filed'] = isset($main['date_filed'])? date('Y/m/d', strtotime($main['date_filed'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y/m/d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y/m/d', strtotime($main['date_to'])):null;

    if($this->LeaveWithoutPay->save($main)) {
     
      $response = array(

        'ok'  =>true,

        'msg' =>'Leave WithoutPay has been Successfully Updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Leave without Pay', 'Edit',$main['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Leave WithoutPay cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->LeaveWithoutPay->findById($id);

    if($this->LeaveWithoutPay->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Leave WithoutPay has been Successfully Deleted!.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Leave Without Pay', 'Delete',$main['LeaveWithoutPay']['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Leave WithoutPay be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

}

