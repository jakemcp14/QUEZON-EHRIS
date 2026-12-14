<?php
class SeminarsController extends AppController {
  
  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter () {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }
    
    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(Seminar.date) = '$search_date'"; 

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Seminar.date) >= '$start' AND DATE(Seminar.date) <= '$end'";

    }

	  // paginate data

    $this->paginate = array('Seminar'=>array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Seminar');

    $seminar = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $seminar[] = array(

          'id'         => $datas['Seminar']['id'],

          'date'       => fdate($datas['Seminar']['date'],'m/d/Y'),

          'location'   => $datas['Seminar']['location'],

          'name'       => $datas['Seminar']['name'],

        );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $seminar,

      'paginator' => $this->request->params['paging']['Seminar']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add() {

    $seminar = $this->request->data['Seminar'];

    $sub = $this->request->data['EmployeeSeminar'];

    $seminar['date'] = isset($seminar['date'])? date('Y-m-d', strtotime($seminar['date'])):null;
    
    if($this->Seminar->save($seminar)){

      if (!empty($sub)) {

        foreach ($sub as $key => $data) {

          $sub[$key]['seminarId'] = $this->Seminar->getLastInsertId();

        }

        $this->Seminar->EmployeeSeminar->saveMany($sub);

      }

      $response = array(

        'ok'  =>  true,

        'msg' => 'Seminar has been saved.',

        'data'=>  $seminar

      );

      $this->loadModel('UserLog');
      
      $this->UserLog->addLogs('Seminar', 'Add');

    }else{

      $response = array(

        'ok'  =>  false,

        'msg' => 'Seminar cannot be saved this time.',

        'data'=>  $seminar

      );  

    }
    
    $this->set(array(
    
      'response'   => $response,
    
      '_serialize' => 'response'
    
    ));
  
  }
 
  public function edit($id = null) {

    $seminar = $this->request->data['Seminar'];

    $sub = $this->request->data['EmployeeSeminar'];

    $seminar['date'] = isset($seminar['date'])? date('Y-m-d', strtotime($seminar['date'])):null;
    
    if($this->Seminar->save($seminar)){

      // delete all subs first

      $this->Seminar->EmployeeSeminar->create();

      $this->Seminar->EmployeeSeminar->deleteAll(array('EmployeeSeminar.seminarId' => $id), false);

      $this->Seminar->EmployeeSeminar->create();

      if (!empty($sub)) {

        foreach ($sub as $key => $data) {

          $sub[$key]['seminarId'] = $id;

        }

        $this->Seminar->EmployeeSeminar->saveMany($sub);

      }

      $response = array(

        'ok'  =>  true,

        'msg' => 'Seminar has been updated.',

        'data'=>  $seminar

      );

      $this->loadModel('UserLog');
      
      $this->UserLog->addLogs('Seminar', 'Edit');

    }else{

      $response = array(

        'ok'  =>  false,

        'msg' => 'Seminar cannot be updated this time.',

        'data'=>  $seminar

      );  

    }
    
    $this->set(array(
    
      'response'   => $response,
    
      '_serialize' => 'response'
    
    ));

  }
 
  public function view($id = null) {

    $tr = $this->Seminar->find('first', array(

      'contain' => array(

        'EmployeeSeminar' => array(

          'Employee' => array('Department'),

          'conditions'=>array(

             'EmployeeSeminar.visible' =>true,
          )

        )
      
      ),

      'conditions' => array(

        'Seminar.id' => $id,

        'Seminar.visible' => true

      ),

    ));

    $tr['Seminar']['date'] = isset($tr['Seminar']['date']) ? fdate($tr['Seminar']['date'],'m/d/Y') : null;

    if(!empty($tr['EmployeeSeminar'])){

      foreach ($tr['EmployeeSeminar'] as $i => $data) {

        $tr['EmployeeSeminar'][$i]['name'] = $tr['EmployeeSeminar'][$i]['Employee']['full_name'];

        $tr['EmployeeSeminar'][$i]['department'] = $tr['EmployeeSeminar'][$i]['Employee']['Department']['name'];

      }

    }

    $response = array(

      'ok'        => true,

      'data'      => $tr,

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'
    ));

  }

 public function delete($id = null) {
  
    if ($this->Seminar->hide($id)) {
  
      $response = array(
  
        'ok'  => true,
  
        'msg' => 'Seminar has been deleted.',
  
      );
  
      $this->loadModel('UserLog');
  
      $this->UserLog->addLogs('Seminar', 'Delete');

    } else {
  
      $response = array(
  
        'ok'  => false,
  
        'msg' => 'Seminar cannot be delete this time.',
  
      );
  
    }

    $this->set(array(
  
      'response'   => $response,
  
      '_serialize' => 'response'
  
    ));
  
  }

}