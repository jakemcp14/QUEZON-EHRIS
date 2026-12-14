<?php

class EvaluationJosController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'EvaluationJo'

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

      $conditions['date'] = " AND DATE(EvaluationJo.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(EvaluationJo.date) >= '$start' AND DATE(EvaluationJo.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('EvaluationJo' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('EvaluationJo');

    $assesments = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $Assesment){

        $tmp = $Assesment['EvaluationJo'];

        $assesments[] = array(

          'id'            => $tmp['id'],

          'code'          => $tmp['code'],
     
          'employeeNumber'=> $Assesment['Employee']['employeeNumber'],
     
          'employee_name' => properCase($Assesment[0]['full_name']),
     
          'rater'         => $tmp['rater_name'],
     
          'position'      => $Assesment['PlantillaPosition']['name'],
     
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

      'paginator'=>$this->request->params['paging']['EvaluationJo']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['EvaluationJo'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->EvaluationJo->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Perforamance Review for Job Order Employee has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Perforamance Review for Job Order Employee', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Perforamance Review for Job Order Employee cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->EvaluationJo->find('first',array(

      'contain' => array(

        'Employee' => array(

          'PlantillaPosition' => array(

            'conditions' => array(

              'PlantillaPosition.visible' => true,

            ),

          ),

          'conditions' => array(

            'Employee.visible' => true,

          ),

        ),

      ),

      'conditions' => array(

        'EvaluationJo.id' => $id,

        'EvaluationJo.visible' => true,

      )

    ));

    $data['EvaluationJo']['date'] = !is_null($data['EvaluationJo']['date'])? date('m/d/Y', strtotime($data['EvaluationJo']['date'])):null;

    $first = "";

    if($data['EvaluationJo']['first'] == "1"){

      $first = "96-100";

    }

    if($data['EvaluationJo']['first'] == "2"){

      $first = "90-95";

    }

    if($data['EvaluationJo']['first'] == "3"){

      $first = "85-89";

    }

    if($data['EvaluationJo']['first'] == "4"){

      $first = "80-84";

    }

    if($data['EvaluationJo']['first'] == "5"){

      $first = "75-70";

    }

    $data['EvaluationJo']['first_value'] = $first;

    $second = "";

    if($data['EvaluationJo']['second'] == "1"){

      $second = "96-100";

    }

    if($data['EvaluationJo']['second'] == "2"){

      $second = "90-95";

    }

    if($data['EvaluationJo']['second'] == "3"){

      $second = "85-89";

    }

    if($data['EvaluationJo']['second'] == "4"){

      $second = "80-84";

    }

    if($data['EvaluationJo']['second'] == "5"){

      $second = "75-70";

    }

    $data['EvaluationJo']['second_value'] = $second;

    $third = "";

    if($data['EvaluationJo']['third'] == "1"){

      $third = "96-100";

    }

    if($data['EvaluationJo']['third'] == "2"){

      $third = "90-95";

    }

    if($data['EvaluationJo']['third'] == "3"){

      $third = "85-89";

    }

    if($data['EvaluationJo']['third'] == "4"){

      $third = "80-84";

    }

    if($data['EvaluationJo']['third'] == "5"){

      $third = "75-70";

    }

    $data['EvaluationJo']['third_value'] = $third;

    $forth = "";

    if($data['EvaluationJo']['forth'] == "1"){

      $forth = "96-100";

    }

    if($data['EvaluationJo']['forth'] == "2"){

      $forth = "90-95";

    }

    if($data['EvaluationJo']['forth'] == "3"){

      $forth = "85-89";

    }

    if($data['EvaluationJo']['forth'] == "4"){

      $forth = "80-84";

    }

    if($data['EvaluationJo']['forth'] == "5"){

      $forth = "75-70";

    }

    $data['EvaluationJo']['forth_value'] = $forth;

    $fifth = "";

    if($data['EvaluationJo']['fifth'] == "1"){

      $fifth = "96-100";

    }

    if($data['EvaluationJo']['fifth'] == "2"){

      $fifth = "90-95";

    }

    if($data['EvaluationJo']['fifth'] == "3"){

      $fifth = "85-89";

    }

    if($data['EvaluationJo']['fifth'] == "4"){

      $fifth = "80-84";

    }

    if($data['EvaluationJo']['fifth'] == "5"){

      $fifth = "75-70";

    }

    $data['EvaluationJo']['fifth_value'] = $fifth;

    $six = "";

    if($data['EvaluationJo']['six'] == "1"){

      $six = "96-100";

    }

    if($data['EvaluationJo']['six'] == "2"){

      $six = "90-95";

    }

    if($data['EvaluationJo']['six'] == "3"){

      $six = "85-89";

    }

    if($data['EvaluationJo']['six'] == "4"){

      $six = "80-84";

    }

    if($data['EvaluationJo']['six'] == "5"){

      $six = "75-70";

    }

    $data['EvaluationJo']['six_value'] = $six; 

    $seven = "";

    if($data['EvaluationJo']['seven'] == "1"){

      $seven = "96-100";

    }

    if($data['EvaluationJo']['seven'] == "2"){

      $seven = "90-95";

    }

    if($data['EvaluationJo']['seven'] == "3"){

      $seven = "85-89";

    }

    if($data['EvaluationJo']['seven'] == "4"){

      $seven = "80-84";

    }

    if($data['EvaluationJo']['seven'] == "5"){

      $seven = "75-70";

    }

    $data['EvaluationJo']['seven_value'] = $seven;

    $eight = "";

    if($data['EvaluationJo']['eight'] == "1"){

      $eight = "96-100";

    }

    if($data['EvaluationJo']['eight'] == "2"){

      $eight = "90-95";

    }

    if($data['EvaluationJo']['eight'] == "3"){

      $eight = "85-89";

    }

    if($data['EvaluationJo']['eight'] == "4"){

      $eight = "80-84";

    }

    if($data['EvaluationJo']['eight'] == "5"){

      $eight = "75-70";

    }

    $data['EvaluationJo']['eight_value'] = $eight;

    $nine = "";

    if($data['EvaluationJo']['nine'] == "1"){

      $nine = "96-100";

    }

    if($data['EvaluationJo']['nine'] == "2"){

      $nine = "90-95";

    }

    if($data['EvaluationJo']['nine'] == "3"){

      $nine = "85-89";

    }

    if($data['EvaluationJo']['nine'] == "4"){

      $nine = "80-84";

    }

    if($data['EvaluationJo']['nine'] == "5"){

      $nine = "75-70";

    }

    $data['EvaluationJo']['nine_value'] = $nine;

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

    $main = $this->request->data['EvaluationJo'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->EvaluationJo->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Perforamance Review for Job Order Employee has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Perforamance Review for Job Order Employee', 'Edit',$main['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Perforamance Review for Job Order Employee cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->EvaluationJo->findById($id);

    if($this->EvaluationJo->hide($id)){

      $response = array(

        'ok'   => true,

        'msg'  => 'Perforamance Review for Job Order Employee has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Perforamance Review for Job Order Employee', 'Delete',$main['EvaluationJo']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Perforamance Review for Job Order Employee cannot be remove this time',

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