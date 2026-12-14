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

            <th> REFERENCE </th>

            <th> NAME </th>

            <th> EMAIL ADDRESS </th>

            <th> CONTACT NUMBER </th>

            <th> POSITION TITLE & UNIQUE ITEM NO. YOU ARE APPLYING FOR </th>

            <th> APPLICATION LETTER </th>

            <th> PERSONAL DATA SHEET (PDS)  </th>

            <th> PERFORMANCE RATING </th>

            <th> CERTIFICATE OF ELIGIBILITY/LICENSE/REPORT OF RATING </th>

            <th> TRANSCRIPT OF RECORDS </th>

            <th> CERTIFICATE OF ELIGIBILITY/LICENSE/REPORT OF RATING </th>

            <th> TRAINING CERTIFICATES </th>

          </tr>

      ";

      foreach ($objPHPExcel->getWorksheetIterator() as $worksheet){

        $worksheetTitle = $worksheet->getTitle();

        $highestColumn = $worksheet->getHighestColumn();

        $highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);

        // expects same number of row records for all columns

        $highestRow = $worksheet->getHighestRow();

        if ($worksheetTitle == 'applicant') {

          $highestRow = $worksheet->getHighestRow();

          for($row=3;$row <= $highestRow;$row++){

            $output .= "<tr>";

            $first_name = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(0,$row)->getValue());

            $middle_name = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(1,$row)->getValue());

            $last_name = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(2,$row)->getValue());

            $email = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(3,$row)->getValue());

            $contact_number = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(4,$row)->getValue());

            $itemNumber = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(5,$row)->getValue());

            $doctorate = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(6,$row)->getValue());

            $masteral = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(7,$row)->getValue());

            $bachelor = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(8,$row)->getValue());

            $completion = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(9,$row)->getValue());

            $vocational = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(10,$row)->getValue());

            $h_school = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(11,$row)->getValue());

            $elementary = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(12,$row)->getValue());

            $able_read = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(13,$row)->getValue());

            $if_doctorate = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(14,$row)->getValue());

            $eligibility_csp = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(15,$row)->getValue());

            $eligibility_cssp = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(16,$row)->getValue());

            $eligibility_ra = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(17,$row)->getValue());

            $eligibility_none = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(18,$row)->getValue());

            $eligibility_other = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(19,$row)->getValue());

            $eligibility_other_description = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(20,$row)->getValue());

            $training_bool = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(21,$row)->getValue());

            $training_other_description = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(22,$row)->getValue());

            $experience_bool = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(23,$row)->getValue());

            $experience_other_description = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(24,$row)->getValue());

            $practice_bool = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(25,$row)->getValue());

            $practice_other_description = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(26,$row)->getValue());

            $c_employed = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(27,$row)->getValue());

            $sector_bool = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(28,$row)->getValue());

            $sector_other_description = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(29,$row)->getValue());

            $company = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(30,$row)->getValue());

            $position = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(31,$row)->getValue());

            $link_application = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(32,$row)->getValue());

            $link_pds = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(33,$row)->getValue());

            $link_performance = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(34,$row)->getValue());

            $link_eligibility = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(35,$row)->getValue());

            $link_transcript = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(36,$row)->getValue());

            $link_certificate = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(37,$row)->getValue());

            $link_trainings = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(38,$row)->getValue());

            $remarks = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(39,$row)->getValue());

            $cdate = date("Y-m-d h:i:s A");

            $date = date("Y-m-d");

            $user_id = $this->Session->read('Auth.User.id');

						$qry1 = $connect->query("

							SELECT 

								PlantillaPosition.*,

								PlantillaOffice.abreviation

							FROM 

								plantilla_positions as PlantillaPosition LEFT JOIN

								plantilla_offices as PlantillaOffice ON PlantillaPosition.office_id = PlantillaOffice.id

							WHERE 

								PlantillaPosition.visible = true AND 

								PlantillaOffice.visible = true AND 

								PlantillaPosition.item_number = '".$itemNumber."'

						")->fetch_array();

						$position_id = @$qry1['id'];

						$position_name = @$qry1['name'].' - '.@$qry1['item_number'].' - '.@$qry1[''];

						$qry2 = $connect->query("

							SELECT 

			          WalkInApplicant.*

			        FROM 

			          walk_in_applicants as WalkInApplicant

						");

						$qry2->num_rows;
   
      		  $reference = 'APP-' . str_pad($qry2->num_rows + 1, 5, "0", STR_PAD_LEFT);

            $query = "INSERT INTO walk_in_applicants(

                reference,

                position_id,

                position_name,

                first_name,

                middle_name,

                last_name,

                email,

                contact_number,

								doctorate,

								masteral,

								bachelor,

								completion,

								vocational,

								h_school,

								elementary,

								able_read,

								if_doctorate,

								eligibility_csp,

								eligibility_cssp,

								eligibility_ra,

								eligibility_none,

								eligibility_other,

								eligibility_other_description,

								training_bool,

								training_other_description,

								experience_bool,

								experience_other_description,

								practice_bool,

								practice_other_description,

								c_employed,

								sector_bool,

								sector_other_description,

								company,

								position,

								link_application,

								link_pds,

								link_performance,

								link_eligibility,

								link_transcript,

								link_certificate,

								link_trainings,

								date,

								remarks,

                created,

                modified

              ) VALUES 

              (

                '".$reference."',

                '".$position_id."',

                '".$position_name."',

                '".$first_name."',

                '".$middle_name."',

                '".$last_name."',

                '".$email."',

                '".$contact_number."',

								'".$doctorate."',

								'".$masteral."',

								'".$bachelor."',

								'".$completion."',

								'".$vocational."',

								'".$h_school."',

								'".$elementary."',

								'".$able_read."',

								'".$if_doctorate."',

								'".$eligibility_csp."',

								'".$eligibility_cssp."',

								'".$eligibility_ra."',

								'".$eligibility_none."',

								'".$eligibility_other."',

								'".$eligibility_other_description."',

								'".$training_bool."',

								'".$training_other_description."',

								'".$experience_bool."',

								'".$experience_other_description."',

								'".$practice_bool."',

								'".$practice_other_description."',

								'".$c_employed."',

								'".$sector_bool."',

								'".$sector_other_description."',

								'".$company."',

								'".$position."',

								'".$link_application."',

								'".$link_pds."',

								'".$link_performance."',

								'".$link_eligibility."',

								'".$link_transcript."',

								'".$link_certificate."',

								'".$link_trainings."',

								'".$date."',

								'".$remarks."',

                '".$cdate."',

                '".$cdate."'

              )

            ";

            $connect->query($query);

            $output .= '<td>'.@$reference.'</td>';
  
            $output .= '<td>'.($first_name.' '.$middle_name.' '.$last_name).'</td>';
  
            $output .= '<td>'.$email.'</td>';
  
            $output .= '<td>'.$contact_number.'</td>';
  
            $output .= '<td>'.$position_name.'</td>';
  
            $output .= '<td>'.$link_application.'</td>';
  
            $output .= '<td>'.$link_pds.'</td>';
  
            $output .= '<td>'.$link_performance.'</td>';
  
            $output .= '<td>'.$link_eligibility.'</td>';
  
            $output .= '<td>'.$link_transcript.'</td>';
  
            $output .= '<td>'.$link_certificate.'</td>';
  
            $output .= '<td>'.$link_trainings.'</td>';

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

  <title>IMPORT APPLICANTS</title>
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

    <h3 align="center"> IMPORT APPLICANTS </h3><br/>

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
