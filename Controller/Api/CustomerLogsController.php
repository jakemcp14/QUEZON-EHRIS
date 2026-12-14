<?php
class CustomerLogsController extends AppController {
  
  public $layout = null;

  public $uses = array(

    'CustomerLog','UserLog'

  );  

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index() {

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditions['CustomerLog.visible'] = true;
    
    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['OR'] = array(

        'CustomerLog.name LIKE'       => "%$search%",

        'CustomerLog.concern LIKE'    => "%$search%",

        'CustomerLog.department LIKE'    => "%$search%",

        // 'CustomerLog.department LIKE' => "%$search%",

      );

    }
    
    // paginate data

    $paginatorSettings = array(

      'conditions' => $conditions,

      'limit'      => 25,

      'order'      => array('created'=>'DESC'), 

      'page'       => $page

    );

    $modelName = 'CustomerLog';

    $this->Paginator->settings = $paginatorSettings;

    $tmpData     = $this->Paginator->paginate($modelName);

    $paginator = $this->request->params['paging'][$modelName];

    // transform data

    $customerLogs = array();

    foreach ($tmpData as $log) {

      $log['CustomerLog']['time'] = date('h:i A',strtotime($log['CustomerLog']['created']));

      $log['CustomerLog']['department'] = $log['CustomerLog']['department'];

      $customerLogs[] = $log['CustomerLog'];

    }

    $response = array(

      'ok'         => true,

      'data'       => $customerLogs,

      'paginator'  => $paginator,

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  public function view($id = null) {

    $tmpData = $this->CustomerLog->findById($id);
    
    // transform data

    $customerLog = $tmpData['CustomerLog'];

    $response = array(

      'ok'         => true,

      'data'       => $customerLog,

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  public function add() {

    if ($this->CustomerLog->save($this->request->data)) {

      $response = array(

        'ok'   => true,

        'data' => $this->request->data,

      );

		    $this->UserLog->addLogs('Customer Log', 'Add');

    } else {

      $response = array(

        'ok'   => false,

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  public function edit($id = null) {

    if ($this->CustomerLog->save($this->request->data)) {

      $response = array(

        'ok'   => true,

        'data' => $this->request->data,

      );

		    $this->UserLog->addLogs('Customer Log', 'Edit');

    } else {

      $response = array(

        'ok'   => false,

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  public function delete($id = null) {

    $customerLog = $this->CustomerLog->findById($id);

    if ($this->CustomerLog->hide($id)) {

      $response = array(

        'ok'    => true,

        'data'  => $customerLog,

      );

		  $this->UserLog->addLogs('Customer Log', 'Delete');

    } else {

      $response = array(

        'ok'   => false,

        'data' => $customerLog,

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

}