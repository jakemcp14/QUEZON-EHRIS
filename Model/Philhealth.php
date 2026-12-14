<?php
class Philhealth extends AppModel {
 
  public $actsAs = array('Containable');
  
  public function get_range($rate=0) {

    $rate = floatval($rate);
    $share = 0;

    $phil = $this->find('first', array(
      'conditions' => array(
        'Philhealth.visible' => 1,
        'Philhealth.salaryRange1 <=' => $rate,
        'Philhealth.salaryRange2 >=' => $rate,
      ),
      'order' => array('Philhealth.salaryRange1 DESC'),
      'recursive' => -1
    ));

    if (empty($phil) || empty($phil['Philhealth'])) {
      return 0;
    }

    $philData = $phil['Philhealth'];

    if (!empty($philData['employeeShare'])) {
      $share = ((float)($philData['employeeShare'])) / 2;
    } else {
      $share = (($rate * (float)($philData['salaryBase'])) / 100) / 2;
    }

    return $share;

  }    

  public function getAllPhilhealth($conditions=array()){

   
    $date = isset($conditions['date']) ? $conditions['date']: '';

    $search = isset($conditions['search']) ? $conditions['search']: '';

    return "SELECT

        Philhealth.*

      FROM

        philhealths as Philhealth

      WHERE

        Philhealth.visible = true 
        
    ";

  }

  public function countAllPhilhealth($conditions = array()) {

    $date = isset($conditions['date']) ? $conditions['date']: '';

    $search = isset($conditions['search']) ? $conditions['search']: '';

    return "SELECT

        count(*) as total

       FROM

        philhealths as Philhealth

      WHERE

        Philhealth.visible = true 

      ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPhilhealth($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPhilhealth($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }
}