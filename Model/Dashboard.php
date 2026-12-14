<?php

class Dashboard extends AppModel {

  public $recursive = 0;

  public $useTable = false;

  public function count_employees() {

    return "

      SELECT 

        EmployeeStatus.name,

        IFNULL(COUNT(Employee.id), 0) as count

      FROM 

        employees as Employee LEFT JOIN

        employment_statuses as EmployeeStatus ON EmployeeStatus.id = Employee.employmentStatusId

      WHERE 

        Employee.visible = true AND

        EmployeeStatus.visible = true

      GROUP BY

        Employee.employmentStatusId

    ";

  }

  public function getEmployeeHeadcountDistributions() {
    $totalRows = $this->query("
      SELECT COUNT(*) AS total
      FROM employees AS Employee
      WHERE Employee.visible = true
    ");
    $total = isset($totalRows[0][0]['total']) ? (int) $totalRows[0][0]['total'] : 0;

    $categoryRows = $this->query("
      SELECT
        COALESCE(NULLIF(EmployeeStatus.name, ''), 'Not recorded') AS label,
        COUNT(Employee.id) AS headcount
      FROM employees AS Employee
      LEFT JOIN employment_statuses AS EmployeeStatus
        ON EmployeeStatus.id = Employee.employmentStatusId
        AND EmployeeStatus.visible = true
      WHERE Employee.visible = true
      GROUP BY label
      ORDER BY label
    ");

    $salaryGradeRows = $this->query("
      SELECT
        COALESCE(
          NULLIF(TRIM(PlantillaPosition.salary_grade), ''),
          NULLIF(TRIM(PlantillaSalarySchedule.step), ''),
          'Not recorded'
        ) AS label,
        COUNT(Employee.id) AS headcount
      FROM employees AS Employee
      LEFT JOIN plantilla_positions AS PlantillaPosition
        ON PlantillaPosition.id = Employee.PlantillaPositionId
        AND PlantillaPosition.visible = true
      LEFT JOIN plantilla_salary_schedules AS PlantillaSalarySchedule
        ON PlantillaSalarySchedule.id = PlantillaPosition.salary_grade_id
        AND PlantillaSalarySchedule.visible = true
      WHERE Employee.visible = true
      GROUP BY label
      ORDER BY
        CASE WHEN label = 'Not recorded' THEN 1 ELSE 0 END,
        CAST(label AS DECIMAL(10, 2)),
        label
    ");

    $salaryRows = $this->query("
      SELECT
        PlantillaPosition.salary AS salary,
        COUNT(Employee.id) AS headcount
      FROM employees AS Employee
      LEFT JOIN plantilla_positions AS PlantillaPosition
        ON PlantillaPosition.id = Employee.PlantillaPositionId
        AND PlantillaPosition.visible = true
      WHERE Employee.visible = true
      GROUP BY PlantillaPosition.salary
      ORDER BY PlantillaPosition.salary
    ");

    $salaryBands = array();
    foreach ($salaryRows as $row) {
      $salary = isset($row['PlantillaPosition']['salary'])
        ? $row['PlantillaPosition']['salary']
        : (isset($row[0]['salary']) ? $row[0]['salary'] : null);
      $headcount = isset($row[0]['headcount']) ? (int) $row[0]['headcount'] : 0;

      if ($salary === null || $salary === '' || (float) $salary <= 0) {
        $key = 'unrecorded';
        $label = 'Not recorded';
      } else {
        $rangeStart = (int) (floor((float) $salary / 10000) * 10000);
        $key = (string) $rangeStart;
        $label = number_format($rangeStart) . ' - ' . number_format($rangeStart + 9999);
      }

      if (!isset($salaryBands[$key])) {
        $salaryBands[$key] = array('label' => $label, 'headcount' => 0);
      }
      $salaryBands[$key]['headcount'] += $headcount;
    }

    uksort($salaryBands, function ($left, $right) {
      if ($left === 'unrecorded') {
        return 1;
      }
      if ($right === 'unrecorded') {
        return -1;
      }
      return (int) $left - (int) $right;
    });

    $bySalaryRange = array_values($salaryBands);

    return array(
      'total' => $total,
      'byCategory' => $this->_formatHeadcountRows($categoryRows, $total),
      'bySalaryGrade' => $this->_formatHeadcountRows($salaryGradeRows, $total),
      'bySalaryRange' => $this->_formatHeadcountRows($bySalaryRange, $total)
    );
  }

  protected function _formatHeadcountRows($rows, $total) {
    $datas = array();
    $maxCount = 0;

    foreach ($rows as $row) {
      $values = isset($row[0]) ? $row[0] : $row;
      $label = isset($values['label']) && trim((string) $values['label']) !== ''
        ? trim((string) $values['label'])
        : 'Not recorded';
      $headcount = isset($values['headcount']) ? (int) $values['headcount'] : 0;

      $datas[] = array(
        'label' => $label,
        'headcount' => $headcount,
        'percent' => $total > 0
          ? number_format(($headcount / $total) * 100, 2, '.', '')
          : '0.00'
      );
      $maxCount = max($maxCount, $headcount);
    }

    return array('datas' => $datas, 'maxCount' => $maxCount);
  }

}