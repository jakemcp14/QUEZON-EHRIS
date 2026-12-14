<?php

class ActionPlansController extends AppController
{

    public function beforeFilter()
    {

        parent::beforeFilter();

        $this->RequestHandler->ext = 'json';
    }

    public $uses = array(

        'ActionPlan',


    );

    public function index()
    {

        $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

            $conditions = array();

            $conditionsPrint = '';

            $conditions['search'] = '';

            if (isset($this->request->query['search'])) {

                $search = $this->request->query['search'];

                $search = strtolower($search);

                $conditions['search'] = $search;

                $conditionsPrint .= '&search=' . $search;
            }

            $conditions['date'] = '';

            if (isset($this->request->query['date'])) {

                $search_date = $this->request->query['date'];

                $conditions['date'] = " AND DATE(ActionPlan.date) = '$search_date'";

                $dates['date'] = $search_date;

                $conditionsPrint .= '&date=' . $search_date;
            }

            //advance search

            if (isset($this->request->query['startDate'])) {

                $start = $this->request->query['startDate'];

                $end = $this->request->query['endDate'];

                $conditions['date'] = " AND DATE(ActionPlan.date) >= '$start' AND DATE(CalendarActivity.date) <= '$end'";

                $dates['startDate'] = $start;

                $dates['endDate']   = $end;

                $conditionsPrint .= '&startDate=' . $start . '&endDate=' . $end;
            }

        $this->paginate = array('ActionPlan' => array(

            'limit'   => 25,

            'page'    => $page,

            'extra'   => array('conditions' => $conditions),

        ));

        $tmpData = $this->paginate('ActionPlan');

        $dataAll = array();

        if (!empty($tmpData)) {

            foreach ($tmpData as $data) {

                $tmp = $data['ActionPlan'];

                $dataAll[] = array(

                    'id'            => $tmp['id'],

                    'code'          => $tmp['code'],

                    'employee_name'         => @$tmp['employee_name'],

                    'intervention_attended'         => @$tmp['intervention_attended'],

                    'period'        => fdate($tmp['date_from'], 'm/d/Y') . ' - ' . fdate($tmp['date_to'], 'm/d/Y'),

                    'date'          => fdate($tmp['date_attended'], 'm/d/Y'),


                );
            }
        }

        $response = array(

            'ok' => true,

            'msg' => 'index',

            'data' => @$dataAll,

            'conditionsPrint' => $conditionsPrint,

            'paginator' => $this->request->params['paging']['ActionPlan']

        );

        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }

    public function add()
    {

        $main = $this->request->data['ActionPlan'];


        $main['date_attended'] = isset($main['date_attended']) ? date('Y-m-d', strtotime($main['date_attended'])) : null;

        $main['date_from'] = isset($main['date_from']) ? date('Y-m-d', strtotime($main['date_from'])) : null;

        $main['date_to'] = isset($main['date_to']) ? date('Y-m-d', strtotime($main['date_to'])) : null;

        if ($this->ActionPlan->save($main)) {

            //   $id = $this->CalendarActivity->getLastInsertId();

            //   if(!empty($sub)){

            //     foreach ($sub as $key => $value) {

            //       $sub[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

            //       $sub[$key]['activity_id'] = $id;

            //     }

            // $this->CalendarActivitySub->savemany($sub);

            //   }

            $response = array(

                'ok'   => true,

                'msg'  => 'Learning Action Plan has beed successfully saved.',

                'data' => $this->request->data,

            );
        } else {

            $response = array(

                'ok'   => false,

                'msg'  => 'Learning Action Plan cannot be save this time.',

                'data' => $this->request->data,

            );
        }

        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }

    public function view($id = null)
    {

        $data = $this->ActionPlan->find('first', array(


            'conditions' => array(

                'ActionPlan.id' => $id,

                'ActionPlan.visible' => true,

            )

        ));



        $data['ActionPlan']['date_attended'] = !is_null($data['ActionPlan']['date_attended']) ? date('m/d/Y', strtotime($data['ActionPlan']['date_attended'])) : null;

        $data['ActionPlan']['date_from'] = !is_null($data['ActionPlan']['date_from']) ? date('m/d/Y', strtotime($data['ActionPlan']['date_from'])) : null;

        $data['ActionPlan']['date_to'] = !is_null($data['ActionPlan']['date_to']) ? date('m/d/Y', strtotime($data['ActionPlan']['date_to'])) : null;


        $data['Action']['period'] = $data['ActionPlan']['date_from'] . ' - ' . $data['ActionPlan']['date_to'];

        $response = array(

            'ok'    => true,

            'msg'   => 'View!.',

            'data'  => $data,

        );

        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }

    public function edit($id = null)
    {

        $main = $this->request->data['ActionPlan'];

        $main['date_attended'] = isset($main['date_attended']) ? date('Y-m-d', strtotime($main['date_attended'])) : null;

        $main['date_from'] = isset($main['date_from']) ? date('Y-m-d', strtotime($main['date_from'])) : null;

        $main['date_to'] = isset($main['date_to']) ? date('Y-m-d', strtotime($main['date_to'])) : null;

        if ($this->ActionPlan->save($main)) {

            // $this->CalendarActivitySub->updateAll(

            //     array('CalendarActivitySub.visible' => 0),

            //     array('CalendarActivitySub.activity_id' => $id)

            // );

            // if (!empty($sub)) {

            //     foreach ($sub as $key => $value) {

            //         $sub[$key]['date'] = isset($value['date']) ? date('Y-m-d', strtotime($value['date'])) : null;

            //         $sub[$key]['activity_id'] = $id;
            //     }

            //     $this->CalendarActivitySub->savemany($sub);
            // }

            $response = array(

                'ok'   => true,

                'msg'  => 'Action Plan has beed successfully updated.',

                'data' => $this->request->data,

            );
        } else {

            $response = array(

                'ok'  => false,

                'msg' => 'Action Plan cannot be updated this time.',

                'data' => $this->request->data,

            );
        }

        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }

    public function delete($id = null)
    {

        if ($this->ActionPlan->hide($id)) {

            // $this->CalendarActivitySub->updateAll(

            //     array('CalendarActivitySub.visible' => 0),

            //     array('CalendarActivitySub.activity_id' => $id)

            // );

            $response = array(

                'ok'   => true,

                'msg'  => 'Action Plan has been removed.',

                'data' => $id,

            );
        } else {

            $response = array(

                'ok'   => false,

                'msg'  => 'Action Plan cannot be remove this time',

                'data' => $id,

            );
        }

        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }
}
