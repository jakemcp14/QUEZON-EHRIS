<?php 


class Religion extends AppModel {

    public $actsAs = array('Containable');

    public function getAllReligion($conditions=array()) {

        $search = strtolower(@$conditions['search']);
    
    
        return "
    
                SELECT Religion.* 

                FROM religions as Religion

                WHERE 

                Religion.visible = true AND 

                (

                    Religion.name LIKE '%$search%'
                
                ) 
        ";
    
      }
    
      public function countAllReligion($conditions = array()) {
    
        $search = strtolower(@$conditions['search']);
    
    
        return "
    
          SELECT
    
            count(*) as total
    
          FROM
    
            religions as Religion 
    
          WHERE
    
            Religion.visible = true AND
    
            (
    
              Religion.name LIKE '%$search%'
    
            ) 
    
        ";
    
      }
    
      public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {
    
        $recursive = -1;
    
        $this->useTable = false;
    
        $sql = '';
    
        $sql .= $this->getAllReligion($extra['extra']['conditions']);
    
        $sql .= 'LIMIT ';
    
        $sql .= (($page - 1) * $limit) . ', ' . $limit;
    
        $result = $this->query($sql);
    
        return $result;
    
      }
    
      public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {
    
        $sql = '';
    
        $sql .= $this->countAllReligion($extra['extra']['conditions']);
    
        $this->recursive = $recursive;
    
        $result = $this->query($sql);
    
        return $result[0][0]['total'];
    
      }
    
    }