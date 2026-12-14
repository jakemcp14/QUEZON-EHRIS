<?php 
class EmployeeTypesController extends AppController {
  
  public $components = array('Paginator', 'RequestHandler');
  public $uses       = array('Employee', 'EmployeeType');

  public function beforeFilter () {
    parent::beforeFilter();
    $this->RequestHandler->ext = 'json';
  }

  public function index() {
    // default page 1
    $date = isset($this->request->query['search'])? date('Y-m-d H:i:s', strtotime($this->request->query['search'])):date('Y-m-d 00:00:00');
    
    // default conditions
    $conditions = array();
    $conditions['EmploymentType.visible'] = true;

    // search conditions
    if (isset($this->request->query['search'])) {
      $search = $this->request->query['search'];

      $conditions['OR'] = array(
        'Employee.firstName LIKE' => "%$search%",
        'Employee.lastName LIKE'  => "%$search%"
      );
    }

    // paginate data
    $paginatorSettings = array(
      'conditions' => $conditions,
      'contain' => array(
        'Employee',
    
      ),
      'order' => array(
        'EmployeetType.name' => 'ASC',
      )
    );
     
    $modelName = 'EmployeeType';
    $this->Paginator->settings = $paginatorSettings;
    $tmpData    = $this->Paginator->paginate($modelName);
    $paginator  = $this->request->params['paging'][$modelName];
    
    // transform data
    $records = array();
    foreach ($tmpData as $data) {
      $employee = $data['Employee'];
      $type = $data['EmployeeType'];
 

      $records[] = array(
        'id'          => $type['id'],
        'name'        => $type['name'],
      );
    }

    $response = array(
      'ok'        => true,
      'data'      => $records,
      'paginator' => $paginator,
    );
    
    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }
  
  public function view($id = null) {
    // default conditions
    $conditions = array();
    $conditions['EmployeeType.visible'] = true;
    $conditions['EmployeeType.id'] = $id;
  
    // load data
    $datas = $this->EmploymentType->find('first',array(
      'contain'   => array(
        'Employee'  => array('lastName','firstName')
      ),
       'Department' => array(
            'name'
        ),
       'EmployeeType' => array(
            'name'
        ),
      'conditions'=> $conditions
    ));
    
    foreach ($datas as $k => $data) {
      $type = $datas['EmployeeType'];
      $employee = $datas['Employee'];
      
 
      
      $datas[$k] = array(
         'id'          => $type['id'],
        'name'        => $type['name'],
        
        
      );
      
    }  
        
    $response = array(
      'ok'        => true,
      'data'      => $datas,
    );
    
    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }
  
  public function add() {
    if($this->EmployeeType->save($this->request->data)) {
      $response = array(
        'ok'  => true,
        'msg' => 'Daily Time Record has been added.'
      );
    } else {
      $response = array(
        'ok'  => false,
        'msg' => 'Daily Time Record cannot be saved this time.',
        'data'=> $this->request->data,
      );
    }

    $this->set(array(
        'response'   => $response,
        '_serialize' => 'response'
    ));
  }
  
  public function edit($id = null) {

    if ($this->EmployeeType->save($this->request->data['EmployeeType'])) {
      $response = array(
        'ok'   => true,
        'msg'  => 'EmploymentType has been updated.',
      );
    } else {
      $response = array(
        'ok'   => false,
        'msg'  => 'EmploymentType cannot be saved this time.',
      );
    }

    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }
  
    public function delete($id = null) {
    if ($this->Employee->hide($id)) {
      $response = array(
        'ok'   => true,
        'data' => $id
      );

    } else {
      $response = array(
        'ok'   => false,
        'data' => $id
      );
    }

    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }
}

