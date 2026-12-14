<?php

class ContractService extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'ContractServiceImage' => array(

      'foreignKey' => 'contract_service_id'

    ),

  );

  public function getAllContractService($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT

        ContractService.*

      FROM

        contract_services as ContractService LEFT JOIN 

        employees as Employee ON Employee.id = ContractService.employee_id

      WHERE

        ContractService.visible = true $date $office_id $position_id AND

        (

          ContractService.ref_no LIKE '%$search%' OR

          ContractService.employee_name LIKE '%$search%' OR

          ContractService.position_name LIKE '%$search%'

        )

      ORDER BY

        ContractService.ref_no DESC

    ";

  }

  public function countAllContractService($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT

        count(*) as total

      FROM

        contract_services as ContractService LEFT JOIN 

        employees as Employee ON Employee.id = ContractService.employee_id

      WHERE

        ContractService.visible = true $date $office_id $position_id AND

        (

          ContractService.ref_no LIKE '%$search%' OR

          ContractService.employee_name LIKE '%$search%' OR

          ContractService.position_name LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllContractService($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllContractService($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}