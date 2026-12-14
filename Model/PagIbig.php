<?php
class PagIbig extends AppModel {
 
  public $actsAs = array('Containable');
  
  public function get_range($rate=0) {

    $rate = floatval($rate);
    $share = 0;

    $pagibig = $this->find('first', array(
      'conditions' => array(
        'PagIbig.visible' => 1,
        'PagIbig.salaryRange1 <=' => $rate,
        'PagIbig.salaryRange2 >=' => $rate,
      ),
      'order' => array('PagIbig.salaryRange1 DESC'),
      'recursive' => -1
    ));

    if (empty($pagibig) || empty($pagibig['PagIbig'])) {
      return 0;
    }

    $pag = $pagibig['PagIbig'];
    $share = (($rate * (float)($pag['salaryBase'])) / 100);

    return $share / 2;

  }    

  public function getAllPagibig($conditions=array()){

   
    $date = isset($conditions['date']) ? $conditions['date']: '';

    $search = isset($conditions['search']) ? $conditions['search']: '';

    return "SELECT

        PagIbig.*

      FROM

        pag_ibigs as PagIbig

      WHERE

        PagIbig.visible = true 
        
    ";

  }

  public function countAllPagibig($conditions = array()) {

    
    $date = isset($conditions['date']) ? $conditions['date']: '';

    $search = isset($conditions['search']) ? $conditions['search']: '';

    return "SELECT

        count(*) as total

       FROM

        pag_ibigs as PagIbig

      WHERE

        PagIbig.visible = true 

      ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPagibig($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPagibig($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }
}