<body style="border: 1px solid #ccc">
<?php $output='';?>
    
    <?php
      $output .='
        <table class="table" bordered="1">
          <thead>
            <tr class="bg-info">
              <td class="text-center" colspan="13">Republic of the Philippines</td>
            </tr>
            <tr class="bg-info">
              <th class="text-center" colspan="13">LBP Insurance Brokerage, Inc.</th>
            </tr>
            <tr class="bg-info">
              <td class="text-center" colspan="13"></td>
            </tr>
            <tr class="bg-info">
              <th class="text-center" colspan="13">GENERAL PAYROLL INFORMATION</th>
            </tr>
            <tr class="bg-info">
              <th class="text-center" colspan="13">MONETIZATION OF LEAVE CREDITS</th>
            </tr>
            <tr>
              <th class="text-center"> NO. </th>
              <th class="text-center"> NAME </th>
              <th class="text-center"> POSITION </th>
              <th class="text-center"> BASIC SALARY </th>
              <th class="text-center"> NO. OF DAYS TO BE MONETIZED </th>
              <th class="text-center"> CONSTANT FACTOR </th>
              <th class="text-center"> NET AMOUNT DUE </th>
            </tr>
          </thead>

      ';


      if(!empty($data)){

        foreach ($data['PayrollRecord']['PayrollRecordSub'] as $key => $datas) {

          $output .='
            <tr>
              <td class = "text-center">'.($key + 1).'</td>
              <td class = "text-left">'.$datas['full_name'].'</td>
              <td class = "text-left">'.$datas['position'].'</td>
              <td class = "text-right">'.fnumber($datas['rate_per_month'],2).'</td>
              <td class = "text-right">'.fnumber($datas['monetization'],0).'</td>
              <td class = "text-right">'.$datas['constant_factor'].'</td>
              <td class = "text-right">'.fnumber($datas['net_income'],2).'</td>
              <td class = "text-center"></td>
              <td class = "text-center"></td>
            </tr>
            
          ';

        }

        $output .='
          <tr>
            <td class = "text-center" colspan = "3">TOTAL</td>
            <td class = "text-right">'.fnumber($data['PayrollRecord']['gross'],2).'</td>
            <td class = "text-right">'.fnumber($data['PayrollRecord']['monetization'],0).'</td>
            <td class = "text-center"></td>
            <td class = "text-right">'.fnumber($data['PayrollRecord']['net'],2).'</td>
            <td class = "text-center"></td>
            <td class = "text-center"></td>
          </tr>
          
        ';

      }

      $output .= '</table>';
      header("Content-Type: application/xls");
      header("Content-Disposition:attachment;filename=General Payroll - Monetization of Leave Credits.xls");
      echo $output;
    ?>
  </body>
    