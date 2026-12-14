<?php
App::uses('AppModel', 'Model');
class Retro extends AppModel {

	public $recursive = -1;
	public $actsAs = array('Containable');
	

    public function getAllRetro($conditions=array()) {

        $search = strtolower(@$conditions['search']);
    
        return "
    
          SELECT
    
            Retro.*,

            Employee.*,

            PlantillaPosition.*

    
          FROM
    
            retros as Retro LEFT JOIN

            employees as Employee  ON Retro.employee_id = Employee.id LEFT JOIN

            plantilla_positions as PlantillaPosition  ON PlantillaPosition.id = Employee.PlantillaPositionId 

           
    
          WHERE
    
            Retro.visible = true AND
    
            (

              Employee.id LIKE  '%$search%' OR

              Retro.id LIKE '%$search%'
    
    
            )
    
          ORDER BY
    
            Retro.id DESC
    
        ";
    
      }
    
    public function countAllRetro($conditions = array()) {
    
        $search = strtolower(@$conditions['search']);
    
        return "
    
          SELECT
    
            count(*) as total
    
          FROM
    
            retros as Retro LEFT JOIN

            employees as Employee  ON Retro.employee_id = Employee.id

    
          WHERE
    
            Retro.visible = true AND
    
            (

              Employee.id LIKE  '%$search%' OR

              Retro.id LIKE '%$search%'
    
    
            )
    
        ";
    
    }
    
    public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {
    
        $recursive = -1;
    
        $this->useTable = false;
    
        $sql = '';
    
        $sql .= $this->getAllRetro($extra['extra']['conditions']);
    
        $sql .= 'LIMIT ';
    
        $sql .= (($page - 1) * $limit) . ', ' . $limit;
    
        $result = $this->query($sql);
    
        return $result;
    
      }
    
    public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {
    
        $sql = '';
    
        $sql .= $this->countAllRetro($extra['extra']['conditions']);
    
        $this->recursive = $recursive;
    
        $result = $this->query($sql);
    
        return $result[0][0]['total'];
    
      }



}

?>