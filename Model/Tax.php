<?php
class Tax extends AppModel {
 
  public $actsAs = array('Containable');
  
  public $hasMany = array(

    'TaxSub' => array(

      'foreignKey' => 'tax_id',

    ),

  );

  public function get_range($rate=0) {

    $tax = $this->find('all',array(

      'contain' => array(

        'TaxSub' => array(

          'conditions' => array(

            'TaxSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Tax.visible' => 1,

        'Tax.type' => 'MONTHLY'

      )

    ));

    // Philhealth from database

    $share = 0;
    
    if(!empty($tax)){

      foreach($tax as $i => $dat){

        $tmp = $dat['TaxSub'];

          if(!empty($dat['TaxSub'])){

          foreach ($dat['TaxSub'] as $key => $value) {

            if ((float)($rate) >= (float)($value['range_from']) && (float)($rate) <= (float)($value['range_to'])) {

              $share = $value['tax'];

              if($value['percent'] > 0){

                $excess = (float)($rate) - (float)($value['range_from']);
                
                if($excess > 0){

                  $share += ((float)($excess) * $value['percent'])/ 100;

                }

              }

            } 

          }

        }

      }

    }

    return round($share,2);

  }    

  public function getAllTax($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        Tax.*

      FROM

        taxes as Tax

      WHERE

        Tax.visible = true 
        
    ";

  }

  public function countAllTax($conditions = array()) {

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        taxes as Tax

      WHERE

        Tax.visible = true 

      ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllTax($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllTax($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }
}