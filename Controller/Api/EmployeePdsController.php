<?php
class EmployeePdsController extends AppController {

  public function beforeFilter() {
    parent::beforeFilter();
    $this->RequestHandler->ext = 'json';
  }

  public function edit($id = null) {

     if ($this->EmployeePds->save($this->request->data['EmployeePds'])) {
      $response = array(
        'ok'  => true,
        // 'msg' => 'EmployeePosition has been saved.'
      );
    } else {
      $response = array(
        'ok'  => true,
        // 'msg' => 'EmployeePosition cannot be save this time.'
      );
    }

    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }
  
}
