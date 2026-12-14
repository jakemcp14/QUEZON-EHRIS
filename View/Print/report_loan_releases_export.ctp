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
        if(!empty($datas)){
          foreach ($datas as $data) { 
            $output .='
                  <tr>
                  <td>'.$ctr.'</td>
                  <td style="mso-number-format:\@">'.$data['code'].'</td>
                  <td style="mso-number-format:\@">'.$data['pb'].'</td>
                  <td>'.$data['full_name'].'</td>
                  <td>'.$data['loan_type'].'</td>
                  <td>'.fnumber($data['amount'],2).'</td>
                  <td>'.fdate($data['released'],'m/d/Y').'</td>
                  <td>'.fdate($data['due_date'],'m/d/Y').'</td>
                  <td>'.$data['terms'].'MONTH(S)</td>
                  <td>'.$data['payment_type'].'</td>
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
    