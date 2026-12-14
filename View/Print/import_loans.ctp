<?php

  App::Import('ConnectionManager');

  $ds = ConnectionManager::getDataSource('default');

  $dsc = $ds->config;

  $connect = mysqli_connect($dsc['host'], $dsc['login'],$dsc['password'],$dsc['database']);

  $output = '';

  $last_id = '';

  $electric_id = '';


  if(isset($_POST["import"])){

    $tmp = explode('.', $_FILES["excel"]["name"]);

    $extension = end($tmp);

    $allowed_extension = array("xls", "xlsx", "csv");

    if(in_array($extension, $allowed_extension)){

      $file = $_FILES["excel"]["tmp_name"];

      include("PHPExcel-1.8/Classes/PHPExcel/IOFactory.php");

      $objPHPExcel = PHPExcel_IOFactory::load($file);
   
      $output .= "

      <label class='text-success'>Data Inserted</label><br />

      <div class='col-md-12' style='width:100%;height:50%; overflow-y:auto;'>

        <table class='table table-bordered'> 

          <tr>

            <th> # </th>

            <th> REFERENCE # </th>

            <th> EMPLOYEE NUMBER </th>

            <th> DATE GRANTED <br> (YYYY-MM-DD) </th>

            <th> DUE DATE <br> (YYYY-MM-DD) </th>

            <th> LOAN TYPE </th>

            <th> TERMS(MONTHS) </th>

            <th> LOAN AMOUNT </th>

            <th> DEDUCTION <br> (FIRST PERIOD) </th>

            <th> DEDUCTION <br> (SECOND PERIOD) </th>

          </tr>

      ";

      $counter = 0;

      foreach ($objPHPExcel->getWorksheetIterator() as $worksheet){

        $worksheetTitle = $worksheet->getTitle();

        $highestColumn = $worksheet->getHighestColumn();

        $highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);

        // expects same number of row records for all columns

        $highestRow = $worksheet->getHighestRow();

        for($col = 0; $col < $highestColumnIndex; $col++){

          $cell = $worksheet->getCellByColumnAndRow($col, 1);

          $val = $cell->getValue();

          if($val == '#'){

            $countColumn = $col;

          }else if($val == 'EMPLOYEE NUMBER'){

            $employeeNumberColumn = $col;

          }else if($val == 'DATE GRANTED (YYYY-MM-DD)'){

            $dateGrantedColumn = $col;

          }else if($val == 'DUE DATE (YYYY-MM-DD)'){

            $dueDateColumn = $col;

          }else if($val == 'LOAN TYPE'){

            $loanTypeColumn = $col;

          }else if($val == 'TERMS(MONTHS)'){

            $termsColumn = $col;

          }else if($val == 'LOAN AMOUNT'){

            $loanAmountColumn = $col;

          }else if($val == 'DEDUCTION (FIRST PERIOD)'){

            $deductionFirstColumn = $col;

          }else if($val == 'DEDUCTION (SECOND PERIOD)'){

            $deductionSecondColumn = $col;

          }

        }

        if ($worksheetTitle == 'Employee Loans') {

          $highestRow = $worksheet->getHighestRow();

          for($row=2;$row <= $highestRow;$row++){

            $counter += 1;

            $output .= "<tr>";

            $sql = "

              SELECT 

                Loan.*

              FROM 

                loans as Loan

            ";

            $result = mysqli_query($connect,$sql);

            $rowcount = mysqli_num_rows($result);

            $code = 'LN-' . str_pad($rowcount + 1, 5, "0", STR_PAD_LEFT);

            $employee_number = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($employeeNumberColumn, $row)->getValue());

            $date_granted = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($dateGrantedColumn, $row)->getValue());

            $due_date = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($dueDateColumn, $row)->getValue());

            $loan_type = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($loanTypeColumn, $row)->getValue());

            $terms = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($termsColumn, $row)->getValue());

            $loan_amount = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($loanAmountColumn, $row)->getValue());

            $deduction_first = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($deductionFirstColumn, $row)->getValue());

            $deduction_second = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($deductionSecondColumn, $row)->getValue());

            $employee = cquery("

              SELECT 

                Employee.*

              FROM

                employees as Employee

              WHERE

                Employee.visible = true and

                Employee.employeeNumber = '$employee_number'

            ");

            $employee_id = $employee['employee_id'];

            $cdate = date("Y-m-d h:i:s A");

            $user_id = $this->Session->read('Auth.User.id');

            $query = "INSERT INTO loans(

                code,

                employee_id,

                date,

                due_date,

                loan_type_id,

                months,

                amount,

                deduct,

                deduct_two,

                created,

                modified

              ) VALUES 

              (

                '".$code."',

                '".$employee_id."',

                '".$date_granted."',

                '".$due_date."',

                '".$loan_type."',

                '".$terms."',

                '".$loan_amount."',

                '".$deduction_first."',

                '".$deduction_second."',

                '".$cdate."',

                '".$cdate."'

              )

            ";

            $connect->query($query);

            $output .= '<td>'.$counter.'</td>';
  
            $output .= '<td>'.$code.'</td>';

            $output .= '<td>'.$employee_number.'</td>';

            $output .= '<td>'.$date_granted.'</td>';

            $output .= '<td>'.$due_date.'</td>';

            $output .= '<td>'.$loan_type.'</td>';

            $output .= '<td>'.$terms.'</td>';

            $output .= '<td>'.($loan_amount > 0 ? fnumber($loan_amount,2) : '0.00').'</td>';

            $output .= '<td>'.($deduction_first > 0 ? fnumber($deduction_first,2) : '0.00').'</td>';

            $output .= '<td>'.($deduction_second > 0 ? fnumber($deduction_second,2) : '0.00').'</td>';

            $output .= '</tr>';

          }

        }

        $output .= '</table>';

        $output .= '</div>';

      }

    }else{

      $output = '<label class="text-danger">Invalid File</label>'; //if non excel file then

    }

  }

?>
<html>

 <head>

  <title>IMPORT EMPLOYEE LOANS</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.js">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <style>
    body{
      margin:0;
      padding:0;
      background-color:#f1f1f1;
    }
    .box{
      width:80%;
      border:1px solid #ccc;
      background-color:#fff;
      border-radius:5px;
      margin-top:100px;
    }
  </style>
 </head>
 <body>

  <div class="container box">

    <h3 align="center"> IMPORT EMPLOYEE LOANS </h3><br/>

    <form method="post" enctype="multipart/form-data">

      <label>Select Excel File</label>

      <input type="file" name="excel"/>

      <br/>

      <input type="submit" name="import" class="btn btn-info" value="Import" />

    </form>

   <br/><br/>

   <?php

    echo $output;

   ?>

  </div>

 </body>

</html>
