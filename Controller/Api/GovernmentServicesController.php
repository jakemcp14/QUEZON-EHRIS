<?php
class GovernmentServicesController extends AppController {
  
  public $uses = array(

    'GovernmentService',

  );

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index () {

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    // paginate data

    $this->paginate = array('GovernmentService' => array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions' => $conditions)

    ));

    $tmpData = $this->paginate('GovernmentService');

    $response = array(

      'ok'        => true,

      'data'      => $tmpData,

      'paginator' => $this->request->params['paging']['GovernmentService']

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function view($id = null) {

    $gsis = $this->GovernmentService->findById($id);

    $response = array(

      'ok'   => true,

      'data' => $gsis,

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function add() {

    $main  = $this->request->data['GovernmentService'];

    if ($this->GovernmentService->save($main)) {

      if(@$main['edit'] == 'edit'){

        $this->loadModel('UserLog');

        $this->UserLog->addLogs('Gsis', 'Edit'); 

      }else{

        $this->loadModel('UserLog');

        $this->UserLog->addLogs('Gsis', 'Add'); 

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'GSIS has been saved.',

        'data' => $this->request->data

      );

    } else {

      $response = array(

        'ok'  => true,

        'msg' => 'GSIS cannot be save this time.',

        'data'=> $this->request->data

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function delete($id = null) {

    if ($this->GovernmentService->hide($id)) {
      
      $response = array(

        'ok'  => true,

        'msg' => 'GSIS has been removed.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('GSIS', 'Delete'); 

    } else {

      $response = array(

        'ok'  => true,

        'msg' => 'GSIS cannot be deleted this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
  
}    
  