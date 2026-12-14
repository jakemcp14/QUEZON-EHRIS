<?php 

class CalendarActivitiesController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(
    'HolidayManagement'
  );

  public function index() {

    $datas = array();

    $year = date('Y');

    if (isset($this->request->query['start'])) {

      $tmpYear = date('Y', strtotime($this->request->query['start']));

      $year = $tmpYear;

    }

    // $datas[] = array(

    //   array('id' => 1,

    //     'typeId' => 'regular',

    //     'start' => date('Y-m-d',strtotime($year.'-01-01')),

    //     'title' => 'New Years Day',

    //     'details' => 'N/A'),

    //   array('id' => 2,

    //     'typeId' => 'regular',

    //     'start' => date('Y-m-d',strtotime($year.'-04-09')),

    //     'title' => 'Araw ng Kagitingan',

    //     'details' => 'N/A'),

    //   array('id' => 3,

    //     'typeId' => 'regular',

    //     'start' => date('Y-m-d',strtotime($year.'-04-13')),

    //     'title' => 'Maundy Thursday',

    //     'details' => 'N/A'),

    //   array('id' => 4,

    //     'typeId' => 'regular',

    //     'start' => date('Y-m-d',strtotime($year.'-04-14')),

    //     'title' => 'Good Friday',

    //     'details' => 'N/A'),

    //   array('id' => 5,

    //     'typeId' => 'regular',

    //     'start' => date('Y-m-d',strtotime($year.'-05-01')),

    //     'title' => 'Labor Day',

    //     'details' => 'N/A'),

    //   array('id' => 6,

    //     'typeId' => 'regular',

    //     'start' => date('Y-m-d',strtotime($year.'-06-12')),

    //     'title' => 'Independence Day',

    //     'details' => 'N/A'),

    //   array('id' => 7,

    //     'typeId' => 'regular',

    //     'start' => date('Y-m-d',strtotime($year.'-08-28')),

    //     'title' => 'National Heroes Day',

    //     'details' => 'N/A'),

    //   array('id' => 8,

    //     'typeId' => 'regular',

    //     'start' => date('Y-m-d',strtotime($year.'-11-30')),

    //     'title' => 'Bonifacio Day',

    //     'details' => 'N/A'),

    //   array('id' => 9,

    //     'typeId' => 'regular',

    //     'start' => date('Y-m-d',strtotime($year.'-12-30')),

    //     'title' => 'Rizal Day',

    //     'details' => 'N/A'),

    //   array('id' => 10,

    //     'typeId' => 'regular',

    //     'start' => date('Y-m-d',strtotime($year.'-12-25')),

    //     'title' => 'Christmas Day',

    //     'details' => 'N/A'),

    //   array('id' => 11,

    //     'typeId' => 'special (non-working)',

    //     'start' => date('Y-m-d',strtotime($year.'-02-28')),

    //     'title' => 'Chinese New Year',

    //     'details' => 'N/A'),

    //   array('id' => 12,

    //     'typeId' => 'special (non-working)',

    //     'start' => date('Y-m-d',strtotime($year.'-02-25')),

    //     'title' => 'EDSA People Power Revolution Anniversary',

    //     'details' => 'N/A'),

    //   array('id' => 13,

    //     'typeId' => 'special (non-working)',

    //     'start' => date('Y-m-d',strtotime($year.'-05-15')),

    //     'title' => 'Black Saturday',

    //     'details' => 'N/A'),

    //   array('id' => 14,

    //     'typeId' => 'special (non-working)',

    //     'start' => date('Y-m-d',strtotime($year.'-08-21')),

    //     'title' => 'Ninoy Aquino Day',

    //     'details' => 'N/A'),

    //   array('id' => 15,

    //     'typeId' => 'special (non-working)',

    //     'start' => date('Y-m-d',strtotime($year.'-11-01')),

    //     'title' => 'All Saints Day',

    //     'details' => 'N/A'),

    //   array('id' => 16,

    //     'typeId' => 'special (non-working)',

    //     'start' => date('Y-m-d',strtotime($year.'-12-31')),

    //     'title' => 'Last Day of the Year',

    //     'details' => 'N/A'),

    //   array('id' => 17,

    //     'typeId' => 'special (non-working)',

    //     'start' => date('Y-m-d',strtotime($year.'-10-31')),

    //     'title' => 'Additional special (non-working) day',

    //     'details' => 'N/A')

    // );
    $holidays = $this->HolidayManagement->find('all', array(

        'conditions' => array(

          'HolidayManagement.visible' => true
        )
 
    ));


    $data = array();

    foreach($holidays as $dataz){

      $dataz['HolidayManagement']['date'] = fdate($dataz['HolidayManagement']['date'], 'm-d');

        $data[] = array(

          'id'        => $dataz['HolidayManagement']['id'],

          'start'     =>  $year .'-'.$dataz['HolidayManagement']['date'],

          'title'     => properCase($dataz['HolidayManagement']['name']),

          'details'   => 'N/A',

          'color'    =>  $dataz['HolidayManagement']['type'] == 'REGULAR HOLIDAY' ? '#2F4F4F' : '#000000',

          'even_type' => 'calendar'

        );


    }
    
    $response = array(

      'ok' => true,

      'data' => $data,
    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

}  

