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
              <th class="text-center" colspan="13">DEMO</th>
            </tr>
            <tr class="bg-info">
              <td class="text-center" colspan="13"></td>
            </tr>
            <tr class="bg-info">
              <th class="text-center" colspan="13">GENERAL PAYROLL INFORMATION</th>
            </tr>
            <tr class="bg-info">
              <th class="text-center" colspan="13">SALARY DIFERENTIAL DUE TO PROMOTION FOR THE PERIOD OF '.strtoupper(fdate($data['PayrollRecord']['startDate'],'F Y')).' - '.strtoupper(fdate($data['PayrollRecord']['endDate'],'F Y')).'</th>
            </tr>
            <tr class="bg-info">
              <th colspan="24">GENERAL PAYROLL INFORMATION</th>
            </tr>
            <tr>
              <th class="text-center" rowspan="2"> NO. </th>
              <th class="text-center" rowspan="2"> NAME OF EMPLOYEE </th>
              <th class="text-center" rowspan="2"> POSITION </th>
              <th class="text-center" rowspan="2"> ADJUSTED<br>MONTHLY<br>BASIC SALARY </th>
              <th class="text-center uppercase" rowspan="2"> BASIC SALARY </th>
              <th class="text-center" rowspan="2"> SALARY<br>DIFFERENTIAL </th>
              <th class="text-center" rowspan="2"> SALARY DIFFERENTIAL AS OF<br>DATE OF PROMOTION </th>
              <th class="text-center" colspan="2"> DEDUCTIONS </th>
              <th class="text-center" rowspan="2"> W/HOLDING<br>TAX<br>20% </th>
              <th class="text-center" rowspan="2"> NET AMOUNT<br>DUE </th>
              <th class="text-center" colspan="2"> REMARKS </th>
            </tr>
            <tr>
              <th class="text-center"> GSIS LIFE &<br>RET. </th>
              <th class="text-center"> PHILHEALTH PREM. </th>
              <th class="text-center"> EFFECTIVE DATE OF PROMOTION </th>
              <th class="text-center"> SIGNATURE </th>
            </tr>
          </thead>

      ';


      if(!empty($data)){

        $gsis = 0;

        $philhealth = 0;

        $tax = 0;
        
        foreach ($data['PayrollRecord']['PayrollRecordSub'] as $key => $datas) {

          $gsis += floatval($datas['gsis']);

          $philhealth += floatval($datas['philhealth']);

          $tax += floatval($datas['tax']);

          $output .='
            <tr>
              <td class = "text-center">'.($key + 1).'</td>
              <td class = "text-left">'.$datas['full_name'].'</td>
              <td class = "text-left">'.$datas['position'].'</td>
              <td class = "text-right">'.fnumber($datas['rate_per_month'],2).'</td>
              <td class = "text-right">'.fnumber($datas['old_rate_per_month'],2).'</td>
              <td class = "text-right">'.fnumber($datas['salary_differential'],2).'</td>
              <td class = "text-right">'.fnumber($datas['basic'],2).'</td>
              <td class = "text-right">'.fnumber($datas['gsis'],2).'</td>
              <td class = "text-right">'.fnumber($datas['philhealth'],2).'</td>
              <td class = "text-right">'.fnumber($datas['tax'],2).'</td>
              <td class = "text-right">'.fnumber($datas['net_income'],2).'</td>
              <td class = "text-center">'.fdate($datas['promotion_date'],'m/d/Y').'</td>
            </tr>
            
          ';

        }

        $output .='
          <tr>
            <td class = "text-center" colspan = "3">TOTAL</td>
            <td class = "text-right">'.fnumber($data['PayrollRecord']['gross'],2).'</td>
            <td class = "text-right">'.fnumber($data['PayrollRecord']['gross2'],2).'</td>
            <td class = "text-right">'.fnumber($data['PayrollRecord']['salary_differential'],2).'</td>
            <td class = "text-right">'.fnumber($data['PayrollRecord']['basic'],2).'</td>
            <td class = "text-right">'.fnumber($gsis,2).'</td>
            <td class = "text-right">'.fnumber($philhealth,2).'</td>
            <td class = "text-right">'.fnumber($tax,2).'</td>
            <td class = "text-right">'.fnumber($data['PayrollRecord']['net'],2).'</td>
            <td class = "text-center"></td>
            <td class = "text-center"></td>
          </tr>
          
        ';

      }

      $output .= '</table>';
      header("Content-Type: application/xls");
      header("Content-Disposition:attachment;filename=General Payroll - Promotion.xls");
      echo $output;
    ?>
  </body>
    