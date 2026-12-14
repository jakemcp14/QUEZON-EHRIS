<body style="border: 1px solid #ccc">
<?php $output='';?>
  	
    <?php
        $output .='
          <table class="table" bordered="1">
            <tr class="bg-primary">
              <th class="text-center w30px">#</th>
              <th class="text-center w100px">DATE</th>
              <th class="text-center w100px">PASSBOOK NUMBER</th>
              <th class="text-center w180px">TYPE</th>
              <th class="text-center">MEMBER</th>
              <th class="text-center w150px">REFERENCE NO.</th>
              <th class="text-center w100px">AMOUNT</th>
            </tr>
            ';
            if (!empty($datas)) {
              $ctr = 1;
              foreach ($datas as $data) { 
                $output .='
                  <tr>
                    <td style="width: 30px;">'.$ctr.'</td>
                    <td style="width: 200px; padding-left: 50px;">'.$data['date'].'</td>
                    <td style="mso-number-format:\@; width: 200px; padding-left: 50px;">'.$data['code'].'</td>
                    <td>'.$data['saving_type'].'</td>
                    <td style="width: 200px; padding-left: 50px;">'.$data['full_name'].'</td>
                    <td style="width: 200px; padding-left: 50px;">'.$data['or_number'].'</td>
                    <td style="width: 200px; padding-left: 50px;">'.fnumber($data['amount'],2).'</td>
                  </tr>
                ';
                $ctr +=1;
              }
            }
            if (!empty($data)) {
              $output .='
                <tr>
                  <th class="text-left bottom-" colspan="6"><strong>TOTAL</strong></th>';
                  $output .='<th class="text-right bottom-">'.(fnumber($total)).'</th>
                </tr>';
            }
        $output .= '</table>';
        header("Content-Disposition:attachment;filename=savings.xls");
        echo $output;
    ?>
  </body>
		