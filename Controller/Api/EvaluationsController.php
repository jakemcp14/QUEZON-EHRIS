<?php

class EvaluationsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Evaluation',

    'EvaluationSub',

    'EvaluationSubBehaviour'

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

      $conditions['date'] = " AND DATE(Evaluation.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Evaluation.date) >= '$start' AND DATE(Evaluation.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('Evaluation' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('Evaluation');

    $assesments = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $Assesment){

        $tmp = $Assesment['Evaluation'];

        $assesments[] = array(

          'id'            => $tmp['id'],

          'code'          => $tmp['code'],
     
          'employee_name' => $tmp['employee_name'],
     
          'rater'         => $tmp['rater_name'],
     
          'position'      => $tmp['position_name'],
     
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

      'paginator'=>$this->request->params['paging']['Evaluation']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['Evaluation'];

    $sub = $this->request->data['EvaluationSub'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->Evaluation->save($main)) {

      $id = $this->Evaluation->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {
          
          $sub[$key]['id'] = NULL;

          $sub[$key]['evaluation_id'] = $id;

          $this->EvaluationSub->create();

          $this->EvaluationSub->save($sub[$key]);
          
          $evaluation_sub_id = $this->EvaluationSub->getLastInsertId();

          // for behaviour

          if(!empty($value['EvaluationSubBehaviour'])){

            foreach ($value['EvaluationSubBehaviour'] as $keys => $values) {

              $value['EvaluationSubBehaviour'][$keys]['evaluation_id'] = $id;

              $value['EvaluationSubBehaviour'][$keys]['evaluation_sub_id'] = $evaluation_sub_id;

            }

            $this->EvaluationSubBehaviour->create();

            $this->EvaluationSubBehaviour->savemany($value['EvaluationSubBehaviour']);

          }

          // end for behaviour

        }
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Evaluation has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Evaluation', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Evaluation cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->Evaluation->find('first',array(

      'contain' => array(

        'EvaluationSub' => array(

          'EvaluationSubBehaviour' => array(

            'conditions' => array(

              'EvaluationSubBehaviour.visible' => true

            ),

          ),

          'conditions' => array(

            'EvaluationSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Evaluation.id' => $id,

        'Evaluation.visible' => true,

      )

    ));


    $data['Evaluation']['date'] = !is_null($data['Evaluation']['date'])? date('m/d/Y', strtotime($data['Evaluation']['date'])):null;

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

    $main = $this->request->data['Evaluation'];

    $sub = $this->request->data['EvaluationSub'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->Evaluation->save($main)) {
    
      $this->EvaluationSub->updateAll(

        array('EvaluationSub.visible' => 0),

        array('EvaluationSub.evaluation_id' => $id)

      );

      $this->EvaluationSubBehaviour->updateAll(

        array('EvaluationSubBehaviour.visible' => 0),

        array('EvaluationSubBehaviour.evaluation_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {
          
          $sub[$key]['id'] = NULL;

          $sub[$key]['evaluation_id'] = $id;

          $this->EvaluationSub->create();

          $this->EvaluationSub->save($sub[$key]);
          
          $evaluation_sub_id = $this->EvaluationSub->getLastInsertId();

          // for behaviour

          if(!empty($value['EvaluationSubBehaviour'])){

            foreach ($value['EvaluationSubBehaviour'] as $keys => $values) {

              $value['EvaluationSubBehaviour'][$keys]['evaluation_id'] = $id;

              $value['EvaluationSubBehaviour'][$keys]['evaluation_sub_id'] = $evaluation_sub_id;

            }

            $this->EvaluationSubBehaviour->create();

            $this->EvaluationSubBehaviour->savemany($value['EvaluationSubBehaviour']);

          }

          // end for behaviour

        }
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Evaluation has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Evaluation', 'Edit',$main['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Evaluation cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->Evaluation->findById($id);

    if($this->Evaluation->hide($id)){

      $this->EvaluationSub->updateAll(

        array('EvaluationSub.visible' => 0),

        array('EvaluationSub.evaluation_id' => $id)

      );

      $this->EvaluationSubBehaviour->updateAll(

        array('EvaluationSubBehaviour.visible' => 0),

        array('EvaluationSubBehaviour.evaluation_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Evaluation has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Evaluation', 'Delete',$main['Evaluation']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Evaluation cannot be remove this time',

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