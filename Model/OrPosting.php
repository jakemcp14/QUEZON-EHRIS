<?php
App::uses('AppModel', 'Model');

class OrPosting extends AppModel {

  public function getAllOr($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        OrPosting.*

      FROM

        or_postings as OrPosting

      WHERE

        OrPosting.visible = true AND

        (

          OrPosting.code       LIKE '%$search%' OR

          OrPosting.or_number LIKE  '%$search%' OR

          OrPosting.payroll_code LIKE  '%$search%' 

        )

      ORDER BY 

        OrPosting.code DESC
        
    ";

  }

  public function countAllOr($conditions = array()) {

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

      FROM

        or_postings as OrPosting

      WHERE

        OrPosting.visible = true AND 

        (

          OrPosting.code       LIKE '%$search%' OR

          OrPosting.or_number LIKE  '%$search%' OR

          OrPosting.payroll_code LIKE  '%$search%' 

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllOr($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllOr($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }
  
}

?>