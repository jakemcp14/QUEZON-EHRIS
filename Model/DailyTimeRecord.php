<?php
class DailyTimeRecord extends AppModel
{

  public $belongsTo = array(

    'Department' => array(

      'foreignKey' => 'departmentId'

    ),

    'PlantillaOffice' => array(

      'foreignKey' => 'officeId'

    ),

    'EmploymentStatus' => array(

      'foreignKey' => 'employmentStatusId'

    ),

    'Employee' => array(

      'foreignKey' => 'employeeId'

    ),

    'Day' => array(

      'foreignKey' => 'dayId'

    ),

    'Labor' => array(

      'foreignKey' => 'laborId'

    ),

  );

  public $hasMany = array(

    'User' => array(

      'foreignKey' => 'employeeId',

    ),

    'DailyTimeRecordEmployee' => array(

      'foreignKey' => 'daily_time_record_id'

    ),

    'DailyTimeRecordImport' => array(

      'foreignKey' => 'daily_time_record_id'

    )

  );

  public function validSave($data)
  {

    $result = array();

    // transform data
    $data['name']  = properCase(@$data['name']);

    // validate name
    if (validate($data['name'])) {

      $result = array(

        'ok'  => false,

        'msg' =>  'DTR name is required.'

      );
    } else {

      $existingConditions = array();

      $existingConditions['name LIKE'] = $data['name'];

      $existingConditions['visible']   = true;

      if (isset($data['id']))

        $existingConditions['id !='] = $data['id'];

      $existing = $this->existing($existingConditions);

      if ($existing) {

        $result = array(

          'ok'  => false,

          'msg' => 'DTR already exists.'

        );
      } else {

        if ($this->save($data)) {

          $result = array(

            'ok'  => true,

            'msg' => 'DTR has been saved.'

          );
        }
      }
    }

    return $result;
  }

  public function getAllDtr($conditions = array())
  {
    $search = @$conditions['search'];
    $date = @$conditions['date'];
    $roles = @$conditions['roles'];
    $office = isset($conditions['office']) ?  $conditions['office']: '';

    return "SELECT
        DailyTimeRecord.*,
        EmploymentStatus.*
      FROM
        daily_time_records as DailyTimeRecord LEFT JOIN
        employment_statuses as EmploymentStatus ON DailyTimeRecord.employmentStatusId = EmploymentStatus.id
      WHERE
        DailyTimeRecord.visible = true $date $roles $office AND
        EmploymentStatus.visible = true AND
        (
          EmploymentStatus.name LIKE '%$search%' OR
          DailyTimeRecord.code LIKE '%$search%' OR
          DailyTimeRecord.month LIKE '%$search%' OR
          DailyTimeRecord.period LIKE '%$search%' OR
          DailyTimeRecord.startDate LIKE '%$search%' OR
          DailyTimeRecord.endDate LIKE '%$search%' OR
          DailyTimeRecord.remarks LIKE '%$search%'
        )
      ORDER BY
        DailyTimeRecord.code DESC
    ";
  }

  public function countAllDtr($conditions = array())
  {
    $search = @$conditions['search'];
    $date = @$conditions['date'];
    $roles = @$conditions['roles'];
    $office = @$conditions['office'];

    return "SELECT count(*) as total FROM(
      SELECT
        DailyTimeRecord.*
      FROM
        daily_time_records as DailyTimeRecord LEFT JOIN
        employment_statuses as EmploymentStatus ON DailyTimeRecord.employmentStatusId = EmploymentStatus.id
      WHERE
        DailyTimeRecord.visible = true $date $roles $office AND
        EmploymentStatus.visible = true AND
        (
          EmploymentStatus.name LIKE '%$search%' OR
          DailyTimeRecord.code LIKE '%$search%' OR
          DailyTimeRecord.month LIKE '%$search%' OR
          DailyTimeRecord.period LIKE '%$search%' OR
          DailyTimeRecord.startDate LIKE '%$search%' OR
          DailyTimeRecord.endDate LIKE '%$search%' OR
          DailyTimeRecord.remarks LIKE '%$search%'
        )
    ) as DailyTimeRecord ";
  }

  public function getAllSelfDtr($conditions = array())
  {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $employeeId = @$conditions['employeeId'];

    return "SELECT

        DailyTimeRecord.*,

        EmploymentStatus.*

      FROM

        daily_time_records as DailyTimeRecord LEFT JOIN

        daily_time_record_employees DailyTimeRecordEmployee  ON DailyTimeRecord.id = DailyTimeRecordEmployee.daily_time_record_id LEFT JOIN

        employment_statuses as EmploymentStatus ON DailyTimeRecord.employmentStatusId = EmploymentStatus.id

      WHERE

        DailyTimeRecord.visible = true $date $employeeId AND

        DailyTimeRecordEmployee.visible = true AND

        DailyTimeRecordEmployee.selected = true AND

        (

          DailyTimeRecord.code LIKE '%$search%' OR

          DailyTimeRecord.month LIKE '%$search%' OR

          DailyTimeRecord.period LIKE '%$search%' OR

          DailyTimeRecord.startDate LIKE '%$search%' OR

          DailyTimeRecord.endDate LIKE '%$search%' OR

          DailyTimeRecord.remarks LIKE '%$search%'

        )

      ORDER BY

        DailyTimeRecord.code DESC

    ";
  }

  public function countAllSelfDtr($conditions = array())
  {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $employeeId = @$conditions['employeeId'];

    return "SELECT count(*) as total FROM(

      SELECT

        DailyTimeRecord.*

      FROM

        daily_time_records as DailyTimeRecord LEFT JOIN

        daily_time_record_employees DailyTimeRecordEmployee  ON DailyTimeRecord.id = DailyTimeRecordEmployee.daily_time_record_id LEFT JOIN

        employment_statuses as EmploymentStatus ON DailyTimeRecord.employmentStatusId = EmploymentStatus.id

      WHERE

        DailyTimeRecord.visible = true $date $employeeId AND

        DailyTimeRecordEmployee.visible = true AND

        DailyTimeRecordEmployee.selected = true AND

        (

          DailyTimeRecord.code LIKE '%$search%' OR

          DailyTimeRecord.month LIKE '%$search%' OR

          DailyTimeRecord.period LIKE '%$search%' OR

          DailyTimeRecord.startDate LIKE '%$search%' OR

          DailyTimeRecord.endDate LIKE '%$search%' OR

          DailyTimeRecord.remarks LIKE '%$search%'

        )

    ) as DailyTimeRecord ";
  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array())
  {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $type = isset($extra['extra']['type']) ? $extra['extra']['type'] : null;


    if ($type === 'self-dtr') {
      $sql .= $this->getAllSelfDtr($conditions);
    } else {
      $sql .= $this->getAllDtr($conditions);
    }


    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;
  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array())
  {

    $sql = '';

    $type = isset($extra['extra']['type']) ? $extra['extra']['type'] : null;

    if ($type === 'self-dtr') {

      $sql .= $this->countAllSelfDtr($conditions);
    } else {

      $sql .= $this->countAllDtr($conditions);
    }

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];
  }
}
