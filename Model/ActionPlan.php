<?php
App::uses('AppModel', 'Model');
class ActionPlan extends AppModel
{

    public $recursive = -1;
    public $actsAs = array('Containable');



    public function get($id = null, $code = null)
    {
        $data = $this->find('first', array('conditions' => array('Account.id' => $id)));

        return @$data['Account'][$code];
    }

    public function getAllActionPlan($conditions = array())
    {

        $search = strtolower(@$conditions['search']);

        return "

      SELECT

        ActionPlan.*

      FROM

        action_plans as ActionPlan 

      WHERE

        ActionPlan.visible = true AND

        (

          ActionPlan.code LIKE '%$search%' 

        
        )

      ORDER BY

        ActionPlan.id DESC

    ";
    }

    public function countAllActionPlan($conditions = array())
    {

        $search = strtolower(@$conditions['search']);

        return "

      SELECT

        count(*) as total

      FROM

        action_plans as ActionPlan 

      WHERE
      
       ActionPlan.visible = true AND
        (
                ActionPlan.code LIKE '%$search%' 


        )

    ";
    }

    public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array())
    {

        $recursive = -1;

        $this->useTable = false;

        $sql = '';

        $sql .= $this->getAllActionPlan($extra['extra']['conditions']);

        $sql .= 'LIMIT ';

        $sql .= (($page - 1) * $limit) . ', ' . $limit;

        $result = $this->query($sql);

        return $result;
    }

    public function paginateCount($conditions = null, $recursive = 0, $extra = array())
    {

        $sql = '';

        $sql .= $this->countAllActionPlan($extra['extra']['conditions']);

        $this->recursive = $recursive;

        $result = $this->query($sql);

        return $result[0][0]['total'];
    }
}
