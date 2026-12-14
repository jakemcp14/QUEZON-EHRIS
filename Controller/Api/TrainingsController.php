<?php
class TrainingsController extends AppController {

  public $components = array('Paginator', 'RequestHandler');
  
  public function beforeFilter () {
    parent::beforeFilter();
    $this->RequestHandler->ext = 'json';
  }
  
	public function index() {

    // default page 1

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

      $conditions['date'] = " AND DATE(Training.date) = '$search_date'"; 

      $dates['date'] = $search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Training.date) >= '$start' AND DATE(Training.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

    }

    // paginate data

    $this->paginate = array('Training'=>array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Training');

    $training = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $training[] = array(

          'id'       => $datas['Training']['id'],

          'date'     => fdate($datas['Training']['date'],'m/d/Y'),

          'room'     => $datas['Training']['room'],

          'name'     => $datas['Training']['name'],

        );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $training,

      'paginator' => $this->request->params['paging']['Training']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }
	
  public function view($id = null) {

    $tr = $this->Training->find('first', array(

      'contain' => array(

        'EmployeeTraining' => array(

          'Employee' => array('Department'),

          'conditions' => array(

            'EmployeeTraining.visible' =>true,
          
          )
        
        )
      
      ),

      'conditions' => array(

        'Training.id' => $id,

        'Training.visible' => true,

      )

    ));

    $tr['Training']['date'] = isset($tr['Training']['date']) ? fdate($tr['Training']['date'],'m/d/Y') : null;

    if(!empty($tr['EmployeeTraining'])){

      foreach ($tr['EmployeeTraining'] as $i => $data) {

        $tr['EmployeeTraining'][$i]['name'] = $tr['EmployeeTraining'][$i]['Employee']['full_name'];

        $tr['EmployeeTraining'][$i]['department'] = $tr['EmployeeTraining'][$i]['Employee']['Department']['name'];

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

  public function add() {

    $training = $this->request->data['Training'];

    $sub = $this->request->data['EmployeeTraining'];

    $training['date'] = isset($training['date'])? date('Y-m-d', strtotime($training['date'])):null;
    
    if($this->Training->save($training)){

      if (!empty($sub)) {

        foreach ($sub as $key => $data) {

          $sub[$key]['trainingId'] = $this->Training->getLastInsertId();

        }

        $this->Training->EmployeeTraining->saveMany($sub);

      }

      $response = array(

        'ok'  =>  true,

        'msg' => 'Training has been saved.',

        'data'=>  $training

      );

      $this->loadModel('UserLog');
      
      $this->UserLog->addLogs('Training', 'Add');

    }else{

      $response = array(

        'ok'  =>  false,

        'msg' => 'Training cannot be saved this time.',

        'data'=>  $training

      );  

    }
    
    $this->set(array(
    
      'response'   => $response,
    
      '_serialize' => 'response'
    
    ));
  
  }
 
  public function edit($id = null) {

    $training = $this->request->data['Training'];

    $sub = $this->request->data['EmployeeTraining'];

    $training['date'] = isset($training['date'])? date('Y-m-d', strtotime($training['date'])):null;
    
    if($this->Training->save($training)){

      // delete all subs first

      $this->Training->EmployeeTraining->create();

      $this->Training->EmployeeTraining->deleteAll(array('EmployeeTraining.trainingId' => $id), false);

      $this->Training->EmployeeTraining->create();

      if (!empty($sub)) {

        foreach ($sub as $key => $data) {

          $sub[$key]['trainingId'] = $id;

        }

        $this->Training->EmployeeTraining->saveMany($sub);

      }

      $response = array(

        'ok'  =>  true,

        'msg' => 'Training has been updated.',

        'data'=>  $training

      );

      $this->loadModel('UserLog');
      
      $this->UserLog->addLogs('Training', 'Edit');

    }else{

      $response = array(

        'ok'  =>  false,

        'msg' => 'Training cannot be updated this time.',

        'data'=>  $training

      );  

    }
    
    $this->set(array(
    
      'response'   => $response,
    
      '_serialize' => 'response'
    
    ));

  }

  public function delete($id = null) {

    if ($this->Training->hide($id)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Training has been deleted.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Training', 'Delete');

    } else {

      $response = array(

        'ok'  => true,

        'msg' => 'Training cannot be delete this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

}
