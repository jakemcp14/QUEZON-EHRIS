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

            <th> EMPLOYEE NUMBER </th>

            <th> EMPLOYEE NAME </th>

            <th> DATE </th>

            <th> AM IN </th>

            <th> AM OUT </th>

            <th> PM IN </th>

            <th> PM OUT </th>

            <th> OT IN </th>

            <th> OT OUT </th>

          </tr>

      ";

      foreach ($objPHPExcel->getWorksheetIterator() as $worksheet){

        $worksheetTitle = $worksheet->getTitle();

        $highestColumn = $worksheet->getHighestColumn();

        $highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);

        // expects same number of row records for all columns

        $highestRow = $worksheet->getHighestRow();

        $officeColumn = 0;

        $codeColumn = 0;

        $nameColumn = 0;

        $dateColumn = 0;

        $am_inColumn = 0;

        $am_outColumn = 0;

        $pm_inColumn = 0;

        $pm_outColumn = 0;

        $ot_inColumn = 0;

        $ot_outColumn = 0;

        for($col = 0; $col < $highestColumnIndex; $col++){

          $cell = $worksheet->getCellByColumnAndRow($col, 1);

          $val = $cell->getValue();

          if($val == 'Employee Number'){

            $codeColumn = $col;

          }else if($val == 'Employee Name'){

            $nameColumn = $col;

          }else if($val == 'Date'){

            $dateColumn = $col;

          }else if($val == 'In Am'){

            $am_inColumn = $col;

          }else if($val == 'Out Am'){

            $am_outColumn = $col;

          }else if($val == 'In PM'){

            $pm_inColumn = $col;

          }else if($val == 'Out PM'){

            $pm_outColumn = $col;

          }else if($val == 'OT In'){

            $ot_inColumn = $col;

          }else if($val == 'OT Out'){

            $ot_outColumn = $col;

          }else if($val == 'Length of Work'){

            $length_workColumn = $col;

          }else if($val == 'Over Time'){

            $overtimeColumn = $col;

          }else if($val == 'Under Time'){

            $undertimeColumn = $col;

          }else if($val == 'Lates'){

            $lateColumn = $col;

          }else if($val == 'Night Differentials'){

            $nightColumn = $col;

          }else if($val == 'Holidays'){

            $holidayColumn = $col;

          }else if($val == 'Status'){

            $statusColumn = $col;

          }else if($val == 'SL'){

            $slColumn = $col;

          }else if($val == 'VL/PL'){

            $vl_plColumn = $col;

          }else if($val == 'SLP'){

            $slpColumn = $col;

          }else if($val == 'LWOP'){

            $lwopColumn = $col;

          }

        }

        if ($worksheetTitle == 'dtr') {

          $highestRow = $worksheet->getHighestRow();

          for($row=2;$row <= $highestRow;$row++){

            $output .= "<tr>";

            $code = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($codeColumn, $row)->getValue());

            $newinfo = cquery("

              SELECT 

                Employee.*

              FROM

                employees as Employee

              WHERE

                Employee.visible = true and

                Employee.employeeNumber = '$code'

            ");

            $employee_id = $newinfo['employee_id'];

            $employee_name = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($nameColumn, $row)->getValue());

            $date = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($dateColumn, $row));

            $am_in = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($am_inColumn, $row)->getValue());

            $am_out = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($am_outColumn, $row)->getValue());

            $pm_in = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($pm_inColumn, $row)->getValue());

            $pm_out = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($pm_outColumn, $row)->getValue());

            $ot_in = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($ot_inColumn, $row)->getValue());

            $ot_out = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow($ot_outColumn, $row)->getValue());


            $date = date('Y-m-d', PHPExcel_Shared_Date::ExcelToPHP($date));

            //am in 

              $total = is_numeric($am_in) ? $am_in * 24 : 0; //multiply by the 24 hours

              $hours = floor($total); //Gets the natural number part

              $minute_fraction = $total - $hours; //Now has only the decimal part

              $minutes = $minute_fraction * 60; //Get the number of minutes

              $hours = round($hours,0);

              $minutes = round($minutes,0);

              if($minutes == 60){

                $hours += 1;

                $minutes = 0;

              }

              $hours = $hours < 10 ? '0'.$hours : $hours;

              $minutes = $minutes < 10 ? '0'.$minutes : $minutes;

              $am_in = $hours . ":" . $minutes;

              $am_in = $am_in != '00:00' ? $am_in : null;

            //end am in 

            //am out

              $total = is_numeric($am_out) ? $am_out * 24 : 0; //multiply by the 24 hours

              $hours = floor($total); //Gets the natural number part

              $minute_fraction = $total - $hours; //Now has only the decimal part

              $minutes = $minute_fraction * 60; //Get the number of minutes

              $hours = round($hours,0);

              $minutes = round($minutes,0);

              if($minutes == 60){

                $hours += 1;

                $minutes = 0;

              }

              $hours = $hours < 10 ? '0'.$hours : $hours;

              $minutes = $minutes < 10 ? '0'.$minutes : $minutes;

              $am_out = $hours . ":" . $minutes;

              $am_out = $am_out != '00:00' ? $am_out : null;

            //end am out

            //pm in

              $total = is_numeric($pm_in) ? $pm_in * 24 : 0; //multiply by the 24 hours

              $hours = floor($total); //Gets the natural number part

              $minute_fraction = $total - $hours; //Now has only the decimal part

              $minutes = $minute_fraction * 60; //Get the number of minutes

              $hours = round($hours,0);

              $minutes = round($minutes,0);

              if($minutes == 60){

                $hours += 1;

                $minutes = 0;

              }

              $hours = $hours < 10 ? '0'.$hours : $hours;

              $minutes = $minutes < 10 ? '0'.$minutes : $minutes;

              $pm_in = $hours . ":" . $minutes;

              $pm_in = $pm_in != '00:00' ? $pm_in : null;

            //end pm in

            //pm out

              $total = is_numeric($pm_out) ? $pm_out * 24 : 0; //multiply by the 24 hours

              $hours = floor($total); //Gets the natural number part

              $minute_fraction = $total - $hours; //Now has only the decimal part

              $minutes = $minute_fraction * 60; //Get the number of minutes

              $hours = round($hours,0);

              $minutes = round($minutes,0);

              if($minutes == 60){

                $hours += 1;

                $minutes = 0;

              }

              $hours = $hours < 10 ? '0'.$hours : $hours;

              $minutes = $minutes < 10 ? '0'.$minutes : $minutes;

              $pm_out = $hours . ":" . $minutes;

              $pm_out = $pm_out != '00:00' ? $pm_out : null;

            //end pm out

            //out in

              $total = is_numeric($ot_in) ? $ot_in * 24 : 0; //multiply by the 24 hours

              $hours = floor($total); //Gets the natural number part

              $minute_fraction = $total - $hours; //Now has only the decimal part

              $minutes = $minute_fraction * 60; //Get the number of minutes

              $hours = round($hours,0);

              $minutes = round($minutes,0);

              if($minutes == 60){

                $hours += 1;

                $minutes = 0;

              }

              $hours = $hours < 10 ? '0'.$hours : $hours;

              $minutes = $minutes < 10 ? '0'.$minutes : $minutes;

              $ot_in = $hours . ":" . $minutes;

              $ot_in = $ot_in != '00:00' ? $ot_in : null;

            //end out in

            //out out
              
              $total = is_numeric($ot_out) ? $ot_out * 24 : 0; //multiply by the 24 hours

              $hours = floor($total); //Gets the natural number part

              $minute_fraction = $total - $hours; //Now has only the decimal part

              $minutes = $minute_fraction * 60; //Get the number of minutes

              $hours = round($hours,0);

              $minutes = round($minutes,0);

              if($minutes == 60){

                $hours += 1;

                $minutes = 0;

              }

              $hours = $hours < 10 ? '0'.$hours : $hours;

              $minutes = $minutes < 10 ? '0'.$minutes : $minutes;

              $ot_out = $hours . ":" . $minutes;

              $ot_out = $ot_out != '00:00' ? $ot_out : null;

            //end out out

            $cdate = date("Y-m-d h:i:s A");

            $user_id = $this->Session->read('Auth.User.id');

            $query = "INSERT INTO daily_time_record_imports(

                daily_time_record_id,

                employee_id,

                employeeNumber,

                employee_name,

                date,

                am_in,

                am_out,

                pm_in,

                pm_out,

                ot_in,

                ot_out,

                created,

                modified

              ) VALUES 

              (

                '".$id."',

                '".$employee_id."',

                '".$code."',

                '".$employee_name."',

                '".$date."',

                '".$am_in."',

                '".$am_out."',

                '".$pm_in."',

                '".$pm_out."',

                '".$ot_in."',

                '".$ot_out."',

                '".$cdate."',

                '".$cdate."'

              )

            ";

            $connect->query($query);
  
            $output .= '<td>'.$code.'</td>';
  
            $output .= '<td>'.$employee_name.'</td>';
  
            $output .= '<td>'.$date.'</td>';
  
            $output .= '<td>'.$am_in.'</td>';
  
            $output .= '<td>'.$am_out.'</td>';
  
            $output .= '<td>'.$pm_in.'</td>';
  
            $output .= '<td>'.$pm_out.'</td>';
  
            $output .= '<td>'.$ot_in.'</td>';
  
            $output .= '<td>'.$ot_out.'</td>';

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

  <title>IMPORT BILLING STATEMENTS</title>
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

    <h3 align="center"> IMPORT DTR RECORDS </h3><br/>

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
