<?php
class PagIbigsController extends AppController {
  
  public $uses = array(

    'PagIbig',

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

    $this->paginate = array('PagIbig' => array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions' => $conditions)

    ));

    $tmpData = $this->paginate('PagIbig');

    $response = array(

      'ok'        => true,

      'data'      => $tmpData,

      'paginator' => $this->request->params['paging']['PagIbig']

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function view($id = null) {

    $gsis = $this->PagIbig->findById($id);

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

    $main  = $this->request->data['PagIbig'];

    if ($this->PagIbig->save($main)) {

      if(@$main['edit'] == 'edit'){

        $this->loadModel('UserLog');

        $this->UserLog->addLogs('Pag-ibig', 'Edit'); 

      }else{

        $this->loadModel('UserLog');

        $this->UserLog->addLogs('Pag-ibig', 'Add'); 

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Pag-ibig has been saved.',

        'data' => $this->request->data

      );

    } else {

      $response = array(

        'ok'  => true,

        'msg' => 'Pag-ibig cannot be save this time.',

        'data'=> $this->request->data

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function delete($id = null) {

    if ($this->PagIbig->hide($id)) {
      
      $response = array(

        'ok'  => true,

        'msg' => 'Pag-ibig has been removed.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Pag-ibig', 'Delete'); 

    } else {

      $response = array(

        'ok'  => true,

        'msg' => 'Pag-ibig cannot be deleted this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function viewPIdetails($rate = 0) {

    $pagibig = $this->PagIbig->get_range($rate);

    return $pagibig;

    // $response = array(

    //   'ok'   => true,

    //   'data' => $gsis,

    // );
    
    // $this->set(array(

    //   'response'   => $response,

    //   '_serialize' => 'response'

    // ));

  }
  
}    
  