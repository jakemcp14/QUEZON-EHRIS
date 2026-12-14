<?php
class GovernmentService extends AppModel {
 
  public $actsAs = array('Containable');
  
  public function get_range($rate=0) {

    $rate = floatval($rate);
    $share = 0;

    $gsis = $this->find('first', array(
      'conditions' => array(
        'GovernmentService.visible' => 1,
        'GovernmentService.salaryRange1 <=' => $rate,
        'GovernmentService.salaryRange2 >=' => $rate,
      ),
      'order' => array('GovernmentService.salaryRange1 DESC'),
      'recursive' => -1
    ));

    if (empty($gsis) || empty($gsis['GovernmentService'])) {
      return 0;
    }

    $gs = $gsis['GovernmentService'];
    $share = (($rate * (float)($gs['salaryBase'])) / 100);

    return $share;

  }    

  public function getAllGsis($conditions=array()){

    
    $date = isset($conditions['date']) ? $conditions['date']: '';

    $search = isset($conditions['search']) ? $conditions['search']: '';

    return "SELECT

        GovernmentService.*

      FROM

        government_services as GovernmentService

      WHERE

        GovernmentService.visible = true 
        
    ";

  }

  public function countAllGsis($conditions = array()) {

    
    $date = isset($conditions['date']) ? $conditions['date']: '';

    $search = isset($conditions['search']) ? $conditions['search']: '';

    return "SELECT

        count(*) as total

       FROM

        government_services as GovernmentService

      WHERE

        GovernmentService.visible = true 

      ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllGsis($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllGsis($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }
}