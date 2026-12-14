<body style="border: 1px solid #ccc">
<?php $output='';?>
    
    <?php
      $output .='
        <table class="table" bordered="1">
          <thead>
            <tr>
              <th class="w30px"> No. </th>
              <th class="text-center"> FULL NAME </th>
              <th class="text-center"> POSITION </th>
              <th class="text-center"> SG / STEP </th>
              <th class="text-center"> CURRENT SALARY </th>
              <th class="text-center"> SALARY ADJUSTMENT </th>
              <th class="text-center"> INCREASE </th>
            </tr>
          </thead>
        ';
        $ctr = 0;
        if(!empty($datas)){

          foreach ($datas as $key => $datas) { 
            $ctr +=1;
            $output .='
              <tr>
                <td>'.$datas['item_number'].'</td>
                <td>'.$datas['full_name'].'</td>
                <td>'.$datas['position'].'</td>
                <td>'.$datas['sg_step'].'</td>
                <td>'.fnumber($datas['old_salary'],2).'</td>
                <td>'.fnumber($datas['new_salary'],2).'</td>
                <td>'.fnumber($datas['increase'],2).'</td>
              </tr>
            ';

          }

        }

        $output .= '</table>';
        header("Content-Type: application/xls");
        header("Content-Disposition:attachment;filename=Notice of Salary Adjustment Report.xls");
        echo $output;
    ?>
  </body>
    
