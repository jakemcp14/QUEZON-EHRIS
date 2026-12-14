<?php

class BonusesController extends AppController
{

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  public $uses = array(

    'Bonus',

    'BonusSub'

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
      $conditions['date'] = " AND DATE(Bonus.date) = '$search_date'";
      $dates['date'] = $search_date;
      $conditionsPrint .= '&date=' . $search_date;
    }

    // Advance search
    if (isset($this->request->query['startDate'])) {
      $start = $this->request->query['startDate'];
      $end = $this->request->query['endDate'];
      $conditions['date'] = " AND DATE(Bonus.date) >= '$start' AND DATE(Bonus.date) <= '$end'";
      $dates['startDate'] = $start;
      $dates['endDate']   = $end;
      $conditionsPrint .= '&startDate=' . $start . '&endDate=' . $end;
    }

    // Add type_id filter
    $conditions['type_id'] = '';
    if (isset($this->request->query['type_id']) && !empty($this->request->query['type_id'])) {
      $type_id = $this->request->query['type_id'];
      $conditions['type_id'] = $type_id;
      $conditionsPrint .= '&type_id=' . $type_id;
    }

    $this->paginate = array('Bonus' => array(
      'limit'   => 25,
      'page'    => $page,
      'extra'   => array('conditions' => $conditions),
    ));

    $tmpData = $this->paginate('Bonus');
    $dataAll = array();

    if (!empty($tmpData)) {
      foreach ($tmpData as $data) {
        $tmp = $data['Bonus'];

        $bonus_sub = $this->BonusSub->find('all', [
          'conditions' => [
            'BonusSub.visible' => true,
            'BonusSub.bonus_id' => $tmp['id'],
          ]
        ]);

        $dataAll[] = array(
          'id'            => $tmp['id'],
          'code'          => $tmp['code'],
          'employeeNumber' => $data['Employee']['employeeNumber'],
          'employee_name' => $data[0]['full_name'],
          'bonus'         => $data[0]['bonus'],
          'bonus_sub'     => $bonus_sub,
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
      'paginator' => $this->request->params['paging']['Bonus']
    );

    $this->set(array(
      'response' => $response,
      '_serialize' => 'response'
    ));
  }

  public function add()
  {

    $main = $this->request->data['Bonus'];

    $sub = $this->request->data['BonusSub'];

    $main['date'] = isset($main['date']) ? date('Y/m/d', strtotime($main['date'])) : null;

    if ($this->Bonus->save($main)) {

      $id = $this->Bonus->getLastInsertId();

      if (!empty($sub)) {

        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date']) ? date('Y/m/d', strtotime($value['date'])) : null;

          $sub[$key]['bonus_id'] = $this->Bonus->getLastInsertId();
        }

        $this->BonusSub->savemany($sub);
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Bonus has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Bonus', 'Add', $main['code']);
    } else {

      $response = array(

        'ok'   => false,

        'msg'  => 'Bonus cannot be save this time.',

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

    $data = $this->Bonus->find('first', array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

        'BonusSub' => array(

          'conditions' => array(

            'BonusSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Bonus.id' => $id,

        'Bonus.visible' => true,

      )

    ));

    if (!empty($data['BonusSub'])) {

      foreach ($data['BonusSub'] as $key => $value) {

        $data['BonusSub'][$key]['date'] = isset($value['date']) ? fdate($value['date'], 'm/d/Y') : null;
      }
    }


    $data['Bonus']['date'] = !is_null($data['Bonus']['date']) ? date('m/d/Y', strtotime($data['Bonus']['date'])) : null;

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

    $main = $this->request->data['Bonus'];

    $sub = $this->request->data['BonusSub'];

    $main['date'] = isset($main['date']) ? date('Y/m/d', strtotime($main['date'])) : null;

    if ($this->Bonus->save($main)) {

      $this->BonusSub->updateAll(

        array('BonusSub.visible' => 0),

        array('BonusSub.bonus_id' => $id)

      );

      if (!empty($sub)) {

        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date']) ? date('Y/m/d', strtotime($value['date'])) : null;

          $sub[$key]['bonus_id'] = $id;
        }

        $this->BonusSub->savemany($sub);
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Bonus has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Bonus', 'Edit', $main['code']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Bonus cannot be updated this time.',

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

    $main = $this->Bonus->findById($id);

    if ($this->Bonus->hide($id)) {

      $this->BonusSub->updateAll(

        array('BonusSub.visible' => 0),

        array('BonusSub.bonus_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Bonus has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Bonus', 'Delete', $main['Bonus']['code']);
    } else {

      $response = array(

        'ok'   => false,

        'msg'  => 'Bonus cannot be remove this time',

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

    $main = $this->request->data['Bonus'];

    $subs = $this->request->data['BonusSub'];

    $employee = $this->request->data['BonusEmployee'];

    $main['date'] = isset($main['date']) ? date('Y/m/d', strtotime($main['date'])) : null;

    $count = $this->Bonus->find('count');

    if (!empty($employee)) {

      foreach ($employee as $key => $value) {

        if ($value['selected']) {

          $employee_id = $value['id'];

          $Bonuss = $this->Bonus->find('first', array(

            'conditions' => array(

              'Bonus.visible' => true,

              'Bonus.employee_id' => $employee_id

            ),

          ));

          if (!empty($Bonuss)) {

            $Bonus_id = $Bonuss['Bonus']['id'];

            if (!empty($subs)) {

              foreach ($subs as $keys => $values) {

                $subs[$keys]['date'] = isset($values['date']) ? date('Y-m-d', strtotime($values['date'])) : null;

                $subs[$keys]['bonus_id'] = $Bonus_id;
              }

              $this->BonusSub->create();

              $this->BonusSub->savemany($subs);
            }
          } else {

            $datas = "BNS-" . str_pad($count + 1, 5, "0", STR_PAD_LEFT);

            $count++;

            $this->Bonus->create();

            $this->Bonus->save(array(

              'code'           => $datas,

              'employee_id'    => $employee_id,

              'employeeNumber' => $value['employeeNumber'],

              'employee_name'  => $value['employee_name'],

              'date'           => $main['date'],

              'remarks'        => $main['remarks'],

            ));

            $Bonus_id = $this->Bonus->getLastInsertId();

            if (!empty($subs)) {

              foreach ($subs as $keys => $values) {

                $subs[$keys]['date'] = isset($values['date']) ? date('Y-m-d', strtotime($values['date'])) : null;

                $subs[$keys]['bonus_id'] = $Bonus_id;
              }

              $this->BonusSub->create();

              $this->BonusSub->savemany($subs);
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

      'msg'  => 'Bonus has been saved.'

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }
}
