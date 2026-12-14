<?php

class TrainingEvaluationsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'TrainingEvaluation',

    'TrainingEvaluationSub'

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

      $conditions['date'] = " AND DATE(TrainingEvaluation.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(TrainingEvaluation.date) >= '$start' AND DATE(TrainingEvaluation.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('TrainingEvaluation'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('TrainingEvaluation');

    //transform data

    $training_recomendation = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $sub){

        $tmp = $sub['TrainingEvaluation'];

        $recc = $sub['TrainingRecommendation'];

        $res = $sub['Resource'];

        $title = $sub['TrainingTitle'];

        $training_recomendation[] = array(

          'id'             => $tmp['id'],

          'reference'      => $tmp['reference'],

          'employeeNumber' => $sub['Employee']['employeeNumber'],

          'name'           => $sub[0]['full_name'],

          'venue'          => $recc['venue'],

          'period'         => fdate($recc['date_from'],'F d - ').''.fdate($recc['date_to'],'d, Y'),

          'training_title'   =>  properCase($title['training_title']),

          'resource_person'  =>  properCase($res['resource_person_name']),

        );

      }

    }
    
    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'conditionsPrint' => $conditionsPrint,

      'data'=>@$training_recomendation,

      'paginator'=>$this->request->params['paging']['TrainingEvaluation']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['TrainingEvaluation'];

    $sub = $this->request->data['TrainingEvaluationSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->TrainingEvaluation->save($main)) {

      $id = $this->TrainingEvaluation->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {
          
          $sub[$key]['te_id'] = $id;

          $sub[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

        }
        
        $this->TrainingEvaluationSub->saveMany($sub);

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'L & D Evaluation Report has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('L & D Evaluation Report', 'Add',$main['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'L & D Evaluation Report cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' =>'response'

    ));

  }

  public function view($id = null){

    $data = $this->TrainingEvaluation->find('first',array(

      'contain' => array(

        'Employee' => array(

          'PlantillaOffice' => array(

            'conditions' => array(

              'PlantillaOffice.visible' => true

            ),

          ),

          'PlantillaPosition' => array(

            'conditions' => array(

              'PlantillaPosition.visible' => true

            ),

          ),

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

        'TrainingRecomendation' => array(

          'TrainingTitle' => array(

            'conditions' => array(

              'TrainingTitle.visible' => true

            ),

          ),

          'Resource' => array(

            'conditions' => array(

              'Resource.visible' => true

            ),

          ),

          'conditions' => array(

            'TrainingRecomendation.visible' => true,

          )

        ),

        'TrainingEvaluationSub' => array(

          'conditions' => array(

            'TrainingEvaluationSub.visible' => true

          )

        ),

      ),

      'conditions' => array(

        'TrainingEvaluation.id' => $id,

        'TrainingEvaluation.visible' => true,

      )

    ));

    $data['TrainingEvaluation']['date'] = !is_null($data['TrainingEvaluation']['date'])? date('m/d/Y', strtotime($data['TrainingEvaluation']['date'])):null;

    $data['TrainingEvaluation']['employee_name'] = !is_null($data['Employee']['full_name'])? $data['Employee']['full_name'] : null;

    if($data['TrainingEvaluationSub']){

      foreach ($data['TrainingEvaluationSub'] as $key => $value) {

        $data['TrainingEvaluationSub'][$key]['date'] = !is_null($value['date'])? date('m/d/Y', strtotime($value['date'])):null;

      }

    }

    $data['TrainingRecomendation']['period'] = fdate($data['TrainingRecomendation']['date_from'],'F d - ').''.fdate($data['TrainingRecomendation']['date_to'],'d, Y');

    $data['TrainingRecomendation']['training_sub_type'] =  @$data['TrainingRecomendation']['TrainingTitle']['training_sub_type'] == 'Others: (Please specify)' ? $data['TrainingRecomendation']['TrainingTitle']['training_sub_type_other'] : @$data['TrainingRecomendation']['TrainingTitle']['training_sub_type'];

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

    $main = $this->request->data['TrainingEvaluation'];

    $sub = $this->request->data['TrainingEvaluationSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->TrainingEvaluation->save($main)) {

      $this->TrainingEvaluationSub->updateAll(

        array('TrainingEvaluationSub.visible' => 0),

        array('TrainingEvaluationSub.te_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {
          
          $sub[$key]['te_id'] = $id;

          $sub[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

        }
        
        $this->TrainingEvaluationSub->saveMany($sub);

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'L & D Evaluation Report has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('L & D Evaluation Report', 'Edit',$main['reference']);

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'L & D Evaluation Report cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->TrainingEvaluation->findById($id);

    if($this->TrainingEvaluation->hide($id)){

      $this->TrainingEvaluationSub->updateAll(

        array('TrainingEvaluationSub.visible' => 0),

        array('TrainingEvaluationSub.te_id' => $id)

      );

      $response = array(

        'ok'  =>true,

        'msg' =>'L & D Evaluation Report has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('L & D Evaluation Report', 'Delete',$main['TrainingEvaluation']['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'L & D Evaluation Report cannot be deleted this time.',

        'data'=>$id,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

}

