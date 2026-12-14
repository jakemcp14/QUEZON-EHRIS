<?php
class Department extends AppModel {

	public $recursive = -1;
	public $actsAs = array('Containable');
	
	public function validSave($data) {
    $result = array();

    // transform data
    $data['code'] = slug(@$data['name']);
    $data['name'] = properCase(@$data['name']);
    $data['description'] = strtolower(@$data['description']);

	    $existingConditions = array();
	    $existingConditions['code LIKE'] = strtolower($data['name']);
	    $existingConditions['name LIKE'] = $data['name'];
	    $existingConditions['visible'] = true;
	    
	    if (isset($data['id']))
	      $existingConditions['id !='] = $data['id'];

	    $existing = $this->existing($existingConditions);

	    if ($existing) {
	      $result = array(
	        'ok'  => false,
	        'msg' => 'Department already exists.',
	      );
	      return $result;
	    } else {
	      if ($this->save($data)) {
	        $result = array(
	          'ok'  => true,
	          'msg' => 'Department has been saved.'
	        );
	      }
	      return $result;
	    }    
  }

  public $hasMany = array(
    'CustomerLog' => array(
      'foreignKey' => 'departmentId'
    )
  );

}