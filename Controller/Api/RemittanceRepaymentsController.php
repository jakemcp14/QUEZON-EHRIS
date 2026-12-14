<?php

class RemittanceRepaymentsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index(){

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

      $conditions['date'] = "AND DATE(RemittanceRepayment.date) = '$date'"; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND DATE(RemittanceRepayment.date) >= '$start' AND DATE(RemittanceRepayment.date) <= '$end'";

    }

    $this->paginate = array('RemittanceRepayment'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('RemittanceRepayment');

    //transform data

    $datas = array();

    foreach ($tmpData as $data){

      $datas[] = array(

        'id'                        =>  $data['RemittanceRepayment']['id'],

        'ref_no'                    =>  $data['RemittanceRepayment']['ref_no'],

        'employee_name'             =>  $data['RemittanceRepayment']['employee_name'],

        'employee_number'             =>  $data['RemittanceRepayment']['employee_number'],

        'deferral_amount'           =>  $data['RemittanceRepayment']['deferral_amount'],

        'elective_deferral_amount'  =>  $data['RemittanceRepayment']['elective_deferral_amount'],

        'match_amount'              =>  $data['RemittanceRepayment']['match_amount'],

        'date'                      =>  date('m/d/Y', strtotime($data['RemittanceRepayment']['date'])),

        'remarks'                   =>  $data['RemittanceRepayment']['remarks']

      );

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$datas,

      'paginator'=>$this->request->params['paging']['RemittanceRepayment']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['RemittanceRepayment'];

    $this->request->data['RemittanceRepayment']['date'] = isset($this->request->data['RemittanceRepayment']['date'])? date('Y/m/d', strtotime($this->request->data['RemittanceRepayment']['date'])):null;

    if($this->RemittanceRepayment->save($this->request->data['RemittanceRepayment'])) {

        $response = array(

        'ok'  =>true,

        'msg' =>'Data has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Remittance Repayment', 'Add',$main['ref_no']); 

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Data cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->RemittanceRepayment->find('first',array(

      'conditions' => array(

      'RemittanceRepayment.id'    => $id,

      'RemittanceRepayment.visible' => true,

      )

    ));

    $data['RemittanceRepayment']['date'] = !is_null($data['RemittanceRepayment']['date'])? date('m/d/Y', strtotime($data['RemittanceRepayment']['date'])):null;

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

    $main = $this->request->data['RemittanceRepayment'];

    $this->request->data['RemittanceRepayment']['date'] = isset($this->request->data['RemittanceRepayment']['date'])? date('Y/m/d', strtotime($this->request->data['RemittanceRepayment']['date'])):null;

    if($this->RemittanceRepayment->save($this->request->data['RemittanceRepayment'])) {

        $response = array(

        'ok'  =>true,

        'msg' =>'Data has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Remittance Repayment', 'Edit',$main['ref_no']); 

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Data cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

    }



  public function delete($id = null){

    $main = $this->RemittanceRepayment->findById($id);

    if($this->RemittanceRepayment->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Data has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Remittance Repayment', 'Delete',$main['RemittanceRepayment']['ref_no']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Data cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

}


