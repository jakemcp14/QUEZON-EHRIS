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

            $conditions['date'] = " AND DATE(CalendarActivity.date) = '$search_date'";

            $dates['date'] = $search_date;

            $conditionsPrint .= '&date=' . $search_date;
        }

        //advance search

        if (isset($this->request->query['startDate'])) {

            $start = $this->request->query['startDate'];

            $end = $this->request->query['endDate'];

            $conditions['date'] = " AND DATE(CalendarActivity.date) >= '$start' AND DATE(CalendarActivity.date) <= '$end'";

            $dates['startDate'] = $start;

            $dates['endDate']   = $end;

            $conditionsPrint .= '&startDate=' . $start . '&endDate=' . $end;
        }

        $this->paginate = array('CalendarActivity' => array(

            'limit'   => 25,

            'page'    => $page,

            'extra'   => array('conditions' => $conditions),

        ));

        $tmpData = $this->paginate('CalendarActivity');

        $dataAll = array();

        if (!empty($tmpData)) {

            foreach ($tmpData as $data) {

                $tmp = $data['CalendarActivity'];

                $dataAll[] = array(

                    'id'            => $tmp['id'],

                    'code'          => $tmp['code'],

                    'title'         => $tmp['title'],

                    'period'        => fdate($tmp['startDate'], 'm/d/Y') . ' - ' . fdate($tmp['endDate'], 'm/d/Y'),

                    'date'          => fdate($tmp['date'], 'm/d/Y'),

                    'remarks'       => $tmp['remarks'],

                );
            }
        }

        $response = array(

            'ok' => true,

            'msg' => 'index',

            'data' => @$dataAll,

            'conditionsPrint' => $conditionsPrint,

            'paginator' => $this->request->params['paging']['CalendarActivity']

        );

        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }

    public function add()
    {

        $main = $this->request->data['ActionPlan'];


        debug($main);
        die;


        $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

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

        $data = $this->CalendarActivity->find('first', array(

            'contain' => array(

                'CalendarActivitySub' => array(

                    'conditions' => array(

                        'CalendarActivitySub.visible' => true

                    ),

                ),

            ),

            'conditions' => array(

                'CalendarActivity.id' => $id,

                'CalendarActivity.visible' => true,

            )

        ));

        if (!empty($data['CalendarActivitySub'])) {

            foreach ($data['CalendarActivitySub'] as $key => $value) {

                $data['CalendarActivitySub'][$key]['date'] = isset($value['date']) ? fdate($value['date'], 'm/d/Y') : null;
            }
        }


        $data['CalendarActivity']['date'] = !is_null($data['CalendarActivity']['date']) ? date('m/d/Y', strtotime($data['CalendarActivity']['date'])) : null;

        $data['CalendarActivity']['startDate'] = !is_null($data['CalendarActivity']['startDate']) ? date('m/d/Y', strtotime($data['CalendarActivity']['startDate'])) : null;

        $data['CalendarActivity']['endDate'] = !is_null($data['CalendarActivity']['endDate']) ? date('m/d/Y', strtotime($data['CalendarActivity']['endDate'])) : null;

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

        $main = $this->request->data['CalendarActivity'];

        $sub = $this->request->data['CalendarActivitySub'];

        $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

        $main['startDate'] = isset($main['startDate']) ? date('Y-m-d', strtotime($main['startDate'])) : null;

        $main['endDate'] = isset($main['endDate']) ? date('Y-m-d', strtotime($main['endDate'])) : null;

        if ($this->CalendarActivity->save($main)) {

            $this->CalendarActivitySub->updateAll(

                array('CalendarActivitySub.visible' => 0),

                array('CalendarActivitySub.activity_id' => $id)

            );

            if (!empty($sub)) {

                foreach ($sub as $key => $value) {

                    $sub[$key]['date'] = isset($value['date']) ? date('Y-m-d', strtotime($value['date'])) : null;

                    $sub[$key]['activity_id'] = $id;
                }

                $this->CalendarActivitySub->savemany($sub);
            }

            $response = array(

                'ok'   => true,

                'msg'  => 'Calendar Activity has beed successfully updated.',

                'data' => $this->request->data,

            );
        } else {

            $response = array(

                'ok'  => false,

                'msg' => 'Calendar Activity cannot be updated this time.',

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

        if ($this->CalendarActivity->hide($id)) {

            $this->CalendarActivitySub->updateAll(

                array('CalendarActivitySub.visible' => 0),

                array('CalendarActivitySub.activity_id' => $id)

            );

            $response = array(

                'ok'   => true,

                'msg'  => 'Calendar Activity has been removed.',

                'data' => $id,

            );
        } else {

            $response = array(

                'ok'   => false,

                'msg'  => 'Calendar Activity cannot be remove this time',

                'data' => $id,

            );
        }

        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }
}
