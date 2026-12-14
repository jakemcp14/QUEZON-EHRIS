<?php
class AcceptanceAndInspectionReport extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $hasMany = array (

    'AcceptanceAndInspectionReportSub'=> array (

      'foreignKey' => 'air_id'

      ),
  
  );

  public function getAllReceive($conditions=array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "

      SELECT

        AcceptanceAndInspectionReport.*

      FROM

        acceptance_and_inspection_reports as AcceptanceAndInspectionReport LEFT JOIN

        acceptance_and_inspection_report_subs as AcceptanceAndInspectionReportSub ON AcceptanceAndInspectionReportSub.air_id = AcceptanceAndInspectionReport.id 

      WHERE

        AcceptanceAndInspectionReport.visible = true AND

        AcceptanceAndInspectionReportSub.visible = true $date AND

        (

          AcceptanceAndInspectionReport.air_no        LIKE '%$search%' OR

          AcceptanceAndInspectionReport.po_no        LIKE '%$search%' OR

          AcceptanceAndInspectionReportSub.item_name LIKE '%$search%' OR

          AcceptanceAndInspectionReportSub.um        LIKE '%$search%'

        )

      GROUP BY 

        AcceptanceAndInspectionReport.id

      ORDER BY

        AcceptanceAndInspectionReport.air_no DESC
 
    ";

  }

  public function countAllReceive($conditions=array()) {

    $search = @$conditions['search'];

    return "SELECT count(*) as total FROM(

      SELECT

        AcceptanceAndInspectionReport.id

      FROM

        acceptance_and_inspection_reports as AcceptanceAndInspectionReport LEFT JOIN

        acceptance_and_inspection_report_subs as AcceptanceAndInspectionReportSub ON AcceptanceAndInspectionReportSub.air_id = AcceptanceAndInspectionReport.id 

      WHERE

        AcceptanceAndInspectionReport.visible = true AND

        AcceptanceAndInspectionReportSub.visible = true AND

        (

          AcceptanceAndInspectionReport.air_no        LIKE '%$search%' OR

          AcceptanceAndInspectionReport.po_no        LIKE '%$search%' OR

          AcceptanceAndInspectionReportSub.item_name LIKE '%$search%' OR

          AcceptanceAndInspectionReportSub.um        LIKE '%$search%'

        )

      GROUP BY 

        AcceptanceAndInspectionReport.id
        
    ) as AcceptanceAndInspectionReport";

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
