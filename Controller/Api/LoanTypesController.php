<?php

class LoanTypesController extends AppController {

  public $layout = null;

  public $uses = array(

    'LoanType',

    'UserLog',

  );

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page']:1;

    // default conditions

    $conditions = array ();

    $conditions['LoanType.visible'] = true;

    //search conditions

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['OR'] = array(

        'LoanType.name LIKE'               => "%$search%",

        'LoanType.description LIKE'        => "%$search%"

      );

    }

    // paginate data

    $paginatorSettings = array(

      'conditions' => $conditions,

      'limit'      => 25,

      'page'       => $page,

      'order' => array(

      'LoanType.name' => 'ASC'

      )

    );

    $modelName = 'LoanType';

    $this->Paginator->settings = $paginatorSettings;

    $tmpData     = $this->Paginator->paginate($modelName);

    $paginator = $this->request->params['paging'][$modelName];

    // transform data

    $loanTypes = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $type = $data['LoanType'];

        $loanTypes[] = array(

          'id'   => $type['id'],

          'name' => $type['name'],

          'description' => $type['description'],

        );

      }

    }

    $response = array(

      'ok'        => true,

      'data'      => $loanTypes,

      'paginator' => $paginator

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->LoanType->findById($id);

    $response = array(

      'ok'=>true,

      'data'=>$data

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $data = $this->request->input('json_decode', true);

    if($this->LoanType->save($data)){

      $response = array(

        'ok'=>true,

        'msg'=>'Loan Type has been saved.'

      );

      $this->loadModel('UserLog');

		$this->UserLog->addLogs('Loan Type', 'Add', $data['LoanType']['name']);

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){

    $data = $this->request->input('json_decode', true);

    if($this->LoanType->save($data)){

      $response = array(

        'ok'=>true,

        'msg'=>'Loan Type has been saved.'

      );

      $this->loadModel('UserLog');

		  $this->UserLog->addLogs('Loan Type', 'Edit', $data['LoanType']['name']);

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $data = $this->LoanType->findById($id);

    $this->LoanType->hide($id);

    $response = array(

      'ok'=>true,

      'msg'=>'Loan Type has been deleted.'

    );

    $this->loadModel('UserLog');

		$this->UserLog->addLogs('Loan Type', 'Delete',$data['LoanType']['name']);

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 

}