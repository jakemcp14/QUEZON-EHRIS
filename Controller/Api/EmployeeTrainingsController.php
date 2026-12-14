
<?php
class EmployeeTrainingsController extends AppController {

  public function beforeFilter() {
    parent::beforeFilter();
    $this->RequestHandler->ext = 'json';
  }
  
  public function index() {
    // default page 1
    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions
    $conditions = array();
    $conditions['EmployeeTraining.visible'] = true;

    // search conditions
    if (isset($this->request->query['search'])) {
      $search = $this->request->query['search'];
      $conditions['OR'] = array(
        'Department.name LIKE'   => "%$search%",
        'Training.name LIKE'      => "%$search%",
      );
    }

    // paginate data
    $paginatorSettings = array(
      'contain'    => array(
        'Employee' => array(
          'conditions'=>array(
            'Employee.visible'=>true
          )
        ),
        'Training' => array(
          'conditions'=>array(
            'Training.visible'=>true
          )
        ),
        /*
        'EmployeeTraining' => array(
          'conditions' => array(
              'EmployeeTraining.visible' =>true,
            )
          
          ),*/
      ),
      'conditions' => $conditions,
      'limit'      => 25,
      'page'       => $page,
      'order'      => array(
        'Employee.name' => 'ASC'
      )
    );
    $modelName = 'EmployeeTraining';
    $this->Paginator->settings = $paginatorSettings;
    $tmpData     = $this->Paginator->paginate($modelName);
    $paginator   = $this->request->params['paging'][$modelName];

    $response = array(
      'ok'         => true,
      'data'       => $tmpData, 
      'paginator'  => $paginator,
    );
    
    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }  

  public function add() {

    if($this->EmployeeTraining->saveMany($this->request->data['EmployeeTraining'])){
      $response = array(
        'ok'  => true,
        'msg' => 'EmployeeTraining succesfully saved.',
        'data' => $this->request->data['EmployeeTraining']
      );
    } else {
      $response = array(
        'ok'  => false,
        'msg' => 'EmployeeTraining cannot be save this time.',
        'data' => $this->request->data['EmployeeTraining']
      );
    }
    
    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }
    
  public function view($id=null) {
     // load data
      $datas = $this->EmployeeTraining->find('all',array(
        'contain'=>array(
          'Training' => array(
             'conditions'=>array(
                'Training.visible' => true
              )
          )
        ),
        'conditions'=>array(
          'EmployeeTraining.visible' => true,
          'EmployeeTraining.employeeId' => $id
        ),
        
      ));

      $emp_trainings = array();
      foreach ($datas as $data) {
        
        if ($data['Training']['id']!=null) {

          $emp_trainings[] = array(
            'EmployeeTraining' => $data['EmployeeTraining'],
            'Training' => $data['Training']
          );
        }
      }

      $response = array(
        'ok'   => true,
        'data' => $emp_trainings,
      );
      
      $this->set(array(
        'response'   => $response,
        '_serialize' => 'response'
      ));
    }  

  public function edit($id = null) {
    $this->request->data['EmployeeTraining']['name'] = strtolower($this->request->data['EmployeeTraining']['name']);

     if ($this->EmployeeTraining->save($this->request->data['EmployeeTraining'])) {
      $response = array(
        'ok'  => true,
        'msg' => 'EmployeeTraining has been saved.'
      );
    } else {
      $response = array(
        'ok'  => true,
        'msg' => 'EmployeeTraining cannot be save this time.'
      );
    }

    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }
 
  public function delete($id = null) {
    if ($this->EmployeeTraining->hide($id)) {
      $response = array(
        'ok'   => true,
        'data' => $id,
      );

    } else {
      $response = array(
        'ok'   => false,
        'data' => $id,
      );
    }

    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }
  
}

