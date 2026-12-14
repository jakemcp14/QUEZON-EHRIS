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

            <th> EMPLOYEE NUMBER </th>

            <th> BIR </th>

            <th> PAGIBIG </th>

            <th> PHILHEALTH </th>

            <th> GSIS </th>

            <th> SSS </th>

            <th> REMARKS </th>

            <th> EFFECTIVITY DATE </th>

            <th> DEDUCTION TYPE </th>

            <th> AMOUNT </th>

            <th> NOTE </th>

          </tr>

      ";

      $counter = 0;

      $last_id = null;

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

          }else if($val == 'BIR'){

            $birColumn = $col;

          }else if($val == 'PAGIBIG'){

            $pagibigColumn = $col;

          }else if($val == 'PHILHEALTH'){

            $philhealthColumn = $col;

          }else if($val == 'GSIS'){

            $gsisColumn = $col;

          }else if($val == 'SSS'){

            $sssColumn = $col;

          }else if($val == 'REMARKS'){

            $remarksColumn = $col;

          }else if($val == 'EFFECTIVITY DATE'){

            $effectivityDateColumn = $col;

          }else if($val == 'DEDUCTION TYPE'){

            $deductionTypeColumn = $col;

          }else if($val == 'AMOUNT'){

            $amountColumn = $col;

          }else if($val == 'NOTE'){

            $noteColumn = $col;

          }

        }

        if ($worksheetTitle == 'Employee Deductions') {

          $highestRow = $worksheet->getHighestRow();

          for($row=2;$row <= $highestRow;$row++){

            $counter += 1;

            $output .= "<tr>";

            $count = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($countColumn, $row)->getValue());

            $employee_number = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($employeeNumberColumn, $row)->getValue());

            $bir = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($birColumn, $row)->getValue());

            $bir_yes = $bir == 1 ? 1 : 0;

            $bir_no = $bir_yes == 1 ? 0 : 1;

            $bir_bracket = 0;

            $bir_bracket_two = 0;

            $pagibig = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($pagibigColumn, $row)->getValue());

            $pagibig_yes = $pagibig > 0 ? 1 : 0;

            $pagibig_no = $pagibig_yes == 1 ? 0 : 1;

            $philhealth = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($philhealthColumn, $row)->getValue());

            $philhealth_yes = $philhealth > 0 ? 1 : 0;

            $philhealth_no = $philhealth_yes == 1 ? 0 : 1;

            $gsis = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($gsisColumn, $row)->getValue());

            $gsis_yes = $gsis == 1 ? 1 : 0;

            $gsis_no = $gsis_yes == 1 ? 0 : 1;

            $sss = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($sssColumn, $row)->getValue());

            $sss_yes = $sss == 1 ? 1 : 0;

            $sss_no = $sss_yes == 1 ? 0 : 1;

            $remarks = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($remarksColumn, $row)->getValue());

            //FOR SUBS

            $effectivityDate = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($effectivityDateColumn, $row)->getValue());

            $deductionType = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($deductionTypeColumn, $row)->getValue());

            $amount = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($amountColumn, $row)->getValue());

            $note = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($noteColumn, $row)->getValue());

            if($count != null && $count != ''){

              $employee_query = "

                SELECT 

                  Employee.*,

                  CONCAT(IFNULL(Employee.lastName,''),', ',IFNULL(Employee.firstName,''),' ',IFNULL(Employee.middleName,'')) as full_name

                FROM

                  employees as Employee

                WHERE

                  Employee.visible = true and

                  Employee.employeeNumber = '$employee_number'

              ";

              $result = $connect->query($employee_query);

              if ($result->num_rows > 0) {
                
                $employee = $result->fetch_assoc();

                $employee_id = $employee['id'];

                $employee_name = $employee['full_name'];

              }

              $date_added = date('Y-m-d');

              $cdate = date("Y-m-d h:i:s A");

              $user_id = $this->Session->read('Auth.User.id');

              $query = "INSERT INTO personal_deductions(

                  employee_id,

                  bir_yes,

                  bir_no,

                  pagibig_yes,

                  pagibig_no,

                  philhealth_yes,

                  philhealth_no,

                  gsis_yes,

                  gsis_no,

                  sss_yes,

                  sss_no,

                  pagibig_bracket,

                  philhealth_bracket,

                  bir_bracket,

                  bir_bracket_two,

                  employee_name,

                  employee_number,

                  date,

                  created,

                  modified

                ) VALUES 

                (

                  '".$employee_id."',

                  '".$bir_yes."',

                  '".$bir_no."',

                  '".$pagibig_yes."',

                  '".$pagibig_no."',

                  '".$philhealth_yes."',

                  '".$philhealth_no."',

                  '".$gsis_yes."',

                  '".$gsis_no."',

                  '".$sss_yes."',

                  '".$sss_no."',

                  '".$pagibig."',

                  '".$philhealth."',

                  '".$bir_bracket."',

                  '".$bir_bracket_two."',

                  '".$employee_name."',

                  '".$employee_number."',

                  '".$date_added."',

                  '".$cdate."',

                  '".$cdate."'

                )

              ";

              $connect->query($query);

              $last_id = $connect->insert_id;

              $output .= '<td>'.$count.'</td>';

              $output .= '<td>'.$employee_number.'</td>';

              $output .= '<td>'.($bir == 1 ? 'YES' : 'NO').'</td>';

              $output .= '<td style="text-align: right">'.fnumber($pagibig,2).'</td>';

              $output .= '<td style="text-align: right">'.fnumber($philhealth,2).'</td>';

              $output .= '<td>'.($gsis == 1 ? 'YES' : 'NO').'</td>';

              $output .= '<td>'.($sss == 1 ? 'YES' : 'NO').'</td>';

              $output .= '<td>'.$remarks.'</td>';

              $output .= '<td></td>';

              $output .= '<td></td>';

              $output .= '<td></td>';

              $output .= '<td></td>';

            }else{

              $deduction_query = "

                SELECT 

                  Deduction.*

                FROM

                  deductions as Deduction

                WHERE

                  Deduction.visible = true and

                  Deduction.id = $deductionType

              ";

              $result = $connect->query($deduction_query);

              if ($result->num_rows > 0) {
                
                $deduction = $result->fetch_assoc();

                $deduction_name = $deduction['name'];

              }

              $cdate = date("Y-m-d h:i:s A");

              $query = "INSERT INTO personal_deduction_subs(

                  deduction_id,

                  date,

                  type_id,

                  type,

                  amount,

                  note,

                  created,

                  modified

                ) VALUES 

                (

                  '".$last_id."',

                  '".$effectivityDate."',

                  '".$deductionType."',

                  '".$deduction_name."',

                  '".$amount."',

                  '".$note."',

                  '".$cdate."',

                  '".$cdate."'

                )

              ";

              $connect->query($query);

              $output .= '<td></td>';

              $output .= '<td></td>';

              $output .= '<td></td>';

              $output .= '<td></td>';

              $output .= '<td></td>';

              $output .= '<td></td>';

              $output .= '<td></td>';

              $output .= '<td></td>';

              $output .= '<td>'.fdate($effectivityDate,'m/d/Y').'</td>';

              $output .= '<td>'.$deduction_name.'</td>';

              $output .= '<td style="text-align: right">'.fnumber($amount,2).'</td>';

              $output .= '<td>'.$note.'</td>';

            }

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

  <title>IMPORT EMPLOYEE DEDUCTIONS</title>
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

    <h3 align="center"> IMPORT EMPLOYEE DEDUCTIONS </h3><br/>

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
