<?php
  require_once 'PHPExcel-1.8/Classes/PHPExcel.php';
  require_once 'PHPExcel-1.8/Classes/PHPExcel/IOFactory.php';

  // Create new PHPExcel object
  $objPHPExcel = new PHPExcel();

  $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(35);
  $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
  $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
  $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
  $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
  $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
  $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(12);

  $objPHPExcel->getDefaultStyle()->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getDefaultStyle()->getFont()->setName('Arial');


  $objPHPExcel->getActiveSheet()->getStyle('A1:J1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('A1:J1');
  $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(14);
  $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->setCellValue('A1','PAYROLL FOR '.strtoupper($data['PayrollRecord']['pay_type']));

  $objPHPExcel->getActiveSheet()->getStyle('A2:B2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('A2:B2');
  $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setSize(12);
  $objPHPExcel->getActiveSheet()->setCellValue('A2','AGENCY');

  $objPHPExcel->getActiveSheet()->getStyle('C2:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
  $objPHPExcel->getActiveSheet()->mergeCells('C2:F2');
  $objPHPExcel->getActiveSheet()->getStyle("C2")->getFont()->setSize(12);
  $objPHPExcel->getActiveSheet()->setCellValue('C2','NATIONAL LIBRARY OF THE PHILIPPINES');

  $objPHPExcel->getActiveSheet()->getStyle("G2")->getFont()->setSize(12);
  $objPHPExcel->getActiveSheet()->getStyle('G2')->getFont()->setUnderline(true);
  $objPHPExcel->getActiveSheet()->setCellValue('G2','Period');

  $objPHPExcel->getActiveSheet()->getStyle('H2:J2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
  $objPHPExcel->getActiveSheet()->mergeCells('H2:J2');
  $objPHPExcel->getActiveSheet()->getStyle("H2")->getFont()->setSize(12);
  $objPHPExcel->getActiveSheet()->getStyle("H2")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->setCellValue('H2',fdate($data['PayrollRecord']['startDate'],'F d').'-'.fdate($data['PayrollRecord']['endDate'],'d, Y'));

  $objPHPExcel->getActiveSheet()->getStyle('A3:J3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
  $objPHPExcel->getActiveSheet()->mergeCells('A3:J3');
  $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setSize(10);
  $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(false);
  $objPHPExcel->getActiveSheet()->getStyle("A3")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
  $objPHPExcel->getActiveSheet()->setCellValue('A3','We acknowledge receipt of the sums shown opposite our names :');

  $objPHPExcel->getActiveSheet()->getStyle('A4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("A4")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('A4','NAME.');
  $objPHPExcel->getActiveSheet()->getStyle('B4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("B4")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('B4','POSITION');
  $objPHPExcel->getActiveSheet()->getStyle('C4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("C4")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('C4','REPRESENATION');
  $objPHPExcel->getActiveSheet()->getStyle('F4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("F4")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('F4',strtoupper($data['PayrollRecord']['pay_type_value']));
  $objPHPExcel->getActiveSheet()->getStyle('H4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("H4")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('H4','WITHHOLDING');
  $objPHPExcel->getActiveSheet()->getStyle('I4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("I4")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('I4','NET AMOUNT');
  $objPHPExcel->getActiveSheet()->getStyle('J4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("J4")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('J4','SIGNATURE');


  $objPHPExcel->getActiveSheet()->getStyle('C5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("C5")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('C5','ALLOWANCE');
  $objPHPExcel->getActiveSheet()->getStyle('H5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("H5")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('H5','TAX');
  $objPHPExcel->getActiveSheet()->getStyle('I5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("I5")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('I5','RECEIVED');

  $objPHPExcel->getActiveSheet()->getStyle('A6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("A6")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('A6','(1)');
  $objPHPExcel->getActiveSheet()->getStyle('B6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("B6")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('B6','(2)');
  $objPHPExcel->getActiveSheet()->getStyle('C6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("C6")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('C6','(3)');
  $objPHPExcel->getActiveSheet()->getStyle('D6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("D6")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('D6','(4)');
  $objPHPExcel->getActiveSheet()->getStyle('E6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("E6")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('E6','(5)');
  $objPHPExcel->getActiveSheet()->getStyle('F6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("F6")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('F6','(6)');
  $objPHPExcel->getActiveSheet()->getStyle('G6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("G6")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('G6','(7)');
  $objPHPExcel->getActiveSheet()->getStyle('H6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("H6")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('H6','(8)');
  $objPHPExcel->getActiveSheet()->getStyle('I6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("I6")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('I6','(9)');
  $objPHPExcel->getActiveSheet()->getStyle('J6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("J6")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('J6','(10)');
  $rowNumber = 11;

  if(!empty($data['PayrollRecord']['PayrollRecordSub'])){
      
    foreach ($data['PayrollRecord']['PayrollRecordSub'] as $key => $value){

      $objPHPExcel->getActiveSheet()->getStyle('A'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
      $objPHPExcel->getActiveSheet()->getStyle('A'.$rowNumber)->getFont()->setSize(8);
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$rowNumber,strval(($key + 1).'. '.strtoupper($value['full_name'])));
      $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getAlignment()->setWrapText(true);
      $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getFont()->setSize(8);
      $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
      $objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber,$value['position']);
      $objPHPExcel->getActiveSheet()->getStyle('F'.$rowNumber)->getFont()->setSize(8);
      $objPHPExcel->getActiveSheet()->getStyle('F'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('F'.$rowNumber,strval(fnumber($value['allowances'],2)));
      $objPHPExcel->getActiveSheet()->getStyle('I'.$rowNumber)->getFont()->setSize(8);
      $objPHPExcel->getActiveSheet()->getStyle('I'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('I'.$rowNumber,strval(fnumber($value['net_income'],2)));
      $objPHPExcel->getActiveSheet()->getStyle('J'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
      $objPHPExcel->getActiveSheet()->getStyle('J'.$rowNumber)->getFont()->setSize(8);
      $objPHPExcel->getActiveSheet()->setCellValue('J'.$rowNumber,strval($key + 1));

      $rowNumber ++;

    }

  }

  $rowNumber ++;

  $objPHPExcel->getActiveSheet()->getStyle('A'.$rowNumber)->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle('A'.$rowNumber)->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->getStyle('A'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('A'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->setCellValue('A'.$rowNumber,'TOTAL . . .');

  $objPHPExcel->getActiveSheet()->getStyle('F'.$rowNumber)->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->getStyle('F'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('F'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('F'.$rowNumber,strval(fnumber($data['PayrollRecord']['allowance'],2)));

  $objPHPExcel->getActiveSheet()->getStyle('I'.$rowNumber)->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->getStyle('I'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('I'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('I'.$rowNumber,strval(fnumber($data['PayrollRecord']['net'],2)));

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