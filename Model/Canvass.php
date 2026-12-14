<?php
class Canvass extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $hasMany = array (

    'CanvassSub'=> array (

      'foreignKey' => 'canvass_id'

    ),  

	);

  public $belongsTo = array (

    'Supplier'=> array (

      'foreignKey' => 'supplier_id'

    ),  

    'PurchaseRequest'=> array (

      'foreignKey' => 'pr_id'

    ),  

  );

  public function getTotal($conditions=array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $data = $this->query("

      SELECT

        IFNULL(SUM(CanvassSub.sub_total),0) as sub_total

      FROM

        canvasses as Canvass LEFT JOIN

        (

          SELECT 

            CanvassSub.*,

            IFNULL(CanvassSub.total_price,0) as sub_total

          FROM

            canvass_subs as CanvassSub

          WHERE

            CanvassSub.visible = true

        ) AS CanvassSub  ON CanvassSub.Canvass_id = Canvass.id

      WHERE

        Canvass.visible = true $date AND

        (

          Canvass.canvass_no LIKE          '%$search%' OR

          Canvass.pr_no LIKE          '%$search%' OR

          Canvass.supplier_name LIKE   '%$search%' OR

          CanvassSub.item_name LIKE    '%$search%'

        )
        
    ");

    return $data;

  }

  public function getAllCanvass($conditions=array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "SELECT

       Canvass.*

      FROM

        canvasses as Canvass LEFT JOIN

        (

          SELECT 

            CanvassSub.*

          FROM

            canvass_subs as CanvassSub

          WHERE

            CanvassSub.visible = true

        ) AS CanvassSub  ON CanvassSub.Canvass_id = Canvass.id

      WHERE

        Canvass.visible = true $date AND

        (

          Canvass.canvass_no LIKE          '%$search%' OR

          Canvass.pr_no LIKE          '%$search%' OR

          Canvass.supplier_name LIKE   '%$search%' OR

          CanvassSub.item_name LIKE    '%$search%'

        )

      GROUP BY 

        Canvass.id

      ORDER BY

        Canvass.canvass_no DESC
        
    ";

  }

  public function countAllCanvass($conditions=array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "SELECT

       count(*) as total

      FROM

        canvasses as Canvass LEFT JOIN

        (

          SELECT 

            CanvassSub.*

          FROM

            canvass_subs as CanvassSub

          WHERE

            CanvassSub.visible = true

        ) AS CanvassSub  ON CanvassSub.Canvass_id = Canvass.id

      WHERE
      
        Canvass.visible = true $date AND

        (

          Canvass.canvass_no LIKE     '%$search%' OR

          Canvass.pr_no LIKE          '%$search%' OR

          Canvass.supplier_name LIKE  '%$search%' OR

          CanvassSub.item_name LIKE   '%$search%'

        )
        
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCanvass($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCanvass($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }
  
}
