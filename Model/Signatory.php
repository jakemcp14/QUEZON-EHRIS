<?php

class Signatory extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'validate_id'

    ),

    'EmployeeCertify' => array(

      'className' => 'Employee',

      'foreignKey' => 'certify_id'

    ),

    'EmployeeGuarantee' => array(

      'className' => 'Employee',

      'foreignKey' => 'guarantee_id'

    ),

    'EmployeeConfirm' => array(

      'className' => 'Employee',

      'foreignKey' => 'confirm_id'

    )

  );

  public function getAll($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        Signatory.*

      FROM

        signatories as Signatory

      WHERE

        Signatory.visible = true  AND

        (

          Signatory.module       LIKE  '%$search%'

        )

      ORDER BY 

        Signatory.id ASC
        
    ";

  }

  public function countAll($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        signatories as Signatory

      WHERE

        Signatory.visible = true  AND

        (

          Signatory.module       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAll($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAll($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}