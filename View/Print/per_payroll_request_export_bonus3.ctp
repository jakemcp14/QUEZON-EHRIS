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
  $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('X')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(15);
  $objPHPExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(15);
  $objPHPExcel->getActiveSheet()->getColumnDimension('AA')->setWidth(15);

  $objPHPExcel->getDefaultStyle()->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getDefaultStyle()->getFont()->setName('Arial');


  $objPHPExcel->getActiveSheet()->getStyle('A1:AA1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('A1:AA1');
  $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(14);
  $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->setCellValue('A1','G E N E R A L  P A Y R O L L');

  $objPHPExcel->getActiveSheet()->getStyle('A2:AA2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('A2:AA2');
  $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setSize(12);
  $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('A2')->getFont()->setUnderline(true);
  $objPHPExcel->getActiveSheet()->setCellValue('A2','NATIONAL AUTHORITY FOR CHILD CARE');

  $objPHPExcel->getActiveSheet()->getStyle('A3:AA3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('A3:AA3');
  $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setSize(10);
  $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(false);
  $objPHPExcel->getActiveSheet()->setCellValue('A3','Agency');

  $objPHPExcel->getActiveSheet()->getStyle('A4:AA4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('A4:AA4');
  $objPHPExcel->getActiveSheet()->getStyle("A4")->getFont()->setSize(10);
  $objPHPExcel->getActiveSheet()->getStyle("A4")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->setCellValue('A4',fdate($data['PayrollRecord']['startDate'],'F d').'-'.fdate($data['PayrollRecord']['endDate'],'d, Y'));

  $objPHPExcel->getActiveSheet()->getStyle('A5:AA5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('A5:AA5');
  $objPHPExcel->getActiveSheet()->getStyle("A5")->getFont()->setSize(10);
  $objPHPExcel->getActiveSheet()->getStyle("A5")->getFont()->setBold(false);
  $objPHPExcel->getActiveSheet()->setCellValue('A5','Period');

  $objPHPExcel->getActiveSheet()->getStyle('A7:AA7')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
  $objPHPExcel->getActiveSheet()->mergeCells('A7:AA7');
  $objPHPExcel->getActiveSheet()->getStyle("A7")->getFont()->setSize(10);
  $objPHPExcel->getActiveSheet()->getStyle("A7")->getFont()->setBold(false);

  $objPHPExcel->getActiveSheet()->getStyle("A7")->getAlignment()->setHorizontal(\PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
  $objPHPExcel->getActiveSheet()->setCellValue('A7','We acknowledge receipt of cash shown opposite our name as full compensation for services rendered for the period covered. Collective Negotiation Agreement (C.N.A) Incentives chargeable againts agency Actual savings of CY 2022.');

  $objPHPExcel->getActiveSheet()->getStyle('G8:X8')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('G8:X8');
  $objPHPExcel->getActiveSheet()->getStyle("G8")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->getStyle("G8")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->setCellValue('G8','D E D U C T I O N S');
  $objPHPExcel->getActiveSheet()->getStyle('A9:A10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('A9:A10');
  $objPHPExcel->getActiveSheet()->getStyle("A9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('A9','No.');
  $objPHPExcel->getActiveSheet()->getStyle('B9:B10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('B9:B10');
  $objPHPExcel->getActiveSheet()->getStyle("B9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('B9','Name');
  $objPHPExcel->getActiveSheet()->getStyle('C9:C10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('C9:C10');
  $objPHPExcel->getActiveSheet()->getStyle('C9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("C9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('C9','Position');
  $objPHPExcel->getActiveSheet()->getStyle('D9:D10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('D9:D10');
  $objPHPExcel->getActiveSheet()->getStyle('D9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("D9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('D9','Employee No.');
  $objPHPExcel->getActiveSheet()->getStyle('E9:E10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('E9:E10');
  $objPHPExcel->getActiveSheet()->getStyle('E9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("E9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('E9','Monthly Salary');
  $objPHPExcel->getActiveSheet()->getStyle('F9:F10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('F9:F10');
  $objPHPExcel->getActiveSheet()->getStyle('F9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("F9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('F9',$data['PayrollRecord']['pay_type_value']);
  $objPHPExcel->getActiveSheet()->getStyle('G9:G10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('G9:G10');
  $objPHPExcel->getActiveSheet()->getStyle('G9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("G9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('G9','W/HOLDING TAX');
  $objPHPExcel->getActiveSheet()->getStyle('H9:H10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('H9:H10');
  $objPHPExcel->getActiveSheet()->getStyle('H9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("H9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('H9','HEALTH CARD PROVIDER');
  $objPHPExcel->getActiveSheet()->getStyle('I9:I10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('I9:I10');
  $objPHPExcel->getActiveSheet()->getStyle('I9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("I9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('I9','GSIS L & R');
  $objPHPExcel->getActiveSheet()->getStyle('J9:J10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('J9:J10');
  $objPHPExcel->getActiveSheet()->getStyle('J9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("J9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('J9','PAG-IBIG 1');
  $objPHPExcel->getActiveSheet()->getStyle('K9:K10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('K9:K10');
  $objPHPExcel->getActiveSheet()->getStyle('K9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("K9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('K9','GSIS - POLICY LOAN');
  $objPHPExcel->getActiveSheet()->getStyle('L9:L10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('L9:L10');
  $objPHPExcel->getActiveSheet()->getStyle('L9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("L9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('L9','GSIS-GFAL');
  $objPHPExcel->getActiveSheet()->getStyle('M9:M10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('M9:M10');
  $objPHPExcel->getActiveSheet()->getStyle('M9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("M9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('M9','GSIS-SALARY/ CONSO LOAN');
  $objPHPExcel->getActiveSheet()->getStyle('N9:N10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('N9:N10');
  $objPHPExcel->getActiveSheet()->getStyle('N9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("N9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('N9','GSIS CL/EL');
  $objPHPExcel->getActiveSheet()->getStyle('O9:O10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('O9:O10');
  $objPHPExcel->getActiveSheet()->getStyle('O9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("O9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('O9','GSIS MPL');
  $objPHPExcel->getActiveSheet()->getStyle('P9:P10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('P9:P10');
  $objPHPExcel->getActiveSheet()->getStyle('P9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("P9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('P9','GSIS Computer Loan');
  $objPHPExcel->getActiveSheet()->getStyle('Q9:Q10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('Q9:Q10');
  $objPHPExcel->getActiveSheet()->getStyle('Q9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("Q9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('Q9','Pag-IBIG MPL');
  $objPHPExcel->getActiveSheet()->getStyle('R9:R10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('R9:R10');
  $objPHPExcel->getActiveSheet()->getStyle('R9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("R9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('R9','PAG-IBIG 2');
  $objPHPExcel->getActiveSheet()->getStyle('S9:S10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('S9:S10');
  $objPHPExcel->getActiveSheet()->getStyle('S9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("S9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('S9','ICABEA Monthly Dues');
  $objPHPExcel->getActiveSheet()->getStyle('T9:T10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('T9:T10');
  $objPHPExcel->getActiveSheet()->getStyle('T9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("T9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('T9','Provident Loan');
  $objPHPExcel->getActiveSheet()->getStyle('U9:U10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('U9:U10');
  $objPHPExcel->getActiveSheet()->getStyle('U9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("U9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('U9','Provident Fund');
  $objPHPExcel->getActiveSheet()->getStyle('V9:V10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('V9:V10');
  $objPHPExcel->getActiveSheet()->getStyle('V9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("V9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('V9','ICABEA Multi-Purpose Loan');
  $objPHPExcel->getActiveSheet()->getStyle('W9:W10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('W9:W10');
  $objPHPExcel->getActiveSheet()->getStyle('W9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("W9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('W9','Load Disallowance');
  $objPHPExcel->getActiveSheet()->getStyle('X9:X10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('X9:X10');
  $objPHPExcel->getActiveSheet()->getStyle('X9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("X9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('X9','INSULAR LIFE');
  $objPHPExcel->getActiveSheet()->getStyle('Y9:Y10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('Y9:Y10');
  $objPHPExcel->getActiveSheet()->getStyle('Y9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("Y9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('Y9','Total Deduction');
  $objPHPExcel->getActiveSheet()->getStyle('Z9:Z10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('Z9:Z10');
  $objPHPExcel->getActiveSheet()->getStyle('Z9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("Z9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('Z9','Net Amount Due');
  $objPHPExcel->getActiveSheet()->getStyle('AA9:AA10')->getAlignment()->setVertical(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('AA9:AA10');
  $objPHPExcel->getActiveSheet()->getStyle('AA9')->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle("AA9")->getFont()->setSize(8);
  $objPHPExcel->getActiveSheet()->setCellValue('AA9','Signature of Recipient');

  $rowNumber = 11;

  if(!empty($data['PayrollRecord']['PayrollRecordSub'])){
      
    foreach ($data['PayrollRecord']['PayrollRecordSub'] as $key => $value){

      $objPHPExcel->getActiveSheet()->getStyle('A'.$rowNumber)->getFont()->setSize(7);
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$rowNumber,strval($key + 1));
      $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getAlignment()->setWrapText(true);
      $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
      $objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber,$value['full_name']);
      $objPHPExcel->getActiveSheet()->mergeCells('C'.$rowNumber.':'.'D'.$rowNumber);
      $objPHPExcel->getActiveSheet()->getStyle('C'.$rowNumber)->getAlignment()->setWrapText(true);
      $objPHPExcel->getActiveSheet()->getStyle('C'.$rowNumber)->getFont()->setSize(8);
      $objPHPExcel->getActiveSheet()->getStyle('C'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
      $objPHPExcel->getActiveSheet()->setCellValue('C'.$rowNumber,$value['position']);
      $objPHPExcel->getActiveSheet()->getStyle('E'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('E'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('E'.$rowNumber,$value['rate_per_month'] > 0 ? strval(fnumber($value['rate_per_month'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('F'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('F'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('F'.$rowNumber,$value['allowances'] > 0 ? strval(fnumber($value['allowances'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('G'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('G'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('G'.$rowNumber,$value['tax'] > 0 ? strval(fnumber($value['tax'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('H'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('H'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('H'.$rowNumber,$value['card_provider'] > 0 ? strval(fnumber($value['card_provider'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('I'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('I'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('I'.$rowNumber,$value['gsis'] > 0 ? strval(fnumber($value['gsis'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('J'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('J'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('J'.$rowNumber,$value['pag_ibig'] > 0 ? strval(fnumber($value['pag_ibig'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('K'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('K'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('K'.$rowNumber,$value['gsis_policy_loan'] > 0 ? strval(fnumber($value['gsis_policy_loan'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('L'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('L'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('L'.$rowNumber,$value['gsis_gfal'] > 0 ? strval(fnumber($value['gsis_gfal'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('M'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('M'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('M'.$rowNumber,$value['gsis_conso_loan'] > 0 ? strval(fnumber($value['gsis_conso_loan'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('N'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('N'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('N'.$rowNumber,$value['gsis_cl_el'] > 0 ? strval(fnumber($value['gsis_cl_el'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('O'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('O'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('O'.$rowNumber,$value['gsis_mpl'] > 0 ? strval(fnumber($value['gsis_mpl'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('P'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('P'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('P'.$rowNumber,$value['gsis_cl'] > 0 ? strval(fnumber($value['gsis_cl'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('Q'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('Q'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('Q'.$rowNumber,$value['pagibig_mpl'] > 0 ? strval(fnumber($value['pagibig_mpl'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('R'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('R'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('R'.$rowNumber,$value['pagibig_two'] > 0 ? strval(fnumber($value['pagibig_two'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('S'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('S'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('S'.$rowNumber,$value['icabea_mdues'] > 0 ? strval(fnumber($value['icabea_mdues'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('T'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('T'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('T'.$rowNumber,$value['provident_loan'] > 0 ? strval(fnumber($value['provident_loan'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('U'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('U'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('U'.$rowNumber,$value['provident_fund'] > 0 ? strval(fnumber($value['provident_fund'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('V'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('V'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('V'.$rowNumber,$value['icabea_loan'] > 0 ? strval(fnumber($value['icabea_loan'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('W'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('W'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('W'.$rowNumber,$value['load_disallowance'] > 0 ? strval(fnumber($value['load_disallowance'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('X'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('X'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('X'.$rowNumber,$value['insular_life'] > 0 ? strval(fnumber($value['insular_life'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('Y'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('Y'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('Y'.$rowNumber,$value['deduction'] > 0 ? strval(fnumber($value['deduction'],2)) : '');
      $objPHPExcel->getActiveSheet()->getStyle('Z'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('Z'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('Z'.$rowNumber,strval(fnumber($value['net_income'],2)));
      $objPHPExcel->getActiveSheet()->getStyle('AA'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->getStyle('AA'.$rowNumber)->getFont()->setSize(7);
      $objPHPExcel->getActiveSheet()->setCellValue('AA'.$rowNumber,strval($key + 1));

      $rowNumber ++;

      $objPHPExcel->getActiveSheet()->getStyle('Z'.$rowNumber)->getFont()->setSize(12);
      $objPHPExcel->getActiveSheet()->getStyle('Z'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
      $objPHPExcel->getActiveSheet()->setCellValue('Z'.$rowNumber,'');

      $rowNumber ++;

    }

  }

  $rowNumber ++;

  $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getAlignment()->setWrapText(true);
  $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber,'TOTAL . . .');

  $objPHPExcel->getActiveSheet()->getStyle('E'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('E'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('E'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('E'.$rowNumber,$data['PayrollRecord']['gross'] > 0 ?strval(fnumber($data['PayrollRecord']['gross'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('F'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('F'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('F'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('F'.$rowNumber,$data['PayrollRecord']['allowance'] > 0 ?strval(fnumber($data['PayrollRecord']['allowance'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('G'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('G'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('G'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('G'.$rowNumber,$total['tax'] > 0 ?strval(fnumber($total['tax'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('H'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('H'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('H'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('H'.$rowNumber,$data['PayrollRecord']['card_provider'] > 0 ?strval(fnumber($data['PayrollRecord']['card_provider'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('I'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('I'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('I'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('I'.$rowNumber,$total['gsis'] > 0 ?strval(fnumber($total['gsis'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('J'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('J'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('J'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('J'.$rowNumber,$total['pag_ibig'] > 0 ?strval(fnumber($total['pag_ibig'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('K'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('K'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('K'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('K'.$rowNumber,$total['Totalgsis_policy_loan'] > 0 ?strval(fnumber($total['Totalgsis_policy_loan'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('L'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('L'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('L'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('L'.$rowNumber,$total['Totalgsis_gfal'] > 0 ?strval(fnumber($total['Totalgsis_gfal'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('M'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('M'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('M'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('M'.$rowNumber,$total['Totalgsis_conso_loan'] > 0 ?strval(fnumber($total['Totalgsis_conso_loan'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('N'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('N'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('N'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('N'.$rowNumber,$total['Totalgsis_cl_el'] > 0 ?strval(fnumber($total['Totalgsis_cl_el'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('O'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('O'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('O'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('O'.$rowNumber,$total['Totalgsis_mpl'] > 0 ?strval(fnumber($total['Totalgsis_mpl'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('P'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('P'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('P'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('P'.$rowNumber,$total['Totalgsis_cl'] > 0 ?strval(fnumber($total['Totalgsis_cl'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('Q'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('Q'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('Q'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('Q'.$rowNumber,$total['Totalpagibig_mpl'] > 0 ?strval(fnumber($total['Totalpagibig_mpl'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('R'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('R'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('R'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('R'.$rowNumber,$total['Totalpagibig_mpl'] > 0 ?strval(fnumber($total['Totalpagibig_mpl'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('S'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('S'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('S'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('S'.$rowNumber,$total['Totalicabea_mdues'] > 0 ?strval(fnumber($total['Totalicabea_mdues'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('T'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('T'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('T'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('T'.$rowNumber,$total['Totalprovident_loan'] > 0 ?strval(fnumber($total['Totalprovident_loan'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('U'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('U'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('U'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('U'.$rowNumber,$total['Totalprovident_fund'] > 0 ?strval(fnumber($total['Totalprovident_fund'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('V'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('V'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('V'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('V'.$rowNumber,$total['Totalicabea_loan'] > 0 ?strval(fnumber($total['Totalicabea_loan'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('W'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('W'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('W'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('W'.$rowNumber,$total['Totalload_disallowance'] > 0 ?strval(fnumber($total['Totalload_disallowance'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('X'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('X'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('X'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('X'.$rowNumber,$total['Totalinsular_life'] > 0 ?strval(fnumber($total['Totalinsular_life'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('Y'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('Y'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('Y'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('Y'.$rowNumber,$total['Totaldeduction'] > 0 ?strval(fnumber($total['Totaldeduction'],2)) : '');

  $objPHPExcel->getActiveSheet()->getStyle('Z'.$rowNumber)->getFont()->setSize(11);
  $objPHPExcel->getActiveSheet()->getStyle('Z'.$rowNumber)->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle('Z'.$rowNumber)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
  $objPHPExcel->getActiveSheet()->setCellValue('Z'.$rowNumber,strval(fnumber($total['Totalnet_income'],2)));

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