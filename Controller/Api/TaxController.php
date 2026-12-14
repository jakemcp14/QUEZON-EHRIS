<?php
class TaxController extends AppController {
  
  public $uses = array(

    'Tax',

    'TaxSub'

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

    $this->paginate = array('Tax' => array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions' => $conditions)

    ));

    $tmpData = $this->paginate('Tax');

    $response = array(

      'ok'        => true,

      'data'      => $tmpData,

      'paginator' => $this->request->params['paging']['Tax']

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function view($id = null) {

    $tax = $this->Tax->find('first',array(

      'contain' => array(

        'TaxSub' => array(

          'conditions' => array(

            'TaxSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Tax.visible' => true,

        'Tax.id' => $id

      )

    ));

    $response = array(

      'ok'   => true,

      'data' => $tax,

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function add() {

    $main  = $this->request->data['Tax'];

    $sub  = $this->request->data['TaxSub'];

    if ($this->Tax->save($main)) {

      if(@$main['edit'] == 'edit'){

        $id = $main['id'];

        $this->TaxSub->updateAll(

          array('TaxSub.visible' => 0),

          array('TaxSub.tax_id' => $id)

        );

        $this->loadModel('UserLog');

        $this->UserLog->addLogs('BIR Computation', 'Edit'); 

      }else{

        $id = $this->Tax->getLastInsertId();

        $this->loadModel('UserLog');

        $this->UserLog->addLogs('BIR Computation', 'Add'); 

      }

      if (!empty($sub)) {

        foreach ($sub as $key => $data) {

          $sub[$key]['tax_id'] = $id; 

        }
        
        $this->TaxSub->saveMany($sub);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'BIR Computation has been saved.',

        'data' => $this->request->data

      );

    } else {

      $response = array(

        'ok'  => true,

        'msg' => 'BIR Computation cannot be save this time.',

        'data'=> $this->request->data

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function delete($id = null) {

    if ($this->Tax->hide($id)) {

      $this->TaxSub->updateAll(

        array('TaxSub.visible' => 0),

        array('TaxSub.tax_id' => $id)

      );

      $response = array(

        'ok'  => true,

        'msg' => 'BIR Computation has been removed.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('BIR Computation', 'Delete'); 

    } else {

      $response = array(

        'ok'  => true,

        'msg' => 'BIR Computation cannot be deleted this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
  
}    
  