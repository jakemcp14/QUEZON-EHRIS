<?php
class Reward extends AppModel {

  public $actsAs = array('Containable');

  public function validSave($data){

    $result = array();

    // transform data

    $data['reference']       = properCase(@$data['reference']);

    $existingConditions      = array();

    $existingConditions['reference'] = $data['reference'];

    $existingConditions['visible'] = true;

    if (isset($data['id']))

      $existingConditions['id !='] = $data['id'];

    $existing = $this->existing($existingConditions);

    if ($existing) {

      $result = array(

        'ok'  => false,

        'msg' => 'Reference already exists.'

      );

    } else {

      if ($this->save($data)) {

        $result = array(

          'ok'  => true,

          'msg' => 'Reference has been saved.'

        );

      }

    }

    return $result;

  }

  public function getAllRewards($conditions=array()) {

    $condition = @$conditions['condition'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        Reward.*, Employee.*

      FROM

        rewards as Reward LEFT join

        employees as Employee ON Employee.id = Reward.employeesId

      WHERE

        Reward.visible = true $condition AND

       (Reward.reference LIKE '%$search%' OR

        Reward.type LIKE '%$search%' OR

        Reward.location LIKE '%$search%' OR

        Reward.employee_name LIKE '%$search%' OR

        Reward.remarks LIKE '%$search%')

      ORDER BY

        Reward.reference ASC
    ";

  }

  public function countAllRewards($conditions=array()) {

    $condition = @$conditions['condition'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

         rewards as Reward LEFT join

        employees as Employee ON Employee.id = Reward.employeesId

      WHERE

        Reward.visible = true $condition AND

       (Reward.reference LIKE '%$search%' OR

        Reward.type LIKE '%$search%' OR

        Reward.location LIKE '%$search%' OR

        Reward.employee_name LIKE '%$search%' OR

        Reward.remarks LIKE '%$search%')

        ORDER BY

        Reward.reference ASC
        
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllRewards($extra['extra']['conditions']);
   
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllRewards($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}