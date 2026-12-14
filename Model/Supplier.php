<?php

class Supplier extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $hasMany = array(

    'SupplierImage' => array(

      'foreignKey' => 'supplier_id'

    ),

  );

  public function getAllSupplier($conditions=array()){

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $business_category = @$conditions['business_category'];

    $business_type = @$conditions['business_type'];

    $status = @$conditions['status'];

    return "

      SELECT

        Supplier.*


      FROM

        suppliers as Supplier

      WHERE

        Supplier.visible = true $date $business_category $business_type $status AND

        (

          Supplier.supplier_no LIKE  '%$search%' OR

          Supplier.supplier_name LIKE  '%$search%' OR

          Supplier.contact_person LIKE  '%$search%' OR

          Supplier.contact_number LIKE  '%$search%' OR

          Supplier.address LIKE  '%$search%' OR

          Supplier.email LIKE  '%$search%' OR

          Supplier.business_category  LIKE  '%$search%' OR

          Supplier.faxNo LIKE  '%$search%' OR

          Supplier.business_registration LIKE  '%$search%' OR

          Supplier.status LIKE  '%$search%'

        )

      ORDER BY 

        Supplier.supplier_no DESC
        
    ";

  }

  public function countAllSupplier($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $business_category = @$conditions['business_category'];

    $business_type = @$conditions['business_type'];

    $status = @$conditions['status'];

    return "SELECT

        count(*) as total

      FROM

        suppliers as Supplier

      WHERE

        Supplier.visible = true $date $business_category $business_type $status AND

        (

          Supplier.supplier_no LIKE  '%$search%' OR

          Supplier.supplier_name LIKE  '%$search%' OR

          Supplier.contact_person LIKE  '%$search%' OR

          Supplier.contact_number LIKE  '%$search%' OR

          Supplier.address LIKE  '%$search%' OR

          Supplier.email LIKE  '%$search%' OR

          Supplier.business_category  LIKE  '%$search%' OR

          Supplier.faxNo LIKE  '%$search%' OR

          Supplier.business_registration LIKE  '%$search%' OR

          Supplier.status LIKE  '%$search%'

        )
    
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllSupplier($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllSupplier($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}