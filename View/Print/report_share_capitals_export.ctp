<body style="border: 1px solid #ccc">
<?php $output='';?>
  	
    <?php

        $output .='
            <table class="table" bordered="1">
            <tr>
              
              
              <th class="text-center">DATE</th>
              <th class="text-center">MEMBER</th>
              <th class="text-center" style="mso-number-format:\@">REFERENCE NO.</th>
              <th class="text-center w100px">AMOUNT</th>
             </tr> 
            ';
        $ctr = 0;

        if(!empty($datas)){

        foreach ($datas as $data) { 
          $output .='
                <tr>
                  
                  <td style="width: 100px;">'.fdate($data['date'],'m/d/Y').'</td>
                  <td style="width: 200px; padding-left: 50px;">'.$data['full_name'].'</td>
                  <td style="mso-number-format:\@; width: 200px; padding-left: 50px;">'.$data['code'].'</td>
                  <td style="width: 200px; padding-left: 50px;">'.fnumber($data['amount'],2).'</td>
                </tr>
          ';
        $ctr +=1;
        }

        $output .='

        <tr>

          <td colspan = "3"><strong>TOTAL</strong></td>

          <td class="text-right">'.fnumber($total).'</td>
          
        </tr>

      ';

        $output .= '</table>';
      }
        header("Content-Type: application/xls");
        header("Content-Disposition:attachment;filename=share_capitals.xls");
        echo $output;
    ?>
  </body>
		