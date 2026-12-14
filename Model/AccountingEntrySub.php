<?php

App::uses('AppModel', 'Model');

class AccountingEntrySub extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');


  public $belongsTo = array(

    'AccountingEntry',

    'Account' 

  );

}

