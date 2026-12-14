<?php

class AllowancesController extends AppController
{

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  public $uses = array(

    'Allowance',

    'AllowanceSub'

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

      $conditions['date'] = " AND DATE(Allowance.date) = '$search_date'";

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date=' . $search_date;
    }

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate'];

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Allowance.date) >= '$start' AND DATE(Allowance.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate=' . $start . '&endDate=' . $end;
    }

    // Filter by type_id
    $conditions['type_id'] = '';


    if (isset($this->request->query['type_id']) && !empty($this->request->query['type_id'])) {

      $type_id = $this->request->query['type_id'];

      $conditions['type_id'] = $type_id;

      $conditionsPrint .= '&type_id=' . $type_id;
    }

    $conditions['order'] = "";

    if (isset($this->request->query['order'])) {

      $order = $this->request->query['order'];

      $conditions['order'] = $order;

      $conditionsPrint .= '&order=' . $order;
    }

    $this->paginate = array('Allowance' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('Allowance');

    $dataAll = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $tmp = $data['Allowance'];

        $sub = $this->AllowanceSub->find('all', array(

          'conditions' => array(

            'AllowanceSub.visible' => true,

            'AllowanceSub.allowance_id' => $tmp['id'],

          )

        ));

        $dataAll[] = array(

          'id'            => $tmp['id'],

          'code'          => $tmp['code'],

          'employeeNumber' => $data['Employee']['employeeNumber'],

          'employee_name' => $data[0]['full_name'],

          'date'          => fdate($tmp['date'], 'm/d/Y'),

          'remarks'       => $tmp['remarks'],

          'sub'           => $sub

        );
      }
    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => @$dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['Allowance']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function add()
  {

    $main = $this->request->data['Allowance'];

    $sub = $this->request->data['AllowanceSub'];

    $main['date'] = isset($main['date']) ? date('Y/m/d', strtotime($main['date'])) : null;

    if ($this->Allowance->save($main)) {

      $id = $this->Allowance->getLastInsertId();

      if (!empty($sub)) {

        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date']) ? date('Y/m/d', strtotime($value['date'])) : null;

          $sub[$key]['allowance_id'] = $this->Allowance->getLastInsertId();
        }

        $this->AllowanceSub->savemany($sub);
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Allowance has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Allowance', 'Add', $main['code']);
    } else {

      $response = array(

        'ok'   => false,

        'msg'  => 'Allowance cannot be save this time.',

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

    $data = $this->Allowance->find('first', array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

        'AllowanceSub' => array(

          'conditions' => array(

            'AllowanceSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Allowance.id' => $id,

        'Allowance.visible' => true,

      )

    ));

    if (!empty($data['AllowanceSub'])) {

      foreach ($data['AllowanceSub'] as $key => $value) {

        $data['AllowanceSub'][$key]['date'] = isset($value['date']) ? fdate($value['date'], 'm/d/Y') : null;
      }
    }


    $data['Allowance']['date'] = !is_null($data['Allowance']['date']) ? date('m/d/Y', strtotime($data['Allowance']['date'])) : null;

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

    $main = $this->request->data['Allowance'];

    $sub = $this->request->data['AllowanceSub'];

    $main['date'] = isset($main['date']) ? date('Y/m/d', strtotime($main['date'])) : null;

    if ($this->Allowance->save($main)) {

      $this->AllowanceSub->updateAll(

        array('AllowanceSub.visible' => 0),

        array('AllowanceSub.allowance_id' => $id)

      );

      if (!empty($sub)) {

        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date']) ? date('Y/m/d', strtotime($value['date'])) : null;

          $sub[$key]['allowance_id'] = $id;
        }

        $this->AllowanceSub->savemany($sub);
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Allowance has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Allowance', 'Edit', $main['code']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Allowance cannot be updated this time.',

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

    $main = $this->Allowance->findById($id);

    if ($this->Allowance->hide($id)) {

      $this->AllowanceSub->updateAll(

        array('AllowanceSub.visible' => 0),

        array('AllowanceSub.allowance_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Allowance has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Allowance', 'Delete', $main['Allowance']['code']);
    } else {

      $response = array(

        'ok'   => false,

        'msg'  => 'Allowance cannot be remove this time',

        'data' => $id,

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_multiple($id = null)
  {

    $main = $this->request->data['Allowance'];

    $subs = $this->request->data['AllowanceSub'];

    $employee = $this->request->data['AllowanceEmployee'];

    $main['date'] = isset($main['date']) ? date('Y/m/d', strtotime($main['date'])) : null;

    $count = $this->Allowance->find('count');

    if (!empty($employee)) {

      foreach ($employee as $key => $value) {

        if ($value['selected']) {

          $employee_id = $value['id'];

          $allowances = $this->Allowance->find('first', array(

            'conditions' => array(

              'Allowance.visible' => true,

              'Allowance.employee_id' => $employee_id

            ),

          ));

          if (!empty($allowances)) {

            $allowance_id = $allowances['Allowance']['id'];

            if (!empty($subs)) {

              foreach ($subs as $keys => $values) {

                $subs[$keys]['date'] = isset($values['date']) ? date('Y-m-d', strtotime($values['date'])) : null;

                $subs[$keys]['allowance_id'] = $allowance_id;
              }

              $this->AllowanceSub->create();

              $this->AllowanceSub->savemany($subs);
            }
          } else {

            $datas = "ALL-" . str_pad($count + 1, 6, "0", STR_PAD_LEFT);

            $count++;

            $this->Allowance->create();

            $this->Allowance->save(array(

              'code'           => $datas,

              'employee_id'    => $employee_id,

              'employeeNumber' => $value['employeeNumber'],

              'employee_name'  => $value['employee_name'],

              'date'           => $main['date'],

              'remarks'        => $main['remarks'],

            ));

            $allowance_id = $this->Allowance->getLastInsertId();

            if (!empty($subs)) {

              foreach ($subs as $keys => $values) {

                $subs[$keys]['date'] = isset($values['date']) ? date('Y-m-d', strtotime($values['date'])) : null;

                $subs[$keys]['allowance_id'] = $allowance_id;
              }

              $this->AllowanceSub->create();

              $this->AllowanceSub->savemany($subs);
            }
          }
        }
      }
    }

    $response = array(

      'ok'   => true,

      'data' => $main,

      'sub'  => $subs,

      'employee'  => $employee,

      'msg'  => 'Allowances has been saved.'

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }
}
