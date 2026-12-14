<?php
App::uses('AppModel', 'Model');
class CollectionSub extends AppModel {

  public $recursive = -1;
  public $actsAs = array('Containable');
  
  public $belongsTo = array(
    'Collection',
    'Account'
  );
}
