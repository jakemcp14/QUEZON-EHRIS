<?php

class RegisterController extends AppController {

	public $layout = null;
  
  public $uses = array(
    
    'Register'

  );
  
  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

    $this->Auth->allow('add');

  }

  public function index(){}

  public function add(){

  	$main = $this->request->data;

    $main['roleId'] = 14;

    $main['verified'] = 1;

    $save = $this->User->validSave($main);

    if($save['ok']){

      $response = $save;

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Register', 'Add',''); 

    }else{

      $response = $save;

    }
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

}