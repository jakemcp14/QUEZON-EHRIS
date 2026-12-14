<?php

App::uses('CakeEmail', 'Network/Email');

class RetrievePasswordController extends AppController {

	public $layout = null;
  
  public $uses = array(
    
    'User',

    'Employee'

  );
  
  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

    $this->Auth->allow('add');

  }

  public function index(){}

  public function add(){

  	$main = $this->request->data;
    
    $user = $this->User->find('first',array(

      'conditions' => array(

        'User.verified' => true,

        'User.visible'  => true,

        'User.active'   => true,

        'User.tmp_password' => $main['tmp_password']

      )

    ));

    if(!empty($user)){

      $user['User']['edit'] = true;

      $user['User']['password'] = $main['password'];

      $save = $this->User->validSave($user['User']);

      $response = array(

        'ok' => true,

        'msg' => 'New password has been successfully saved.'

      );

    }else{

      $response = array(

        'ok' => false,

        'msg' => 'Temporary password is incorrect.'

      );

    }
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

}