<?php
  require_once 'PHPExcel-1.8/Classes/PHPExcel.php';
  require_once 'PHPExcel-1.8/Classes/PHPExcel/IOFactory.php';

  // Create new PHPExcel object
  $objPHPExcel = new PHPExcel();

  $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
  $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
  $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(5);
  $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(5);
  $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
  $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
  $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(12);

  $objPHPExcel->getDefaultStyle()->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getDefaultStyle()->getFont()->setName('Arial');


  $objPHPExcel->getActiveSheet()->getStyle('A1:L1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('A1:L1');
  $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(14);
  $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->setCellValue('A1','G E N E R A L  P A Y R O L L');

  $objPHPExcel->getActiveSheet()->getStyle('A2:L2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('A2:L2');
  $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setSize(12);
  $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('A2')->getFont()->setUnderline(true);
  $objPHPExcel->getActiveSheet()->setCellValue('A2','DEMO');

  $objPHPExcel->getActiveSheet()->getStyle('A3:L3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('A3:L3');
  $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setSize(10);
  $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(false);
  $objPHPExcel->getActiveSheet()->setCellValue('A3','Agency');

  $objPHPExcel->getActiveSheet()->getStyle('A4:L4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('A4:L4');
  $objPHPExcel->getActiveSheet()->getStyle("A4")->getFont()->setSize(10);
  $objPHPExcel->getActiveSheet()->getStyle("A4")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->setCellValue('A4',fdate($data['PayrollRecord']['startDate'],'F d').'-'.fdate($data['PayrollRecord']['endDate'],'d, Y'));

  $objPHPExcel->getActiveSheet()->getStyle('A5:L5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('A5:L5');
  $objPHPExcel->getActiveSheet()->getStyle("A5")->getFont()->setSize(10);
  $objPHPExcel->getActiveSheet()->getStyle("A5")->getFont()->setBold(false);
  $objPHPExcel->getActiveSheet()->setCellValue('A5','Period');

  $objPHPExcel->getActiveSheet()->getStyle('A7:L7')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
  $objPHPExcel->getActiveSheet()->mergeCells('A7:L7');
  $objPHPExcel->getActiveSheet()->getStyle("A7")->getFont()->setSize(10);
  $objPHPExcel->getActiveSheet()->getStyle("A7")->getFont()->setBold(false);
  $objPHPExcel->getActiveSheet()->getStyle("A7")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
  $objPHPExcel->getActiveSheet()->setCellValue('A7','We acknowledge receipt of cash shown opposite our name as full compensation for services rendered for the period covered.');

  $objPHPExcel->getActiveSheet()->getStyle('A8:A10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('A8:A10');
  $objPHPExcel->getActiveSheet()->getStyle("A8")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('A8','No.');
  $objPHPExcel->getActiveSheet()->getStyle('B8:B10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('B8:B10');
  $objPHPExcel->getActiveSheet()->getStyle("B8")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('B8','Name');
  $objPHPExcel->getActiveSheet()->getStyle('C8:C10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('C8:C10');
  $objPHPExcel->getActiveSheet()->getStyle('C8')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("C8")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('C8','Position');
  $objPHPExcel->getActiveSheet()->getStyle('D8:D10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('D8:D10');
  $objPHPExcel->getActiveSheet()->getStyle('D8')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("D8")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('D8','Employee No.');
  $objPHPExcel->getActiveSheet()->getStyle('E8:E10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('E8:E10');
  $objPHPExcel->getActiveSheet()->getStyle('E8')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("E8")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('E8','Daily Rate');
  $objPHPExcel->getActiveSheet()->getStyle('F8:F10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('F8:F10');
  $objPHPExcel->getActiveSheet()->getStyle('F8')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("F8")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('F8','Monthly Salary');
  $objPHPExcel->getActiveSheet()->getStyle('G8:G10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('G8:G10');
  $objPHPExcel->getActiveSheet()->getStyle('G8')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("G8")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('G8','No. of hours Weekdays(125%)');
  $objPHPExcel->getActiveSheet()->getStyle('H8:H10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('H8:H10');
  $objPHPExcel->getActiveSheet()->getStyle('H8')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("H8")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('H8','Amount');
  $objPHPExcel->getActiveSheet()->getStyle('I8:I10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('I8:I10');
  $objPHPExcel->getActiveSheet()->getStyle('I8')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("I8")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('I8','No. of Hours Weekends/Legal & Special Holidays(150%)');
  $objPHPExcel->getActiveSheet()->getStyle('J8:J10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('J8:J10');
  $objPHPExcel->getActiveSheet()->getStyle('J8')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("J8")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('J8','Amount');
  $objPHPExcel->getActiveSheet()->getStyle('K8:K10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('K8:K10');
  $objPHPExcel->getActiveSheet()->getStyle('K8')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("K8")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('K8','Total Overtime Pay');
  $objPHPExcel->getActiveSheet()->getStyle('L8:L10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('L8:L10');
  $objPHPExcel->getActiveSheet()->getStyle('L8')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("L8")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('L8','Signature of Recipient');

  $rowNumber = 11;

  if(!empty($data['PayrollRecord']['PayrollRecordSub'])){
      
    foreach ($data['PayrollRecord']['PayrollRecordSub'] as $key => $value){

      $objPHPExcel->getActiveSheet()->getStyle('A'.$rowNumber)->getFont()->setSize(8);
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$rowNumber,strval($key + 1));
      $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getAlignment()->setWrapText(true);
      $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getFont()->setSize(8);
      $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
      $objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber,$value['full_name']);
      $objPHPExcel->getActiveSheet()->getStyle('C'.$rowNumber)->getAlignment()->setWrapText(true);
      $objPHPExcel->getActiveSheet()->getStyle('C'.$rowNumber)->getFont()->setSize(8);
      $objPHPExcel->getActiveSheet()->getStyle('C'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
      $objPHPExcel->getActiveSheet()->setCellValue('C'.$rowNumber,$value['position']);
      $objPHPExcel->getActiveSheet()->getStyle('D'.$rowNumber)->getAlignment()->setWrapText(true);
      $objPHPExcel->getActiveSheet()->getStyle('D'.$rowNumber)->getFont()->setSize(8);
      $objPHPExcel->getActiveSheet()->getStyle('D'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
      $objPHPExcel->getActiveSheet()->setCellValue('D'.$rowNumber,$value['employeeNumber']);
      $objPHPExcel->getActiveSheet()->getStyle('E'.$rowNumber)->getFont()->setSize(8);
      $objPHPExcel->getActiveSheet()->getStyle('E'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('E'.$rowNumber,strval(fnumber($value['rate_per_day'],2)));
      $objPHPExcel->getActiveSheet()->getStyle('F'.$rowNumber)->getFont()->setSize(8);
      $objPHPExcel->getActiveSheet()->getStyle('F'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('F'.$rowNumber,strval(fnumber($value['rate_per_month'],2)));
      $objPHPExcel->getActiveSheet()->getStyle('G'.$rowNumber)->getFont()->setSize(8);
      $objPHPExcel->getActiveSheet()->getStyle('G'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('G'.$rowNumber,strval($value['totalHours']));
      $objPHPExcel->getActiveSheet()->getStyle('H'.$rowNumber)->getFont()->setSize(8);
      $objPHPExcel->getActiveSheet()->getStyle('H'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('H'.$rowNumber,strval(fnumber($value['regular_ot'],2)));
      $objPHPExcel->getActiveSheet()->getStyle('I'.$rowNumber)->getFont()->setSize(8);
      $objPHPExcel->getActiveSheet()->getStyle('I'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('I'.$rowNumber,strval($value['totalHoursHoliday']));
      $objPHPExcel->getActiveSheet()->getStyle('J'.$rowNumber)->getFont()->setSize(8);
      $objPHPExcel->getActiveSheet()->getStyle('J'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('J'.$rowNumber,strval(fnumber($value['holiday_ot'],2)));
      $objPHPExcel->getActiveSheet()->getStyle('K'.$rowNumber)->getFont()->setSize(8);
      $objPHPExcel->getActiveSheet()->getStyle('K'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('K'.$rowNumber,strval(fnumber($value['net_income'],2)));
      $objPHPExcel->getActiveSheet()->getStyle('L'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->getStyle('L'.$rowNumber)->getFont()->setSize(8);
      $objPHPExcel->getActiveSheet()->setCellValue('L'.$rowNumber,strval($key + 1));

      $rowNumber ++;

    }

  }

  $rowNumber ++;

  $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber,'TOTAL . . .');

  $objPHPExcel->getActiveSheet()->getStyle('F'.$rowNumber)->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->getStyle('F'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('F'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('F'.$rowNumber,strval(fnumber($data['PayrollRecord']['gross'],2)));

  $objPHPExcel->getActiveSheet()->getStyle('H'.$rowNumber)->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->getStyle('H'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('H'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('H'.$rowNumber,strval(fnumber($data['PayrollRecord']['regular_ot'],2)));

  $objPHPExcel->getActiveSheet()->getStyle('J'.$rowNumber)->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->getStyle('J'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('J'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('J'.$rowNumber,strval(fnumber($data['PayrollRecord']['holiday_ot'],2)));

  $objPHPExcel->getActiveSheet()->getStyle('K'.$rowNumber)->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->getStyle('K'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('K'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('K'.$rowNumber,strval(fnumber($data['PayrollRecord']['net'],2)));


  //FOOTER

  // $rowNumber = 11;

  // $objPHPExcel->getActiveSheet()->getStyle('A'.$rowNumber)->getFont()->setSize(11);
  // $objPHPExcel->getActiveSheet()->getStyle('A'.$rowNumber)->getFont()->setBold(false);
  // $objPHPExcel->getActiveSheet()->getStyle('A'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  // $objPHPExcel->getActiveSheet()->setCellValue('A'.$rowNumber,'A');

  // $objPHPExcel->getActiveSheet()->mergeCells('B'.$rowNumber.':'.'J'.$rowNumber);
  // $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getFont()->setSize(10);
  // $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getFont()->setBold(false);
  // $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
  // $objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber,'CERTIFIED: Services duly rendered as stated');

  // $objPHPExcel->getActiveSheet()->getStyle('K'.$rowNumber)->getFont()->setSize(11);
  // $objPHPExcel->getActiveSheet()->getStyle('K'.$rowNumber)->getFont()->setBold(false);
  // $objPHPExcel->getActiveSheet()->getStyle('K'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  // $objPHPExcel->getActiveSheet()->setCellValue('K'.$rowNumber,'B');


  $objPHPExcel->getActiveSheet()->setTitle('GENERAL PAYROLL');
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment;filename="general payroll.xls"');
  header('Cache-Control: max-age=0');
  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
  $objWriter->save('php://output');
?>