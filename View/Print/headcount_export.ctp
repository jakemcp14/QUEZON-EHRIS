<body style="border: 1px solid #ccc">
<?php $output='';?>
    
    <?php
      $output .='
        <table class="table" bordered="1">
          <thead>
            <tr>
              <th class="w30px" rowspan="2"> No. </th>
              <th class="text-center" colspan="4"> NAME OF EMPLOYEES </th>
              <th class="text-center" rowspan="2"> POSITION TITLE<br>(indicate parenthetical title, if<br>applicable </th>
              <th class="text-center" rowspan="2"> SALARY/<br>JOB/<br>PAY GRADE </th>
              <th class="text-center" rowspan="2"> EMPLOYMENT STATUS </th>
            </tr>
            <tr>
              <th class="text-center"> Last Name </th>
              <th class="text-center"> First Name </th>
              <th class="text-center"> Name<br>Extension<br>(Jr./III) </th>
              <th class="text-center"> Middle Name </th>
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
                <td>'.$datas['lastName'].'</td>
                <td>'.$datas['firstName'].'</td>
                <td>'.$datas['extension'].'</td>
                <td>'.$datas['middleName'].'</td>
                <td>'.$datas['position_name'].'</td>
                <td>'.$datas['sg'].'</td>
                <td>'.$datas['statusName'].'</td>
              </tr>
            ';

          }

        }

        $output .= '</table>';
        header("Content-Type: application/xls");
        header("Content-Disposition:attachment;filename=Headcount Report.xls");
        echo $output;
    ?>
  </body>
    
