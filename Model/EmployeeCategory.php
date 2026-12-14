<?php
class EmployeeCategory extends AppModel {

  public $hasMany = array(
    'Member' => array(
      'foreignKey' => 'employeeCategoryId'
    ),
  );

  public $belongsTo = array(
    'Department' => array(
      'foreignKey' => 'departmentId'
    )
  );

  public function validSave($data) {
  $result = array();

  // transform data
  $data['name']  = properCase(@$data['name']);

  // validate name
  if (validate($data['name'])) {
    $result = array(
      'ok'  => false,
      'msg' => 'Category name is required.'
    );

  } else {
    $existingConditions = array();
    $existingConditions['name LIKE'] = $data['name'];
    $existingConditions['visible']   = true;

    if (isset($data['id']))
      $existingConditions['id !='] = $data['id'];

    $existing = $this->existing($existingConditions);

    if ($existing) {
      $result = array(
        'ok'  => false,
        'msg' => 'Category already exists.'
      );
    } else {
      if ($this->save($data)) {
        $result = array(
          'ok'  => true,
          'msg' => 'Category has been saved.'
        );
      }
    }
  }

  return $result;
  }
}