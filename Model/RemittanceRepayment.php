<?php

class RemittanceRepayment extends AppModel {

  public $actsAs = array('Containable');

  public function getAllRemittanceRepayment($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        RemittanceRepayment.*

      FROM

        remittance_repayments as RemittanceRepayment

      WHERE

        RemittanceRepayment.visible = true $condition AND

        (

        RemittanceRepayment.ref_no LIKE '%$search%' OR

        RemittanceRepayment.employee_name LIKE '%$search%' OR

        RemittanceRepayment.employee_number LIKE '%$search%'

        )

      ORDER BY

        RemittanceRepayment.ref_no ASC

    ";

  }

  public function countAllRemittanceRepayment($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        remittance_repayments as RemittanceRepayment

      WHERE

        RemittanceRepayment.visible = true $condition AND

        (

        RemittanceRepayment.ref_no LIKE '%$search%' OR

        RemittanceRepayment.employee_name LIKE '%$search%' OR

        RemittanceRepayment.employee_number LIKE '%$search%'

        )

      ORDER BY

        RemittanceRepayment.ref_no ASC

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllRemittanceRepayment($extra['extra']['conditions']);

  

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllRemittanceRepayment($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}