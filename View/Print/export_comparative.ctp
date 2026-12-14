<?php
  require_once 'PHPExcel-1.8/Classes/PHPExcel.php';
  require_once 'PHPExcel-1.8/Classes/PHPExcel/IOFactory.php';

  // Create new PHPExcel object
  $objPHPExcel = new PHPExcel();

  // Create a first sheet, representing HouseHold Profile
  $objPHPExcel->setActiveSheetIndex(0);
  $rowNumber = 4; 

  $objPHPExcel->getActiveSheet()->mergeCells('A1:K1');
  $objPHPExcel->getActiveSheet()->setCellValue('A1',$response['prev_year']);
  $objPHPExcel->getActiveSheet()->mergeCells('A2:A3');
  $objPHPExcel->getActiveSheet()->setCellValue('A2','MONTH');
  $objPHPExcel->getActiveSheet()->setCellValue('B2',$response['total_last']['first'] > 0 ? fnumber($response['total_last']['first'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('C2',$response['total_last']['second'] > 0 ? fnumber($response['total_last']['second'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('D2',$response['total_last']['third'] > 0 ? fnumber($response['total_last']['third'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('E2',$response['total_last']['forth'] > 0 ? fnumber($response['total_last']['forth'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('F2',$response['total_last']['fifth'] > 0 ? fnumber($response['total_last']['fifth'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('G2',$response['total_last']['sixth'] > 0 ? fnumber($response['total_last']['sixth'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('H2',$response['total_last']['seventh'] > 0 ? fnumber($response['total_last']['seventh'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('I2',$response['total_last']['eight'] > 0 ? fnumber($response['total_last']['eight'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('J2',$response['total_last']['nine'] > 0 ? fnumber($response['total_last']['nine'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('K2',$response['total_last']['ten'] > 0 ? fnumber($response['total_last']['ten'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('B3','BUSINESS TAX');
  $objPHPExcel->getActiveSheet()->setCellValue('C3','MAYORS PERMIT');
  $objPHPExcel->getActiveSheet()->setCellValue('D3','OCCUPATION FEE');
  $objPHPExcel->getActiveSheet()->setCellValue('E3','WEIGHT & MEASURE');
  $objPHPExcel->getActiveSheet()->setCellValue('F3','HEALTH FEE');
  $objPHPExcel->getActiveSheet()->setCellValue('G3','ZONING/LOCATION');
  $objPHPExcel->getActiveSheet()->setCellValue('H3','GARBAGE FEE');
  $objPHPExcel->getActiveSheet()->setCellValue('I3','FINES & PENALTIES');
  $objPHPExcel->getActiveSheet()->setCellValue('J3','OTHER FEES');
  $objPHPExcel->getActiveSheet()->setCellValue('K3','TOTAL');
  foreach($response['data'] as $key => $data) { 

    $objPHPExcel->getActiveSheet()->setCellValue('A'.$rowNumber,$data['month']);
    $objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber,$data['totalTax'] > 0 ?fnumber($data['totalTax'],2) : '0.00');
    $objPHPExcel->getActiveSheet()->setCellValue('C'.$rowNumber,$data['totalMfee'] > 0 ?fnumber($data['totalMfee'],2) : '0.00');
    $objPHPExcel->getActiveSheet()->setCellValue('D'.$rowNumber,$data['totalOccupation'] > 0 ?fnumber($data['totalOccupation'],2) : '0.00');
    $objPHPExcel->getActiveSheet()->setCellValue('E'.$rowNumber,$data['totalWeight'] > 0 ?fnumber($data['totalWeight'],2) : '0.00');
    $objPHPExcel->getActiveSheet()->setCellValue('F'.$rowNumber,$data['totalParking'] > 0 ?fnumber($data['totalParking'],2) : '0.00');
    $objPHPExcel->getActiveSheet()->setCellValue('G'.$rowNumber,$data['totalZoning'] > 0 ?fnumber($data['totalZoning'],2) : '0.00');
    $objPHPExcel->getActiveSheet()->setCellValue('H'.$rowNumber,$data['totalGarbage'] > 0 ?fnumber($data['totalGarbage'],2) : '0.00');
    $objPHPExcel->getActiveSheet()->setCellValue('I'.$rowNumber,$data['totalPen'] > 0 ?fnumber($data['totalPen'],2) : '0.00');
    $objPHPExcel->getActiveSheet()->setCellValue('J'.$rowNumber,$data['totalOther'] > 0 ?fnumber($data['totalOther'],2) : '0.00');
    $objPHPExcel->getActiveSheet()->setCellValue('K'.$rowNumber,$data['total'] > 0 ?fnumber($data['total'],2) : '0.00');
    $rowNumber++;
  }
  $objPHPExcel->getActiveSheet()->setCellValue('A'.$rowNumber,'TOTAL');
  $objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber,$response['total']['firstTotal'] > 0 ?fnumber($response['total']['firstTotal'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('C'.$rowNumber,$response['total']['secondTotal'] > 0 ?fnumber($response['total']['secondTotal'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('D'.$rowNumber,$response['total']['thirdTotal'] > 0 ?fnumber($response['total']['thirdTotal'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('E'.$rowNumber,$response['total']['forthTotal'] > 0 ?fnumber($response['total']['forthTotal'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('F'.$rowNumber,$response['total']['fifthTotal'] > 0 ?fnumber($response['total']['fifthTotal'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('G'.$rowNumber,$response['total']['sixthTotal'] > 0 ?fnumber($response['total']['sixthTotal'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('H'.$rowNumber,$response['total']['seventhTotal'] > 0 ?fnumber($response['total']['seventhTotal'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('I'.$rowNumber,$response['total']['eightTotal'] > 0 ?fnumber($response['total']['eightTotal'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('J'.$rowNumber,$response['total']['nineTotal'] > 0 ?fnumber($response['total']['nineTotal'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setCellValue('K'.$rowNumber,$response['total']['tenTotal'] > 0 ?fnumber($response['total']['tenTotal'],2) : '0.00');
  $objPHPExcel->getActiveSheet()->setTitle('Comparative Report');
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment;filename="ComparativeReport.xls"');
  header('Cache-Control: max-age=0');
  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
  $objWriter->save('php://output');
?>