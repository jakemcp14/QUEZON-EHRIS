<?php

class IndividualPlansController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'IndividualPlan',

    'IndividualPlanGoal',

    'IndividualPlanObjective'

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

      $conditions['date'] = " AND DATE(IndividualPlan.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(IndividualPlan.date) >= '$start' AND DATE(IndividualPlan.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('IndividualPlan' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('IndividualPlan');

    $assesments = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['IndividualPlan'];

        $assesments[] = array(

          'id'            => $tmp['id'],
     
          'code'          => $tmp['code'],
     
          'employee'      => $tmp['employee_name'],
     
          'position'      => $tmp['position_name'],
     
          'sup_full_name' => $tmp['sup_full_name'],
     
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

      'paginator'=>$this->request->params['paging']['IndividualPlan']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['IndividualPlan'];

    $goal = $this->request->data['IndividualPlanGoal'];

    $development = $this->request->data['IndividualPlanObjective'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->IndividualPlan->save($main)) {

      $id = $this->IndividualPlan->getLastInsertId();
      
      if(!empty($goal)){
        
        foreach ($goal as $key => $value) {

          $goal[$key]['individual_plan_id'] = $id;
          
        }

        $this->IndividualPlanGoal->saveMany($goal);
      
      }

      if(!empty($development)){
        
        foreach ($development as $key => $value) {

          $development[$key]['proposed_date'] = isset($value['proposed_date'])? date('Y-m-d', strtotime($value['proposed_date'])):null;

          $development[$key]['date_completed'] = isset($value['date_completed'])? date('Y-m-d', strtotime($value['date_completed'])):null;

          $development[$key]['individual_plan_id'] = $id;
          
        }

        $this->IndividualPlanObjective->saveMany($development);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Individual Development Plan has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Individual Development Plan', 'Add',$main['code']);

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Individual Development Plan cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->IndividualPlan->find('first',array(

      'contain' => array(

        'IndividualPlanGoal' => array(

          'conditions' => array(

            'IndividualPlanGoal.visible' => true

          ),

        ),

        'IndividualPlanObjective' => array(

          'conditions' => array(

            'IndividualPlanObjective.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'IndividualPlan.id' => $id,

        'IndividualPlan.visible' => true,

      )

    ));

    if(!empty($data['IndividualPlanObjective'])){

      foreach ($data['IndividualPlanObjective'] as $key => $value) {

        $data['IndividualPlanObjective'][$key]['proposed_date'] = isset($value['proposed_date']) ? fdate($value['proposed_date'],'m/d/Y') : null;

        $data['IndividualPlanObjective'][$key]['date_completed'] = isset($value['date_completed']) ? fdate($value['date_completed'],'m/d/Y') : null;

      }
      
    }

    $data['IndividualPlan']['date'] = !is_null($data['IndividualPlan']['date'])? date('m/d/Y', strtotime($data['IndividualPlan']['date'])):null;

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

    $main = $this->request->data['IndividualPlan'];

    $goal = $this->request->data['IndividualPlanGoal'];

    $development = $this->request->data['IndividualPlanObjective'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->IndividualPlan->save($main)) {
    
      $this->IndividualPlanGoal->updateAll(

        array('IndividualPlanGoal.visible' => 0),

        array('IndividualPlanGoal.individual_plan_id' => $id)

      );

      $this->IndividualPlanObjective->updateAll(

        array('IndividualPlanObjective.visible' => 0),

        array('IndividualPlanObjective.individual_plan_id' => $id)

      );
      
      if(!empty($goal)){
        
        foreach ($goal as $key => $value) {

          $goal[$key]['individual_plan_id'] = $id;
          
        }

        $this->IndividualPlanGoal->saveMany($goal);
      
      }

      if(!empty($development)){
        
        foreach ($development as $key => $value) {

          $development[$key]['proposed_date'] = isset($value['proposed_date'])? date('Y-m-d', strtotime($value['proposed_date'])):null;

          $development[$key]['date_completed'] = isset($value['date_completed'])? date('Y-m-d', strtotime($value['date_completed'])):null;

          $development[$key]['individual_plan_id'] = $id;
          
        }

        $this->IndividualPlanObjective->saveMany($development);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Individual Development Plan has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Individual Development Plan', 'Edit',$main['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Individual Development Plan cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->IndividualPlan->findById($id);

    if($this->IndividualPlan->hide($id)){

      $this->IndividualPlanGoal->updateAll(

        array('IndividualPlanGoal.visible' => 0),

        array('IndividualPlanGoal.individual_plan_id' => $id)

      );

      $this->IndividualPlanObjective->updateAll(

        array('IndividualPlanObjective.visible' => 0),

        array('IndividualPlanObjective.individual_plan_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Individual Development Plan has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Individual Development Plan', 'Delete',$main['IndividualPlan']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Individual Development Plan cannot be remove this time',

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