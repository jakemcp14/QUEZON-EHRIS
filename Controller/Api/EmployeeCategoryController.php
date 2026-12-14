<?php
class EmployeeCategoryController extends AppController {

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
    $conditions['EmployeeCategory.visible'] = true;

    // search conditions
    if (isset($this->request->query['search'])) {
      $search = $this->request->query['search'];
      $conditions['OR'] = array(
        'EmployeeCategory.name LIKE'  => "%$search%",
        'Department.name LIKE'        => "%$search%"
      );
    }
    
    // paginate data
    $paginatorSettings = array(
      'contain' => array(
        'EmployeeCategory' => array('name')
      ),
      'conditions' => $conditions,
      'limit'      => 25,
      'page'       => $page,
      'order'      => array(
        'EmployeeCategory.name' => 'ASC'
      )
    );
    $modelName = 'EmployeeCategory';
    $this->Paginator->settings = $paginatorSettings;
    $tmpData     = $this->Paginator->paginate($modelName);
    $paginator   = $this->request->params['paging'][$modelName];
    
    // transform data
    $positions = array();
    foreach ($tmpData as $data) {
      $position = $data['EmployeeCategory'];
      $category = $data['Category'];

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
    $data = $this->EmployeePosition->find('first', array(
      'contain' => array(
        'Category' => array('name')
      ),
      'conditions' => array(
        'EmployeePosition.id' => $id
      )
    ));
  
    $response = array(
      'ok'   => true,
      'data'  => $data,
    );
  
    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }
  
  public function add() {
    $save = $this->EmployeePosition->validSave($this->request->data['EmployeePosition']);
    $response = $save;

    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }

  public function edit($id = null) {
    if ($this->EmployeePosition->save($this->request->data['EmployeePosition'])) {
      $response = array(
        'ok'   => true,
        'msg'  => 'Employee Position has been updated.',
      );
    } else {
      $response = array(
        'ok'   => false,
        'msg'  => 'Employee Position cannot be updated this time.',
      );
    }

    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }
  
  public function delete($id = null) {
    if ($this->EmployeePosition->hide($id)) {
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
