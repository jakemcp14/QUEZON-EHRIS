<body style="border: 1px solid #ccc">
<?php $output='';?>
    
    <?php
      $output .='
        <table class="table" bordered="1">
          <thead>
            <tr>
              <th class="w30px"> No. </th>
              <th class="text-center"> ORGANIZATIONAL UNIT </th>
              <th class="text-center"> ITEM <br>NUMBER </th>
              <th class="text-center"> POSITION TITLE </th>
              <th class="text-center"> SALARY <br>GRADE </th>
              <th class="text-center"> AUTHORIZED <br>ANNUAL <br> SALARY </th>
              <th class="text-center"> ACTUAL ANNUAL <br>SALARY </th>
              <th class="text-center"> STEP </th>
              <th class="text-center"> AREA CODE </th>
              <th class="text-center"> LEVEL </th>
              <th class="text-center"> LAST NAME </th>
              <th class="text-center"> FIRST NAME </th>
              <th class="text-center"> MIDDLE NAME </th>
              <th class="text-center"> SEX </th>
              <th class="text-center"> DATE OF <br> BIRTH </th>
              <th class="text-center"> TIN </th>
              <th class="text-center"> UMID NO. </th>
              <th class="text-center"> DATE OF<br> ORIGINAL <br> APPOINTMENT </th>
              <th class="text-center"> DATE OF LAST <br>PROMOTION/ <br>APPOINTMENT </th>
              <th class="text-center"> STATUS </th>
              <th class="text-center"> CIVIL SERVICE <br>ELIGIBILITY </th>
              <th class="text-center"> COMMENT/<br>ANNOTATION </th>
            </tr>
  
          </thead>
        ';
        $ctr = 0;
        if(!empty($datas)){

          foreach ($datas as $key => $datas) { 
            $ctr +=1;
            $output .='
              <tr>
                <td>'.$ctr.'</td>
                <td>'.$datas['office_name'].'</td>
                <td>'.$datas['item_number'].'</td>
                <td>'.$datas['position_name'].'</td>
                <td>'.$datas['sg'].'</td>
                <td>'.fnumber($datas['authorized'],2 ).'</td>
                <td>'.fnumber($datas['actual'],2 ).'</td>
                <td>'.$datas['step'].'</td>
                <td>'.$datas['code'].'</td>
                <td>'.$datas['level'].'</td>
                <td>'.$datas['lastName'].'</td>
                <td>'.$datas['firstName'].'</td>
                <td>'.$datas['middleName'].'</td>
                <td>'.$datas['gender'].'</td>
                <td>'.$datas['date_of_birth'].'</td>
                <td>'.$datas['tin'].'</td>
                <td>'.$datas['sss'].'</td>
                <td>'.$datas['date_appointment'].'</td>
                <td>'.$datas['date_promotion'].'</td>
                <td>'.$datas['status'].'</td>
                <td>'.$datas['eligibility'].'</td>
                <td></td>
              </tr>
            ';

          }

        }

        $output .= '</table>';
        header("Content-Type: application/xls");
        header("Content-Disposition:attachment;filename=Plantilla Template Report.xls");
        echo $output;
    ?>
  </body>
    
