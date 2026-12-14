<?php
  require_once 'PHPExcel-1.8/Classes/PHPExcel.php';
  require_once 'PHPExcel-1.8/Classes/PHPExcel/IOFactory.php';

  // Create new PHPExcel object
  $objPHPExcel = new PHPExcel();


  // Create a first sheet, representing HouseHold Profile
  $objPHPExcel->setActiveSheetIndex(0);
  $rowNumber = 3; 
  $ctr = 1;
  $rowNumbers = 0;
  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('A')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth("10");


  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('B')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth("23");

  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('C')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth("23");

  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('D')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth("23");

  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('E')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth("23");

  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('F')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth("23");

  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('G')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth("23");

  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('H')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth("23");

  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('I')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth("23");


  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('J')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth("23");

  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('K')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth("23");

  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('L')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth("23");

  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('M')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth("23");

  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('N')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth("23");

  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('O')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth("23");

  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('P')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth("23");

  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('Q')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth("23");


  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('R')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth("23");

  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('S')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth("23");

  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('T')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth("23");

  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('U')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth("23");

  $objPHPExcel->getActiveSheet()->getColumnDimensionByColumn('V')->setAutoSize(false);
  $objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth("23");

  $objPHPExcel->getActiveSheet()->setCellValue('A1','#');
  $objPHPExcel->getActiveSheet()->setCellValue('A2','');
  $objPHPExcel->getActiveSheet()->setCellValue('B1','Transaction Date');
  $objPHPExcel->getActiveSheet()->setCellValue('B2','');
  $objPHPExcel->getActiveSheet()->setCellValue('C1','Passbook No.');
  $objPHPExcel->getActiveSheet()->setCellValue('C2','');
  $objPHPExcel->getActiveSheet()->setCellValue('D1','Name of Member/Client');
  $objPHPExcel->getActiveSheet()->setCellValue('D2','');
  $objPHPExcel->getActiveSheet()->setCellValue('E1','CDV NO.');
  $objPHPExcel->getActiveSheet()->setCellValue('E2','');
  $objPHPExcel->getActiveSheet()->setCellValue('F1','Cash');
  $objPHPExcel->getActiveSheet()->setCellValue('F2','CR');
  $objPHPExcel->getActiveSheet()->setCellValue('G1','Share Capital');
  $objPHPExcel->getActiveSheet()->setCellValue('G2','DR');
  $objPHPExcel->getActiveSheet()->setCellValue('H1','Savings Deposit');
  $objPHPExcel->getActiveSheet()->setCellValue('H2','DR');
  $objPHPExcel->getActiveSheet()->setCellValue('I1','Special Savings Deposit');
  $objPHPExcel->getActiveSheet()->setCellValue('I2','DR');
  $objPHPExcel->getActiveSheet()->setCellValue('J1','Interest On Special Savings Deposit');
  $objPHPExcel->getActiveSheet()->setCellValue('J2','DR');
  $objPHPExcel->getActiveSheet()->setCellValue('K1','Members Benefit and Other Funds Payable');
  $objPHPExcel->getActiveSheet()->setCellValue('K2','DR');
  $objPHPExcel->getActiveSheet()->setCellValue('L1','Internet Cafe');
  $objPHPExcel->getActiveSheet()->setCellValue('L2','DR');
  $objPHPExcel->getActiveSheet()->setCellValue('M1','Loan');
  $objPHPExcel->getActiveSheet()->setCellValue('M2','');
  $objPHPExcel->getActiveSheet()->setCellValue('N1','Interest');
  $objPHPExcel->getActiveSheet()->setCellValue('N2','CR');
  $objPHPExcel->getActiveSheet()->setCellValue('O1','Service Fee');
  $objPHPExcel->getActiveSheet()->setCellValue('O2','CR');
  $objPHPExcel->getActiveSheet()->setCellValue('P1','Share Capital 1');
  $objPHPExcel->getActiveSheet()->setCellValue('P2','CR');
  $objPHPExcel->getActiveSheet()->setCellValue('Q1','Share Capital 2');
  $objPHPExcel->getActiveSheet()->setCellValue('Q2','CR');
  $objPHPExcel->getActiveSheet()->setCellValue('R1','Savings Deposit');
  $objPHPExcel->getActiveSheet()->setCellValue('R2','CR');
  $objPHPExcel->getActiveSheet()->setCellValue('S1','Sundry');
  $objPHPExcel->getActiveSheet()->setCellValue('S2','Particulars');
  $objPHPExcel->getActiveSheet()->setCellValue('T1','DR');
  $objPHPExcel->getActiveSheet()->setCellValue('T2','');
  $objPHPExcel->getActiveSheet()->setCellValue('U1','CR');
  $objPHPExcel->getActiveSheet()->setCellValue('U2','');

  if  (!empty($datas)) {
    foreach($datas as $data) { 

     $objPHPExcel->getActiveSheet()->getStyle('F:F')->getNumberFormat()->setFormatCode (PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00);
     $objPHPExcel->getActiveSheet()->getStyle('G:G')->getNumberFormat()->setFormatCode (PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00);
     $objPHPExcel->getActiveSheet()->getStyle('H:H')->getNumberFormat()->setFormatCode (PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00);
     $objPHPExcel->getActiveSheet()->getStyle('I:I')->getNumberFormat()->setFormatCode (PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00);
     $objPHPExcel->getActiveSheet()->getStyle('J:J')->getNumberFormat()->setFormatCode (PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00);
     $objPHPExcel->getActiveSheet()->getStyle('K:K')->getNumberFormat()->setFormatCode (PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00);
     $objPHPExcel->getActiveSheet()->getStyle('L:L')->getNumberFormat()->setFormatCode (PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00);
     $objPHPExcel->getActiveSheet()->getStyle('M:M')->getNumberFormat()->setFormatCode (PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00);
     $objPHPExcel->getActiveSheet()->getStyle('N:N')->getNumberFormat()->setFormatCode (PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00);
     $objPHPExcel->getActiveSheet()->getStyle('O:O')->getNumberFormat()->setFormatCode (PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00);
     $objPHPExcel->getActiveSheet()->getStyle('P:P')->getNumberFormat()->setFormatCode (PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00);
     $objPHPExcel->getActiveSheet()->getStyle('Q:Q')->getNumberFormat()->setFormatCode (PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00);
     $objPHPExcel->getActiveSheet()->getStyle('R:R')->getNumberFormat()->setFormatCode (PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00);
     $objPHPExcel->getActiveSheet()->getStyle('S:S')->getNumberFormat()->setFormatCode (PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00);
     $objPHPExcel->getActiveSheet()->getStyle('U:U')->getNumberFormat()->setFormatCode (PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00);
      $objPHPExcel->getActiveSheet()->getStyle('B:B')->getNumberFormat()->setFormatCode (PHPExcel_Style_NumberFormat::FORMAT_DATE_DATETIME);

      $objPHPExcel->getActiveSheet()->setCellValue('A'.$rowNumber,$ctr);
      $objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber,fdate($data['date'], 'm/d/Y'));
      $objPHPExcel->getActiveSheet()->setCellValue('C'.$rowNumber,$data['passbook']);
      $objPHPExcel->getActiveSheet()->setCellValue('D'.$rowNumber,$data['name']);
      $objPHPExcel->getActiveSheet()->setCellValue('E'.$rowNumber,$data['code_temp']);
      $objPHPExcel->getActiveSheet()->setCellValue('F'.$rowNumber,number_format($data['cash'],2,'.',''));
      $objPHPExcel->getActiveSheet()->setCellValue('G'.$rowNumber,number_format($data['share'],2,'.',''));
      $objPHPExcel->getActiveSheet()->setCellValue('H'.$rowNumber,number_format($data['saving']['debit'],2,'.',''));
      $objPHPExcel->getActiveSheet()->setCellValue('I'.$rowNumber,number_format($data['special'],2,'.',''));
      $objPHPExcel->getActiveSheet()->setCellValue('J'.$rowNumber,number_format(@$data['intspecial'],2,'.',''));
      $objPHPExcel->getActiveSheet()->setCellValue('K'.$rowNumber,number_format($data['benefit'],2,'.',''));
      $objPHPExcel->getActiveSheet()->setCellValue('L'.$rowNumber,number_format(@$data['cafe'],2,'.',''));
      $objPHPExcel->getActiveSheet()->setCellValue('M'.$rowNumber,number_format($data['loan'],2,'.',''));
      $objPHPExcel->getActiveSheet()->setCellValue('N'.$rowNumber,number_format($data['interest'],2,'.',''));
      $objPHPExcel->getActiveSheet()->setCellValue('O'.$rowNumber,number_format($data['service'],2,'.',''));

    if(!empty($data['final_share'])){
      foreach ($data['final_share'] as $keys => $final_shares) {
        $objPHPExcel->getActiveSheet()->setCellValue('P'.$rowNumber,$final_shares['loan_fee_id'] == 7 ? number_format($final_shares['amount'],2,'.','') : '');
        $objPHPExcel->getActiveSheet()->setCellValue('Q'.$rowNumber,$final_shares['loan_fee_id'] == 13 ? number_format($final_shares['amount'],2,'.','') : '');
      }
    }
    $objPHPExcel->getActiveSheet()->setCellValue('R'.$rowNumber,number_format($data['saving']['credit'],2,'.',''));
    $asd = $rowNumber;
    foreach ($data['sundry'] as $key => $sundry_titles) {

      $objPHPExcel->getActiveSheet()->setCellValue('S'.$asd,@$sundry_titles);
      $asd++;
      // $rowNumber++;
     
    }

    $sad = $asd - 1;
    foreach (array_reverse($data['sundry_debit'])as $keys => $sundry_debits) {
      $objPHPExcel->getActiveSheet()->setCellValue('T'.$sad,$sundry_debits['debit'] > 0 ? number_format($sundry_debits['debit'],2,'.','')  : 0);
      $sad--;
      $rowNumber++;
    }

    $sads = $asd - 1;

    foreach (array_reverse($data['sundry_credit']) as $keyss => $sundry_credits) {
      $objPHPExcel->getActiveSheet()->setCellValue('U'.$sads,@$sundry_credits['credit'] > 0 ? number_format($sundry_credits['credit'],2,'.','')  : 0);
      $sads--;
      // $rowNumber++;
  
    }
    $rowNumber++;
    $ctr++;
  }
  
}

  $cell_name = "A" .$rowNumber;
  $objPHPExcel->getActiveSheet()->getStyle( $cell_name )->getFont()->setBold( true );

  $objPHPExcel->getActiveSheet()->setCellValue('A'.$rowNumber,'TOTAL');
  $objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber,'');
  $objPHPExcel->getActiveSheet()->setCellValue('C'.$rowNumber,'');
  $objPHPExcel->getActiveSheet()->setCellValue('D'.$rowNumber,'');
  $objPHPExcel->getActiveSheet()->setCellValue('E'.$rowNumber,'');
  $objPHPExcel->getActiveSheet()->setCellValue('F'.$rowNumber,number_format($total['totalcash'],2,'.',''));
  $objPHPExcel->getActiveSheet()->setCellValue('G'.$rowNumber,number_format($total['totalshare'],2,'.',''));
  $objPHPExcel->getActiveSheet()->setCellValue('H'.$rowNumber,number_format($total['totalsavings'],2,'.',''));
  $objPHPExcel->getActiveSheet()->setCellValue('I'.$rowNumber,number_format($total['totalspecial'],2,'.',''));
  $objPHPExcel->getActiveSheet()->setCellValue('J'.$rowNumber,number_format($total['totalinterestspecial'],2,'.',''));
  $objPHPExcel->getActiveSheet()->setCellValue('K'.$rowNumber,number_format($total['totalbene'],2,'.',''));
  $objPHPExcel->getActiveSheet()->setCellValue('L'.$rowNumber,number_format($total['totalinter'],2,'.',''));
  $objPHPExcel->getActiveSheet()->setCellValue('M'.$rowNumber,number_format($total['totalloans'],2,'.',''));
  $objPHPExcel->getActiveSheet()->setCellValue('N'.$rowNumber,number_format($total['totalinterest'],2,'.',''));
  $objPHPExcel->getActiveSheet()->setCellValue('O'.$rowNumber,number_format($total['totalservice'],2,'.',''));
  $objPHPExcel->getActiveSheet()->setCellValue('P'.$rowNumber,number_format($total['totalshare1'],2,'.',''));
  $objPHPExcel->getActiveSheet()->setCellValue('Q'.$rowNumber,number_format($total['totalshare2'],2,'.',''));
  $objPHPExcel->getActiveSheet()->setCellValue('R'.$rowNumber,number_format($total['totalsavings1'],2,'.',''));
  $objPHPExcel->getActiveSheet()->setCellValue('S'.$rowNumber,'');
  $objPHPExcel->getActiveSheet()->setCellValue('T'.$rowNumber,number_format($total['totaldebit'],2,'.',''));
  $objPHPExcel->getActiveSheet()->setCellValue('U'.$rowNumber,number_format($total['totalcredit'],2,'.',''));

// Rename sheet
$objPHPExcel->getActiveSheet()->setTitle('CASH DISBURSEMENT JOURNAL');

// Redirect output to a client’s web browser (Excel5)
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename=cash_disbursement.xls');
header('Cache-Control: max-age=0');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');