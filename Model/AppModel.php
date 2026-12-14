<?php

App::uses('Branch', 'Model');

class AppModel extends Model {



  public $recursive = -1;

  public $actsAs = array('Containable');



  public function truncate() {

    $table = $this->useTable;

    if ($this->query("TRUNCATE $table"))

      return true;

    else

      return false;

  }



  public function show ($id = null) {

    $this->id = $id;

    if ($this->save(array('visible' => true)))

      $result = true;

    else

      $result = false;

    

    return $result;

  }

  

  public function hide ($id = null) {

    $this->id = $id;

    if ($this->save(array('visible' => false)))

      $result = true;

    else

      $result = false;

    

    return $result;

  }

  

  public function hideAll ($ids = array()) {

    foreach($ids as $i=>$val) {$ids[$i]['visible']=false;}

    if ($this->saveMany($ids))

      $result = true;

    else

      $result = false;

    

    return $result;

  }

  

  public function update_All ($conditions=array()) {

    // $this->id = $id

    if ($this->updateAll(array($this->alias.'.visible'=>false),$conditions))

      $result = true;

    else

      $result = false;

    

    return $result;

  }

  

  public function existing($arr = array()) {

    $res = false; $this->recursive = -1; $data = $this->find('all', array('conditions'=>$arr));

    if(count($data) > 0) { $res = true; } else { $res = false; } return $res;

  }



  public function visible($id = null, $value = true){

    $result = false; $this->id = $id;

    if ($this->save(array('visible'=>$value))){ $result = true; } else { $result = false; }

    return $result;

  }

  

  public function generateCode(){

    $count = $this->find('count');

    return 'AN-' . str_pad($count + 1, 7, "0", STR_PAD_LEFT);

  }



  // public function beforeSave($options = array()) {

  //   if (isset($this->_schema['branchId'])) {

  //     $this->data[$this->alias]['branchId'] = AuthComponent::user('branchId');

  //   }

  //   return true;

  // }  

  

  public $inserted_ids = array();

  

  public function afterSave($created,$options=array()) {

    if($created) {

        $this->inserted_ids[] = $this->getLastInsertId();

    }

    return true;

  }



  // public function beforeFind($options = array()) {

  //   if (isset($this->_schema['branchId']) && $this->alias !== 'User') {

  //     $defaultConditions = array($this->alias.'.branchId' => AuthComponent::user('branchId'));



  //     if (is_array($options['conditions'])) $options['conditions'] = array_merge($options['conditions'],$defaultConditions);

  //     else $options['conditions'] = $defaultConditions;

  //   }



  //   if (isset($this->_schema['visible'])) {

  //     $defaultConditions = array($this->alias.'.visible' => true);



  //     if (is_array($options['conditions'])) $options['conditions'] = array_merge($options['conditions'],$defaultConditions);

  //     else $options['conditions'] = $defaultConditions;

  //   }    



  //   return $options;

  // }

  



}