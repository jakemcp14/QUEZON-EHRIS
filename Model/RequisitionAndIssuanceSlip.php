<?php
class RequisitionAndIssuanceSlip extends AppModel {

 public $recursive = -1;

  public $actsAs = array('Containable');

  public function getAllIssuance($conditions=array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "

      SELECT

        RequisitionAndIssuanceSlip.*

      FROM

        requisition_and_issuance_slips as RequisitionAndIssuanceSlip LEFT JOIN

        requisition_and_issuance_slip_subs as RequisitionAndIssuanceSlipSub  ON RequisitionAndIssuanceSlipSub.material_issuance_id = RequisitionAndIssuanceSlip.id 

      WHERE

        RequisitionAndIssuanceSlip.visible = true AND

        RequisitionAndIssuanceSlip.visible = true $date AND

        (

          RequisitionAndIssuanceSlip.mif_no       LIKE '%$search%' OR

          RequisitionAndIssuanceSlipSub.item_name LIKE '%$search%' OR

          RequisitionAndIssuanceSlipSub.um        LIKE '%$search%' 


        )

      GROUP BY 

        RequisitionAndIssuanceSlip.id

      ORDER BY

        RequisitionAndIssuanceSlip.mif_no DESC
 
    ";

  }

  public function countAllIssuance($conditions=array()) {

    $search = @$conditions['search'];

    return "SELECT count(*) as total FROM(

      SELECT

        RequisitionAndIssuanceSlip.id

      FROM

        requisition_and_issuance_slips as RequisitionAndIssuanceSlip LEFT JOIN

        requisition_and_issuance_slip_subs as RequisitionAndIssuanceSlipSub  ON RequisitionAndIssuanceSlipSub.material_issuance_id = RequisitionAndIssuanceSlip.id 

      WHERE

        RequisitionAndIssuanceSlip.visible = true AND

        RequisitionAndIssuanceSlip.visible = true AND

        (

          RequisitionAndIssuanceSlip.mif_no       LIKE '%$search%' OR

          RequisitionAndIssuanceSlipSub.item_name LIKE '%$search%' OR

          RequisitionAndIssuanceSlipSub.um        LIKE '%$search%' 

        )
        
      GROUP BY

        RequisitionAndIssuanceSlip.id
        
    ) as RequisitionAndIssuanceSlip";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllIssuance($extra['extra']['conditions']);


    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);



    return $results;

  }


  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllIssuance($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }
}
