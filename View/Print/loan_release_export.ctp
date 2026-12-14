<body style="border: 1px solid #ccc">
<?php $output='';?>
    
    <?php
        $output .='
            <table class="table" bordered="1">
              <th class=" text-center w30px">#</th>
              <th class="text-center" style="mso-number-format:\@">LOAN NO.</th>
              <th class="text-center" style="mso-number-format:\@">PASSBOOK NO.</th>
              <th class="text-center">NAME OF BORROWER</th>
              <th class="text-center">LOAN TYPE</th>
              <th class="text-center">LOAN AMOUNT</th>
              <th class="text-center">DATE OF LOAN</th>
              <th class="text-center">DUE DATE</th>
              <th class="text-center">TERMS</th>
              <th class="text-center">MODE</th>

          ';
        $ctr = 0;
        if(!empty($data)){
          foreach ($data as $datas) { 
            $output .='
                  <tr>
                  <td>'.$ctr.'</td>
                  <td style="mso-number-format:\@">'.$datas['code'].'</td>
                  <td style="mso-number-format:\@">'.$datas['pb'].'</td>
                  <td>'.$datas['full_name'].'</td>
                  <td>'.$datas['loan_type'].'</td>
                  <td>'.fnumber($datas['amount'],2).'</td>
                  <td>'.fdate($datas['released'],'m/d/Y').'</td>
                  <td>'.fdate($datas['due_date'],'m/d/Y').'</td>
                  <td>'.$datas['terms'].'MONTH(S)</td>
                  <td>'.$datas['payment_type'].'</td>
                  </tr>
            ';
          $ctr +=1;
          }
        }
        $output .= '</table>';
        header("Content-Type: application/xls");
        header("Content-Disposition:attachment;filename=loan_release.xls");
        echo $output;
    ?>
  </body>
    