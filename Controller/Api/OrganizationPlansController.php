<?php

class OrganizationPlansController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'OrganizationPlan',

    'OrganizationPlanStrategy',

    'OrganizationPlanDevelopment'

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

      $conditions['date'] = " AND DATE(OrganizationPlan.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(OrganizationPlan.date) >= '$start' AND DATE(OrganizationPlan.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('OrganizationPlan' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('OrganizationPlan');

    $assesments = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['OrganizationPlan'];

        $assesments[] = array(

          'id'            => $tmp['id'],
     
          'code'          => $tmp['code'],
     
          'purpose'       => $tmp['purpose'],
     
          'mission'       => $tmp['mission'],
     
          'vission'       => $tmp['vission'],
     
          'preposition'   => $tmp['preposition'],
     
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

      'paginator'=>$this->request->params['paging']['OrganizationPlan']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['OrganizationPlan'];

    $strat = $this->request->data['OrganizationPlanStrategy'];

    $development = $this->request->data['OrganizationPlanDevelopment'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->OrganizationPlan->save($main)) {

      $id = $this->OrganizationPlan->getLastInsertId();
      
      if(!empty($strat)){
        
        foreach ($strat as $key => $value) {

          $strat[$key]['organization_plan_id'] = $id;
          
        }

        $this->OrganizationPlanStrategy->saveMany($strat);
      
      }

      if(!empty($development)){
        
        foreach ($development as $key => $value) {

          $development[$key]['organization_plan_id'] = $id;
          
        }

        $this->OrganizationPlanDevelopment->saveMany($development);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Organization Development Plan has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Organization Development Plan', 'Add',$main['code']);

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Organization Development Plan cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->OrganizationPlan->find('first',array(

      'contain' => array(

        'OrganizationPlanStrategy' => array(

          'conditions' => array(

            'OrganizationPlanStrategy.visible' => true

          ),

        ),

        'OrganizationPlanDevelopment' => array(

          'conditions' => array(

            'OrganizationPlanDevelopment.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'OrganizationPlan.id' => $id,

        'OrganizationPlan.visible' => true,

      )

    ));

    $data['OrganizationPlan']['date'] = !is_null($data['OrganizationPlan']['date'])? date('m/d/Y', strtotime($data['OrganizationPlan']['date'])):null;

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

    $main = $this->request->data['OrganizationPlan'];

    $strat = $this->request->data['OrganizationPlanStrategy'];

    $development = $this->request->data['OrganizationPlanDevelopment'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->OrganizationPlan->save($main)) {
    
      $this->OrganizationPlanStrategy->updateAll(

        array('OrganizationPlanStrategy.visible' => 0),

        array('OrganizationPlanStrategy.organization_plan_id' => $id)

      );

      $this->OrganizationPlanDevelopment->updateAll(

        array('OrganizationPlanDevelopment.visible' => 0),

        array('OrganizationPlanDevelopment.organization_plan_id' => $id)

      );
      
      if(!empty($strat)){
        
        foreach ($strat as $key => $value) {

          $strat[$key]['organization_plan_id'] = $id;
          
        }

        $this->OrganizationPlanStrategy->saveMany($strat);
      
      }

      if(!empty($development)){
        
        foreach ($development as $key => $value) {

          $development[$key]['organization_plan_id'] = $id;
          
        }

        $this->OrganizationPlanDevelopment->saveMany($development);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Organization Development Plan has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Organization Development Plan', 'Edit',$main['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Organization Development Plan cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->OrganizationPlan->findById($id);

    if($this->OrganizationPlan->hide($id)){

      $this->OrganizationPlanStrategy->updateAll(

        array('OrganizationPlanStrategy.visible' => 0),

        array('OrganizationPlanStrategy.organization_plan_id' => $id)

      );

      $this->OrganizationPlanDevelopment->updateAll(

        array('OrganizationPlanDevelopment.visible' => 0),

        array('OrganizationPlanDevelopment.organization_plan_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Organization Development Plan has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Organization Development Plan', 'Delete',$main['OrganizationPlan']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Organization Development Plan cannot be remove this time',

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