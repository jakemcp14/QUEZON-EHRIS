<?php
class PayrollRecordSubsController extends AppController {
  
  public function beforeFilter() {
    parent::beforeFilter();
    $this->RequestHandler->ext = 'json';
  }

  public $uses = array('PayrollRecord','PayrollRecordSub');
  
  public function add() {
    if (isset($this->request->query['multiAdd'])) {
      $save = 'saveMany';
      $data = $this->request->data;
    } else {
     $save = 'save';
     $data = $this->request->data['PayrollRecordSub'][0];
    }

     if ($this->PayrollRecordSub->$save($data)) {
        $response = array (
          'ok'  => true,
          'msg' => 'PayrollRecordSub has been save',
          'data' => $data
        );
      } else {
        $response = array(
          'ok'  => false,
          'msg' => 'PayrollRecordSub cannot be save this time',
          'data' => $data
        );
      }

    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }  

  public function view($id = null) {
    $data = $this->PayrollRecordSub->findById($id);

    $response = array(
      'ok'   => true,
      'data'  => $data,
    );

    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }

  public function delete($id = null) {
    if ($this->PayrollRecordSub->hide($id)) {
      $response = array(
        'ok'  => true,
        'msg' => 'PayrollRecordSub has been deleted.',
        'id' => $id
      );
    } else {
      $response = array(
        'ok'  => false,
        'msg' => 'PayrollRecordSub cannot deleted this time.'
      );
    }

    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }
  

}