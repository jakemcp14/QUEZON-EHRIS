<?php
class PurchaseRequest extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $hasMany = array(

    'PurchaseRequestSub' => array(

      'foreignKey' => 'pr_id'

    ),

  );

  public $belongsTo = array(

    'PlantillaDivision' => array(

      'foreignKey' => 'division_id'

    ),

    'PlantillaSection' => array(

      'foreignKey' => 'section_id'

    )

  );

  public function getAllPurchaseRequest($conditions=array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $department = @$conditions['department'];

    return "

      SELECT

        PurchaseRequest.*

      FROM

        purchase_requests as PurchaseRequest LEFT JOIN

        (

          SELECT

            PurchaseRequestSub.*

          FROM

            purchase_request_subs as PurchaseRequestSub

          WHERE

            PurchaseRequestSub.visible = 1

          GROUP BY

            PurchaseRequestSub.pr_id

        ) AS PurchaseRequestSub  ON PurchaseRequestSub.pr_id = PurchaseRequest.id

      WHERE

        PurchaseRequest.visible = true $date $department AND

        (

          PurchaseRequest.doc_code     LIKE '%$search%' OR

          PurchaseRequest.revision_no  LIKE '%$search%' OR

          PurchaseRequest.purpose      LIKE '%$search%' OR

          PurchaseRequest.pr_no        LIKE '%$search%' OR

          PurchaseRequestSub.item_name LIKE '%$search%' OR

          PurchaseRequestSub.item_no   LIKE '%$search%' 

        )

      GROUP BY 

        PurchaseRequest.id

      ORDER BY

        PurchaseRequest.pr_no DESC
        
    ";

  }

  public function countAllPurchaseRequest($conditions=array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $department = @$conditions['department'];

    return "SELECT count(*) as total FROM(

      SELECT
     
        PurchaseRequest.id

      FROM

        purchase_requests as PurchaseRequest LEFT JOIN

        (

          SELECT

            PurchaseRequestSub.*

          FROM

            purchase_request_subs as PurchaseRequestSub

          WHERE

            PurchaseRequestSub.visible = 1

          GROUP BY

            PurchaseRequestSub.pr_id

        ) AS PurchaseRequestSub  ON PurchaseRequestSub.pr_id = PurchaseRequest.id

      WHERE

        PurchaseRequest.visible = true $date $department AND

        (

          PurchaseRequest.doc_code     LIKE '%$search%' OR

          PurchaseRequest.revision_no  LIKE '%$search%' OR

          PurchaseRequest.purpose      LIKE '%$search%' OR

          PurchaseRequest.pr_no        LIKE '%$search%' OR

          PurchaseRequestSub.item_name LIKE '%$search%' OR

          PurchaseRequestSub.item_no   LIKE '%$search%' 

        )
        
      GROUP BY 

        PurchaseRequest.id
        
    ) as PurchaseRequest";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPurchaseRequest($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPurchaseRequest($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}
