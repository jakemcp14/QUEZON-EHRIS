<?php
class EmployeeSeminarsController extends AppController {

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {
    parent::beforeFilter();
    $this->RequestHandler->ext = 'json';
  }
  

  
  public function index() {
    // default page 1
    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions
    $conditions = array();
    $conditions['EmployeeSeminar.visible'] = true;

    // search conditions
    if (isset($this->request->query['search'])) {
      $search = $this->request->query['search'];
      $conditions['OR'] = array(
        'EmployeeSeminar.name LIKE'  => "%$search%",
        'Department.name LIKE'        => "%$search%"
      );
    }
    
    // paginate data
    $paginatorSettings = array(
      'contain' => array(
        'Department' => array('name')
      ),
      'conditions' => $conditions,
      'limit'      => 25,
      'page'       => $page,
      'order'      => array(
        'EmployeeSeminar.name' => 'ASC'
      )
    );
    $modelName = 'EmployeeSeminar';
    $this->Paginator->settings = $paginatorSettings;
    $tmpData     = $this->Paginator->paginate($modelName);
    $paginator   = $this->request->params['paging'][$modelName];
    
    // transform data
    $positions = array();
    foreach ($tmpData as $data) {
      $position = $data['EmployeeSeminar'];
      $dept = $data['Department'];

      $positions[] = array(
        'id'          => $position['id'],
        'name'        => $position['name'],
        'description' => $position['description'],
        'department'  => $dept['name']
      );
    }

    $response = array(
      'ok'         => true,
      'data'       => $positions,
      'paginator'  => $paginator,
    );
    
    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }

  public function view($id = null) {
    // $data = $this->EmployeeSeminar->find('first', array(
    //   'conditions' => array(
    //     'EmployeeSeminar.employeeId' => $id
    //   )
      
    // ));
    
      $datas = $this->EmployeeSeminar->find('all',array(
        'contain'=>array(
          'Seminar' => array(
             'conditions'=>array(
                'Seminar.visible' => true
              )
          )
        ),
        'conditions'=>array(
          'EmployeeSeminar.visible' => true,
          'EmployeeSeminar.employeeId' => $id
        ),
        
      ));

      $emp_seminars = array();
      foreach ($datas as $data) {
        
        if ($data['Seminar']['id']!=null) {

          $emp_seminars[] = array(
            'EmployeeSeminar' => $data['EmployeeSeminar'],
            'Seminar' => $data['Seminar']
          );
        }
      }    
  
    $response = array(
      'ok'   => true,
      'data'  => $emp_seminars,
    );
  
    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }
  
  public function add() {
 if ($this->EmployeeSeminar->saveMany($this->request->data['EmployeeSeminar'])) {
      $response = array(
        'ok'   => true,
        'msg'  => 'EmployeeSeminar has been updated.',
      );
    } else {
      $response = array(
        'ok'   => false,
        'msg'  => 'EmployeeSeminar cannot be saved this time.',
      );
    }

    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }

  public function edit($id = null) {
    if ($this->EmployeeSeminar->save($this->request->data['EmployeeSeminar'])) {
      $response = array(
        'ok'   => true,
        'msg'  => 'EmployeeSeminar has been updated.',
      );
    } else {
      $response = array(
        'ok'   => false,
        'msg'  => 'EmployeeSeminar cannot be saved this time.',
      );
    }

    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }
  
  public function delete($id = null) {
    if ($this->EmployeeSeminar->hide($id)) {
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
