<?php 

  if(!empty($data['PayrollRecord']['PayrollRecordSub'])){

    $delimiter = ","; 

    $filename = "Landbank.csv"; 
     
    // Create a file pointer 
    $f = fopen('php://memory', 'w'); 
     
     
    // Output each row of the data, format line as csv and write to file pointer 
    foreach ($data['PayrollRecord']['PayrollRecordSub'] as $key => $row) { 

      $lineData = array(strval(@$row['Employee']['BankAccount']['account_number']), @$row['Employee']['BankAccount']['account_name'], fnumber(@$row['net_income'],2)); 

      fputcsv($f, $lineData, $delimiter); 

    } 
     
    // Move back to beginning of file 
    fseek($f, 0); 
     
    // Set headers to download file rather than displayed 
    header('Content-Type: text/csv'); 
    header('Content-Disposition: attachment; filename="' . $filename . '";'); 
     
    //output all remaining data on a file pointer 
    fpassthru($f); 

  }
   
  exit; 
 
?>