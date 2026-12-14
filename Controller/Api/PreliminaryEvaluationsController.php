<?php

class PreliminaryEvaluationsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'PreliminaryEvaluation',

    'PreliminaryEvaluationApplicant'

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

      $conditions['date'] = " AND DATE(PreliminaryEvaluation.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(PreliminaryEvaluation.date) >= '$start' AND DATE(PreliminaryEvaluation.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('PreliminaryEvaluation'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('PreliminaryEvaluation');

    //transform data

    $datas = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['PreliminaryEvaluation'];

        $datas[] = array(

          'id'             => $tmp['id'],

          'reference'      => $tmp['reference'],

          'item_num'       => $tmp['item_num'],

          'position_name'  => properCase($tmp['position_name']),

          'office_name'    => properCase($tmp['office_name']),

          'salary_grade'   => $tmp['salary_grade'],

          'eligibility'    => properCase($tmp['eligibility']),

          'education'      => properCase($tmp['education']),

          'training'       => properCase($tmp['training']),

          'experience'     => properCase($tmp['experience']),

          'date'           => fdate($tmp['date'],'m/d/Y'),
        
        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => @$datas,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['PreliminaryEvaluation']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true); 

    $main = @$this->request->data['PreliminaryEvaluation']; 

    $sub = @$this->request->data['PreliminaryEvaluationApplicant']; 

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->PreliminaryEvaluation->save($main)){

      $id = $this->PreliminaryEvaluation->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y/m/d', strtotime($value['date'])):null;

          $sub[$key]['pe_id'] = $this->PreliminaryEvaluation->getLastInsertId();

        }

        $this->PreliminaryEvaluationApplicant->savemany($sub);
      
      }

      $response = array(

        'ok'  =>true,

        'msg' =>'Preliminary Evaluation (PE) has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Preliminary Evaluation (PE)', 'Add',$main['reference']); 

     }else{

        $response = array(

        'ok'   => false,

        'msg'  => 'Preliminary Evaluation (PE) cannot be save this time.',

        'data' => $this->request->data,

      );

     }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->PreliminaryEvaluation->find('first',array(

      'contain' => array(

        'PreliminaryEvaluationApplicant' => array(

          'conditions' => array(

            'PreliminaryEvaluationApplicant.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'PreliminaryEvaluation.id' => $id,

        'PreliminaryEvaluation.visible' => true,

      )

    ));

    $data['PreliminaryEvaluation']['date'] = !is_null($data['PreliminaryEvaluation']['date'])? date('m/d/Y', strtotime($data['PreliminaryEvaluation']['date'])):null;

    if(!empty($data['PreliminaryEvaluationApplicant'])){

      foreach ($data['PreliminaryEvaluationApplicant'] as $key => $value) {

        $data['PreliminaryEvaluationApplicant'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

        $data['PreliminaryEvaluationApplicant'][$key]['applicant_name'] = properCase($value['applicant_name']);

      }

    }

    $response = array(

      'ok'    => true,

      'msg'   => 'View!.',

      'data'  => $data,

    );

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true); 

    $main = @$this->request->data['PreliminaryEvaluation']; 

    $sub = @$this->request->data['PreliminaryEvaluationApplicant']; 
    
    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->PreliminaryEvaluation->save($main)){
    
      $this->PreliminaryEvaluationApplicant->updateAll(

        array('PreliminaryEvaluationApplicant.visible' => 0),

        array('PreliminaryEvaluationApplicant.pe_id' => $id)

      );

      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y/m/d', strtotime($value['date'])):null;

          $sub[$key]['pe_id'] = $id;

        }

        $this->PreliminaryEvaluationApplicant->savemany($sub);
      
      }

      $response = array(

        'ok'  =>true,

        'msg' =>'Preliminary Evaluation (PE) has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Preliminary Evaluation (PE)', 'Edit',$main['reference']);

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Preliminary Evaluation (PE) Titles cannot updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->PreliminaryEvaluation->findById($id);

    if($this->PreliminaryEvaluation->hide($id)){

      $this->PreliminaryEvaluationApplicant->updateAll(

        array('PreliminaryEvaluationApplicant.visible' => 0),

        array('PreliminaryEvaluationApplicant.pe_id' => $id)

      );

      $response = array(

        'ok'  =>true,

        'msg' =>'Preliminary Evaluation (PE) has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Preliminary Evaluation (PE)', 'Delete',$main['PreliminaryEvaluation']['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Preliminary Evaluation (PE) cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

}

