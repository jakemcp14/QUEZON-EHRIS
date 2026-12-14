<?php

App::uses('CakeEmail', 'Network/Email');

class PrivacyPolicyController extends AppController {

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
  

}