<body style="border: 1px solid #ccc">
<?php $output='';?>
    
    <?php
      $output .='
        <table class="table" bordered="1">
          <thead>
            <tr class="bg-info">
              <th class="text-center"> # </th>
              <th class="text-center"> ID NO. </th>
              <th class="text-center"> Name </th>
              <th class="text-center"> BASIC<br>SALARY<br>(Old Salary)</th>
              <th class="text-center"> SALARY<br>Adjustment</th>
              <th class="text-center"> BASIC<br>SALARY</th>
              <th class="text-center"> With-holding<br>Tax </th>
              <th class="text-center"> PhilHealth </th>
              <th class="text-center"> GSIS Life<br>Prem. </th>
              <th class="text-center"> GSIS<br>Consolidated<br>Loan </th>
              <th class="text-center"> GSIS<br>Multipurpose<br>Loan </th>
              <th class="text-center"> GSIS<br>Educational<br>Loan </th>  
              <th class="text-center"> Emergency<br>Loan<br>(Calamity) </th>  
              <th class="text-center"> GSIS Policy<br>Loan </th>
              <th class="text-center"> GSIS UOLI<br>Premium </th>
              <th class="text-center"> GSIS UOLI<br>& OG Loan </th>
              <th class="text-center"> GSIS<br>Housing<br>Loan </th>  
              <th class="text-center"> GSIS<br>Computer<br>Loan </th>   
              <th class="text-center"> EE Share </th>
              <th class="text-center"> HDMF Total<br>Prem. </th>
              <th class="text-center"> HDMF<br>Multi-Purpose<br>Loan </th>  
              <th class="text-center"> HDMF<br>Housing<br>Loan </th>  
              <th class="text-center"> HDMF<br>Calamity<br>Loan </th> 
              <th class="text-center"> TNLEA<br>Monthly<br>Dues </th> 
              <th class="text-center"> TNLEA<br>STL+Penalty </th> 
              <th class="text-center"> TNLEA<br>Others </th>  
              <th class="text-center"> Refund/ <br>Overpayments </th> 
              <th class="text-center"> Undertime/<br>Absences </th> 
              <th class="text-center"> LANDBANK<br>Mobile Loan<br>Saver </th> 
              <th class="text-center"> TNLECO<br>Multi-Purpose<br>Loan </th>  
              <th class="text-center"> TNLECO<br>Emergency<br>Loan </th>
              <th class="text-center"> TNLECO<br>Appliance<br>Loan </th>    
              <th class="text-center"> TNLECO<br>Total Loans </th>  
              <th class="text-center"> TNLECO<br>Cash<br>Assistance </th> 
              <th class="text-center"> TNLECO<br>Savings </th>  
              <th class="text-center"> TNLECO<br>e-Load </th> 
              <th class="text-center"> TNLECO<br>Canteen </th>  
              <th class="text-center"> TNLECO<br>Gift<br>Certificates </th> 
              <th class="text-center"> TNLECO<br>Others </th> 
              <th class="text-center"> TNLECO<br>Total<br>Deductions </th>  
              <th class="text-center"> TNLEA Total<br>Deductions </th>  
              <th class="text-center"> NET PAY </th>  
              <th class="text-center"> COMPUTED<br>NET PAY </th>
              <th class="text-center"> 1-7 </th>  
              <th class="text-center"> 8-15 </th> 
              <th class="text-center"> 16-22 </th>  
              <th class="text-center"> 23-31 </th>  
              <th class="text-center"> REMARKS </th>      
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
                <td style="mso-number-format:\@">'.$datas['employeeNumber'].'</td>
                <td>'.$datas['name'].'</td>
                <td class = "text-right">'.fnumber($datas['salary'],2).'</td>
                <td class = "text-right">-</td>
                <td class = "text-right">'.fnumber($datas['salary'],2).'</td>
                <td class = "text-right">'.fnumber($datas['tax'],2).'</td>
                <td class = "text-right">'.fnumber($datas['philhealth'],2).'</td>
                <td class = "text-right">'.fnumber($datas['gsis'],2).'</td>
                <td class = "text-right">'.$datas['gsis_conso_loan'].'</td>
                <td class = "text-right">'.$datas['gsis_mpl'].'</td>
                <td class = "text-right">'.$datas['gsis_eal'].'</td>
                <td class = "text-right">'.$datas['gsis_el'].'</td>
                <td class = "text-right">'.$datas['gsis_policy'].'</td>
                <td class = "text-right">'.$datas['gsis_uoli'].'</td>
                <td class = "text-right">'.$datas['gsis_uoli_loan'].'</td>
                <td class = "text-right">'.$datas['gsis_housing_loan'].'</td>
                <td class = "text-right">'.$datas['gsis_computer_loan'].'</td>
                <td class = "text-right">'.$datas['ee_share'].'</td>
                <td class = "text-right">'.fnumber($datas['pagibig'],2).'</td>
                <td class = "text-right">'.$datas['hdmf_mpl_loan'].'</td>
                <td class = "text-right">'.$datas['hdmf_calamity_loan'].'</td>
                <td class = "text-right">'.$datas['hdmf_housing_loan'].'</td>
                <td class = "text-right">'.$datas['tnlea_mdues'].'</td>
                <td class = "text-right">'.$datas['tnlea_stl'].'</td>
                <td class = "text-right">'.$datas['tnlea_other'].'</td>
                <td class = "text-right">'.$datas['refund'].'</td>
                <td class = "text-right">-</td>
                <td class = "text-right">'.$datas['lbp_salary_loan'].'</td>
                <td class = "text-right">'.$datas['tnleco_mpl'].'</td>
                <td class = "text-right">'.$datas['tnleco_el'].'</td>
                <td class = "text-right">'.$datas['tnleco_al'].'</td>
                <td class = "text-right">'.$datas['tnleco_total_loan'].'</td>
                <td class = "text-right">'.$datas['tnleco_cai'].'</td>
                <td class = "text-right">'.$datas['tnleco_savings'].'</td>
                <td class = "text-right">'.$datas['tnleco_eload'].'</td>
                <td class = "text-right">'.$datas['tnleco_canteen'].'</td>
                <td class = "text-right">'.$datas['tnleco_gc'].'</td>
                <td class = "text-right">'.$datas['tnleco_others'].'</td>
                <td class = "text-right">'.$datas['tnleco_total_deductions'].'</td>
                <td class = "text-right">'.$datas['tnlea_total'].'</td>
                <td class = "text-right">'.$datas['net'].'</td>
                <td class = "text-right">'.$datas['computed_net'].'</td>
                <td class = "text-right">'.$datas['first'].'</td>
                <td class = "text-right">'.$datas['second'].'</td>
                <td class = "text-right">'.$datas['third'].'</td>
                <td class = "text-right">'.$datas['forth'].'</td>
                <td class = "text-right">'.$ctr.'</td>
              </tr>
            ';

          }

          $output .='
          <tr>
            <td class = "text-center" colspan = "3">GRAND TOTAL</td>
            <td class = "text-right">'.fnumber($total['salary'],2).'</td>
            <td class = "text-right">-</td>
            <td class = "text-right">'.fnumber($total['salary'],2).'</td>
            <td class = "text-right">'.fnumber($total['tax'],2).'</td>
            <td class = "text-right">'.fnumber($total['philhealth'],2).'</td>
            <td class = "text-right">'.fnumber($total['gsis'],2).'</td>
            <td class = "text-right">'.fnumber($total['gsis_conso_loan'],2).'</td>
            <td class = "text-right">'.fnumber($total['gsis_mpl'],2).'</td>
            <td class = "text-right">'.fnumber($total['gsis_eal'],2).'</td>
            <td class = "text-right">'.fnumber($total['gsis_el'],2).'</td>
            <td class = "text-right">'.fnumber($total['gsis_policy'],2).'</td>
            <td class = "text-right">'.fnumber($total['gsis_uoli'],2).'</td>
            <td class = "text-right">'.fnumber($total['gsis_uoli_loan'],2).'</td>
            <td class = "text-right">'.fnumber($total['gsis_housing_loan'],2).'</td>
            <td class = "text-right">'.fnumber($total['gsis_computer_loan'],2).'</td>
            <td class = "text-right">'.fnumber($total['ee_share'],2).'</td>
            <td class = "text-right">'.fnumber($total['pagibig'],2).'</td>
            <td class = "text-right">'.fnumber($total['hdmf_mpl_loan'],2).'</td>
            <td class = "text-right">'.fnumber($total['hdmf_calamity_loan'],2).'</td>
            <td class = "text-right">'.fnumber($total['hdmf_housing_loan'],2).'</td>
            <td class = "text-right">'.fnumber($total['tnlea_mdues'],2).'</td>
            <td class = "text-right">'.fnumber($total['tnlea_stl'],2).'</td>
            <td class = "text-right">'.fnumber($total['tnlea_other'],2).'</td>
            <td class = "text-right">'.fnumber($total['refund'],2).'</td>
            <td class = "text-right">-</td>
            <td class = "text-right">'.fnumber($total['lbp_salary_loan'],2).'</td>
            <td class = "text-right">'.fnumber($total['tnleco_mpl'],2).'</td>
            <td class = "text-right">'.fnumber($total['tnleco_el'],2).'</td>
            <td class = "text-right">'.fnumber($total['tnleco_al'],2).'</td>
            <td class = "text-right">'.fnumber($total['tnleco_total_loan'],2).'</td>
            <td class = "text-right">'.fnumber($total['tnleco_cai'],2).'</td>
            <td class = "text-right">'.fnumber($total['tnleco_savings'],2).'</td>
            <td class = "text-right">'.fnumber($total['tnleco_eload'],2).'</td>
            <td class = "text-right">'.fnumber($total['tnleco_canteen'],2).'</td>
            <td class = "text-right">'.fnumber($total['tnleco_gc'],2).'</td>
            <td class = "text-right">'.fnumber($total['tnleco_others'],2).'</td>
            <td class = "text-right">'.fnumber($total['tnleco_total_deductions'],2).'</td>
            <td class = "text-right">'.fnumber($total['tnlea_total'],2).'</td>
            <td class = "text-right">'.fnumber($total['net'],2).'</td>
            <td class = "text-right">'.fnumber($total['computed_net'],2).'</td>
            <td class = "text-right">'.fnumber($total['first'],2).'</td>
            <td class = "text-right">'.fnumber($total['second'],2).'</td>
            <td class = "text-right">'.fnumber($total['third'],2).'</td>
            <td class = "text-right">'.fnumber($total['forth'],2).'</td>
            <td class = "text-right"></td>
          </tr>
        ';

        }

        $output .= '</table>';
        header("Content-Type: application/xls");
        header("Content-Disposition:attachment;filename=Pay Register.xls");
        echo $output;
    ?>
  </body>
    
