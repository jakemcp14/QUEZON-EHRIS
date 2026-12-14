<?php
class PlantillasController extends AppController {
  
  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Plantilla',

    'PlantillaItem',

    'PlantillaPosition',

    'PlantillaSalarySchedule'

    

  );

  public function index() {

    //with pagination
    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();
    
    $conditions['search'] = '';

    $printCondition = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $printCondition .= "&search=".$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND DATE(Plantilla.date) = '$date'"; 

      $printCondition .= "&date=".$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND DATE(Plantilla.date) >= '$start' AND DATE(Plantilla.date) <= '$end'";

      $printCondition .= "&startDate=".$startDate."&endDate=".$endDate;

    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND Employee.officeId = $office_id";

      $printCondition .= '&office_id='.$office_id;

    }

    $this->paginate = array('Plantilla'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('Plantilla');

    $plantillas_array = array();

    if(!empty($tmpData)){
        
      foreach ($tmpData as $datas) {

        $plantillas_array[]=array(

          'id'                     => $datas['Plantilla']['id'],

          'reference'             => $datas['Plantilla']['reference'],

          'name'                  => $datas['Plantilla']['employee_name'],

          'item_number_old'       => $datas['Plantilla']['item_old_number'],

          'position'              => $datas['Plantilla']['position_name'],

          'item_number_new'       => $datas['Plantilla']['item_new_number'],

          'salary_current_grade'  => $datas['Plantilla']['salary_current_grade'],

          'salary_budget_grade'   => $datas['Plantilla']['salary_budget_grade'],

          'current_budget'         => $datas['Plantilla']['salary_current_grade'].'/'.$datas['Plantilla']['new_step'],

          'propossed'             => $datas['Plantilla']['salary_budget_grade'].'/'.$datas['Plantilla']['new_step1'],

          'amount1'               => $datas['Plantilla']['amount1'],

          'amount2'               => $datas['Plantilla']['amount2'],

          'new_step'               => $datas['Plantilla']['new_step'],

          'new_step1'               => $datas['Plantilla']['new_step1'],

          'monthly_amount1'       => $datas['Plantilla']['monthly_amount1'],

          'monthly_amount2'       => $datas['Plantilla']['monthly_amount2'],

          'increase'              => $datas['Plantilla']['increase'],

          'date'                  =>  date('F, d Y', strtotime($datas['Plantilla']['date'])),
          
        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'printCondition' => $printCondition,

      'data'=>$plantillas_array,

      'paginator'=>$this->request->params['paging']['Plantilla']
    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $plantillas = $this->request->data['Plantilla'];

    $plantillas['date'] = isset($plantillas['date'])? date('Y/m/d', strtotime($plantillas['date'])):null;
   
    if($this->Plantilla->save($plantillas)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Plantillas has been saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Plantilla Scheduling', 'Add',$plantillas['reference']);

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Plantillas cannot be saved.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
      
  }

  public function view($id = null){

    $plantilla = $this->Plantilla->find('first', array(

      'contain' => array(

        'PlantillaPosition' => array('name'),

      ),

      'conditions'  => array(

        'Plantilla.id'     => $id,

        'Plantilla.visible' => true,

      )

    ));

    $plantilla['Plantilla']['date'] = !is_null($plantilla['Plantilla']['date'])? date('m/d/Y', strtotime($plantilla['Plantilla']['date'])):null;

    $response = array(

      'ok' => true,

      'msg' => 'view',

      'data' => $plantilla

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){

    $plantillas = $this->request->data['Plantilla'];

    $plantillas['date'] = isset($plantillas['date'])? date('Y/m/d', strtotime($plantillas['date'])):null;

    if($this->Plantilla->save($plantillas)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Plantilla Scheduling has been Updated.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Plantilla Scheduling', 'Edit',$plantillas['reference']);

    }   else {

      $response = array(

      'ok' =>false,

      'msg'=> 'Plantilla Scheduling cannot be updated this time',

      'data' =>$this->request->data,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function delete($id = null){

    $main = $this->Plantilla->findById($id);

    if ($this->Plantilla->hide($id)){

    $response = array(

      'ok' =>true,

      'msg' =>'Plantilla Scheduling has been deleted!',

      'data' =>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Plantilla Scheduling', 'Delete',$main['Plantilla']['reference']);

    }else {

      $response = array(

      'ok' =>false,

      'msg'=> 'Plantilla Scheduling cannot be deleted this time',

      'data' =>$id,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

      ));

  }

}
