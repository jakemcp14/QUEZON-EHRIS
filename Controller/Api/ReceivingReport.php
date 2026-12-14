<?php
class ReceivingReport extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $hasMany = array (

    'ReceivingReportSub'=> array (

      'foreignKey' => 'rr_id'

      ),
  
  );

  public function generateCode(){

    $year = date('y');

    $month = date('m');

    $y = date('Y');

    $tmp = $this->find('count',array(

      'conditions' => array(

        'YEAR(ReceivingReport.created)' => $y

      )

    ));

    return 'RR'.$year.''. str_pad($tmp + 1, 6, "0", STR_PAD_LEFT);
  }

  public function getAllReceive($conditions=array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "

      SELECT

        ReceivingReport.*

      FROM

        receiving_reports as ReceivingReport LEFT JOIN

        receiving_report_subs as ReceivingReportSub  ON ReceivingReportSub.rr_id = ReceivingReport.id 

      WHERE

        ReceivingReport.visible = true AND

        ReceivingReportSub.visible = true $date AND

        (

          ReceivingReport.rr_no        LIKE '%$search%' OR

          ReceivingReport.po_no        LIKE '%$search%' OR

          ReceivingReportSub.item_name LIKE '%$search%' OR

          ReceivingReportSub.um        LIKE '%$search%'

        )

      GROUP BY 

        ReceivingReport.id

      ORDER BY

        ReceivingReport.rr_no DESC
 
    ";

  }

  public function countAllReceive($conditions=array()) {

    $search = @$conditions['search'];

    return "SELECT count(*) as total FROM(

      SELECT

        ReceivingReport.id

      FROM

        receiving_reports as ReceivingReport LEFT JOIN

        receiving_report_subs as ReceivingReportSub  ON ReceivingReportSub.rr_id = ReceivingReport.id 

      WHERE

        ReceivingReport.visible = true AND

        ReceivingReportSub.visible = true AND

        (

          ReceivingReport.rr_no        LIKE '%$search%' OR

          ReceivingReport.po_no        LIKE '%$search%' OR

          ReceivingReportSub.item_name LIKE '%$search%' OR

          ReceivingReportSub.um        LIKE '%$search%'

        )

      GROUP BY 

        ReceivingReport.id
        
    ) as ReceivingReport";

  }


    public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;



    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllReceive($extra['extra']['conditions']);



    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);



    return $results;

  }



  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllReceive($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);



    return $results[0][0]['total'];

  }
}
