<?php

class CompetencyMaintenancesController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'CompetenciesMaintenance',

    'CompetenciesMaintenanceBehaviour',

    'Employee'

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

      $conditions['date'] = " AND DATE(CompetenciesMaintenance.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(CompetenciesMaintenance.date) >= '$start' AND DATE(CompetenciesMaintenance.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('CompetenciesMaintenance'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('CompetenciesMaintenance');

    $assesments = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $Assesment){

        $c_assessment = $Assesment['CompetenciesMaintenance'];

        $assesments[] = array(

          'id'            => $c_assessment['id'],
     
          'competency'    => $c_assessment['competency'],
     
          'definition'    => $c_assessment['definition'],

          'date'          => fdate($c_assessment['date'],'m/d/Y'),

          'remarks'       => $c_assessment['remarks'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$assesments,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['CompetenciesMaintenance']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['CompetenciesMaintenance'];

    $description = $this->request->data['CompetenciesMaintenanceBehaviour'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->CompetenciesMaintenance->save($main)) {

      $id = $this->CompetenciesMaintenance->getLastInsertId();
      
      if(!empty($description)){
        
        foreach ($description as $key => $value) {
          
          $description[$key]['competencies_maintenance_id'] = $id;
          
        }

        $this->CompetenciesMaintenanceBehaviour->saveMany($description);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Competency has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Competency Maintenance', 'Add');

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Competency cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->CompetenciesMaintenance->find('first',array(

      'contain' => array(

        'CompetenciesMaintenanceBehaviour' => array(

          'conditions' => array(

            'CompetenciesMaintenanceBehaviour.visible' => true

          ),

          'order' => array(

            'CompetenciesMaintenanceBehaviour.id' => 'ASC'

          ),

        ),

      ),

      'conditions' => array(

        'CompetenciesMaintenance.id' => $id,

        'CompetenciesMaintenance.visible' => true,

      )

    ));


    $data['CompetenciesMaintenance']['date'] = !is_null($data['CompetenciesMaintenance']['date'])? date('m/d/Y', strtotime($data['CompetenciesMaintenance']['date'])):null;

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

    $main = $this->request->data['CompetenciesMaintenance'];

    $description = $this->request->data['CompetenciesMaintenanceBehaviour'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->CompetenciesMaintenance->save($main)) {
    
      $this->CompetenciesMaintenanceBehaviour->updateAll(

        array('CompetenciesMaintenanceBehaviour.visible' => 0),

        array('CompetenciesMaintenanceBehaviour.competencies_maintenance_id' => $id)

      );
      
      if(!empty($description)){
        
        foreach ($description as $key => $value) {
          
          $description[$key]['competencies_maintenance_id'] = $id;
          
        }

        $this->CompetenciesMaintenanceBehaviour->saveMany($description);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Competency has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Competency Maintenance', 'Edit');

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Competency cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->CompetenciesMaintenance->findById($id);

    if($this->CompetenciesMaintenance->hide($id)){

      $response = array(

        'ok'   => true,

        'msg'  => 'Competency has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Competency Maintenance', 'Delete'); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Competency cannot be remove this time',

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