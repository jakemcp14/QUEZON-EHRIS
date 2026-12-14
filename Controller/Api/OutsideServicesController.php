<?php
class OutsideServicesController extends AppController {
  
  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter () {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Employee',

    'OutsideService'

  );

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

      $conditions['date'] = " AND DATE(OutsideService.date) = '$search_date'"; 

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(OutsideService.date) >= '$start' AND DATE(OutsideService.date) <= '$end'";

    }

    $this->paginate = array('OutsideService'=>array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('OutsideService');

    $outsideservices = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $outsideservices[] = array(

          'id'          => $datas['OutsideService']['id'],

          'amount'      => $datas['OutsideService']['amount'],

          'full_name'   => $datas[0]['full_name'],

          'date'        => fdate($datas['OutsideService']['date'],'m/d/Y'),

        );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $outsideservices,

      'paginator' => $this->request->params['paging']['OutsideService']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add() {

    $this->request->data['date'] = isset($this->request->data['date'])? date('Y/m/d', strtotime($this->request->data['date'])):null;

    $save = $this->OutsideService->validSave($this->request->data);

    if ($save['ok']) {

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Outside Service', 'Add');

    }
    
    $response = $save;

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
 
  public function edit($id = null) {

    $this->request->data['date'] = isset($this->request->data['date'])? date('Y/m/d', strtotime($this->request->data['date'])):null;

    $save = $this->OutsideService->validSave($this->request->data);

    if ($save['ok']) {

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Outside Service', 'Edit');

    }
    
    $response = $save;

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
 
  public function view($id = null) {

    $data = $this->OutsideService->find('first', array(

      'contain' => array(

        'Employee'

      ),

      'conditions' => array(

        'OutsideService.id' => $id,

        'OutsideService.visible' => true

      )

    ));

    $response = array(

      'ok'        => true,

      'data'      => $data

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

 }

 public function delete($id = null) {

    if ($this->OutsideService->hide($id)) {

      $response = array(

        'ok'  => true,

        'msg' => 'OutsideService has been deleted.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Outside Service', 'Delete');

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'OutsideService cannot be delete this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
  }

}