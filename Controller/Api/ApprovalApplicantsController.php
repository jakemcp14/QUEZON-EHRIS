<?php

class ApprovalApplicantsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'ApprovalApplicant',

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

      $conditions['date'] = " AND DATE(ApprovalApplicant.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(ApprovalApplicant.date) >= '$start' AND DATE(ApprovalApplicant.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('ApprovalApplicant'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('ApprovalApplicant');

    //transform data

    $training_recomendation = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $sub){

        $tmp = $sub['ApprovalApplicant'];

        $training_recomendation[] = array(

          'id'            =>  $tmp['id'],

          'reference'     =>  $tmp['reference'],

          'employee_name' =>  $sub[0]['employee_name'],

          'type'          =>  $tmp['type'],

          'position'      =>  $tmp['position'],

          'date'          => date('m/d/Y',strtotime($tmp['date'])),

          'dateApproval'  => date('m/d/Y',strtotime($tmp['dateApproval'])),

          'remarks'       =>  $tmp['remarks'],

        );

      }

    }
    
    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'conditionsPrint' => $conditionsPrint,

      'data'=>@$training_recomendation,

      'paginator'=>$this->request->params['paging']['ApprovalApplicant']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['ApprovalApplicant'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $main['dateApproval'] = isset($main['dateApproval'])? date('Y/m/d', strtotime($main['dateApproval'])):null;

    if($this->ApprovalApplicant->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Approval of applicant has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Approval of chosen applicant', 'Add',$main['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Approval of applicant cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' =>'response'

    ));

  }

  public function view($id = null){

    $data = $this->ApprovalApplicant->find('first',array(

      'contain' => array(

        'WalkInApplicant'

      ),

      'conditions' => array(

        'ApprovalApplicant.id'    => $id,

        'ApprovalApplicant.visible' => true,

      )

    ));

    $data['ApprovalApplicant']['date'] = !is_null($data['ApprovalApplicant']['date'])? date('m/d/Y', strtotime($data['ApprovalApplicant']['date'])):null;

    $data['ApprovalApplicant']['dateApproval'] = !is_null($data['ApprovalApplicant']['dateApproval'])? date('m/d/Y', strtotime($data['ApprovalApplicant']['dateApproval'])):null;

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

    $main = $this->request->data['ApprovalApplicant'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $main['dateApproval'] = isset($main['dateApproval'])? date('Y/m/d', strtotime($main['dateApproval'])):null;

    if($this->ApprovalApplicant->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Approval of applicant has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Approval of chosen Applicant', 'Edit',$main['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Approval of applicant cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->ApprovalApplicant->findById($id);

    if($this->ApprovalApplicant->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Approval of applicant has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Approval of chosen Applicant', 'Delete',$main['ApprovalApplicant']['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Approval of applicant cannot be deleted this time.',

        'data'=>$id,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

}

