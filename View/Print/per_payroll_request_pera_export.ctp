<body style="border: 1px solid #ccc">
    <?php $output = ''; ?>

    <?php
    $output .= '

    <table class="table" bordered="1">
      <thead>
        <tr>
          <th class="text-center" rowspan="2"> NO. </th>
          <th class="text-center" rowspan="2"> ID </th>
          <th class="text-center" rowspan="2"> EMPLOYEE NAME </th>
          <th class="text-center" rowspan="2"> THIS PAY/<br>PERIOD </th>
          <th class="text-center" rowspan="2"> ABSENCES/<br>TARDINESS </th>
          <th class="text-center" colspan="2"> OVERTIME </th>
          <th class="text-center" rowspan="2"> GROSS PAY </th>
          <th class="text-center" rowspan="2"> TOTAL PAY </th>
          <th class="text-center" rowspan="2"> WITHHOLDING<br>TAX BASIS </th>
          <th class="text-center" rowspan="2"> WITHHOLDING<br>TAX </th>
          <th class="text-center" colspan="3"> EMPLOYEE CONTRIBUTION </th>
          <th class="text-center" rowspan="2"> ALLOWANCE </th>              
          <th class="text-center" rowspan="2"> HDMF LOAN </th>
          <th class="text-center" rowspan="2"> SSS LOAN </th>
          <th class="text-center" rowspan="2"> COOP LOAN </th>
          <th class="text-center" rowspan="2"> REFUND<br>/ARNT </th>
          <th class="text-center" rowspan="2"> NET PAY </th>
        </tr>
        <tr>
          <th class="text-center"> HOURS </th>
          <th class="text-center"> AMOUNT </th>
          <th class="text-center"> SSS </th>
          <th class="text-center"> PHILHEALTH </th>
          <th class="text-center"> HDMF </th>
          
        </tr>
      </thead>
      <tbody>

    ';

    $ctr = 0;

    if (!empty($data['PayrollRecord']['PayrollRecordSub'])) {

        foreach ($data['PayrollRecord']['PayrollRecordSub'] as $key => $datas) {

            $output .= '
          <tr>
            <td>' . ($key + 1) . '</td>
            <td class = "text-center" style="mso-number-format:\@">' . $datas['employeeNumber'] . '</td>
            <td>' . $datas['full_name'] . '</td>
            <td class = "text-right">' . ($datas['rate_per_month'] > 0 ? fnumber($datas['rate_per_month'], 2) : '-') . '</td>
            <td class = "text-right">' . ($datas['tardiness'] > 0 ? fnumber($datas['tardiness'], 2) : '-') . '</td>
            <td class = "text-right">' . ($datas['totalOt'] > 0 ? fnumber($datas['totalOt'], 2) : '-') . '</td>
            <td class = "text-right">' . ($datas['over_time'] > 0 ? fnumber($datas['over_time'], 2) : '-') . '</td>
            <td class = "text-right">' . ($datas['gross_pay'] > 0 ? fnumber($datas['gross_pay'], 2) : '-') . '</td>
            <td class = "text-right">' . ($datas['gross_pay'] > 0 ? fnumber($datas['gross_pay'], 2) : '-') . '</td>
            <td class = "text-right">' . ($datas['tax_basis'] > 0 ? fnumber($datas['tax_basis'], 2) : '-') . '</td>
            <td class = "text-right">' . ($datas['tax'] > 0 ? fnumber($datas['tax'], 2) : '-') . '</td>
            <td class = "text-right">' . ($datas['sss'] > 0 ? fnumber($datas['sss'], 2) : '-') . '</td>
            <td class = "text-right">' . ($datas['philhealth'] > 0 ? fnumber($datas['philhealth'], 2) : '-') . '</td>
            <td class = "text-right">' . ($datas['pag_ibig'] > 0 ? fnumber($datas['pag_ibig'], 2) : '-') . '</td>
            <td class = "text-right">' . ($datas['allowances'] > 0 ? fnumber($datas['allowances'], 2) : '-') . '</td>
            <td class = "text-right">' . ($datas['hdmf_loan'] > 0 ? fnumber($datas['hdmf_loan'], 2) : '-') . '</td>
            <td class = "text-right">' . ($datas['sss_loan'] > 0 ? fnumber($datas['sss_loan'], 2) : '-') . '</td>
            <td class = "text-right">' . ($datas['coop_loan'] > 0 ? fnumber($datas['coop_loan'], 2) : '-') . '</td>
            <td class = "text-right">' . ($datas['refund'] > 0 ? fnumber($datas['refund'], 2) : '-') . '</td>
            <td class = "text-right">' . ($datas['net_income'] > 0 ? fnumber($datas['net_income'], 2) : '-') . '</td>
          </tr>
          
        ';
        }

        $output .= '
        <tr>
          <td colspan = "3">' . ($key + 1) . '</td>
          <td class = "text-right">' . ($total['rate_per_month'] > 0 ? fnumber($total['rate_per_month'], 2) : '-') . '</td>
          <td class = "text-right">' . ($total['tardiness'] > 0 ? fnumber($total['tardiness'], 2) : '-') . '</td>
          <td class = "text-right">' . ($total['hours'] > 0 ? fnumber($total['hours'], 2) : '-') . '</td>
          <td class = "text-right">' . ($total['over_time'] > 0 ? fnumber($total['over_time'], 2) : '-') . '</td>
          <td class = "text-right">' . ($total['gross_pay'] > 0 ? fnumber($total['gross_pay'], 2) : '-') . '</td>
          <td class = "text-right">' . ($total['gross_pay'] > 0 ? fnumber($total['gross_pay'], 2) : '-') . '</td>
          <td class = "text-right">' . ($total['tax_basis'] > 0 ? fnumber($total['tax_basis'], 2) : '-') . '</td>
          <td class = "text-right">' . ($total['tax'] > 0 ? fnumber($total['tax'], 2) : '-') . '</td>
          <td class = "text-right">' . ($total['sss'] > 0 ? fnumber($total['sss'], 2) : '-') . '</td>
          <td class = "text-right">' . ($total['philhealth'] > 0 ? fnumber($total['philhealth'], 2) : '-') . '</td>
          <td class = "text-right">' . ($total['pag_ibig'] > 0 ? fnumber($total['pag_ibig'], 2) : '-') . '</td>
          <td class = "text-right">' . ($data['PayrollRecord']['allowance'] > 0 ? fnumber($data['PayrollRecord']['allowance'], 2) : '-') . '</td>
          <td class = "text-right">' . ($total['hdmf_loan'] > 0 ? fnumber($total['hdmf_loan'], 2) : '-') . '</td>
          <td class = "text-right">' . ($total['sss_loan'] > 0 ? fnumber($total['sss_loan'], 2) : '-') . '</td>
          <td class = "text-right">' . ($total['coop_loan'] > 0 ? fnumber($total['coop_loan'], 2) : '-') . '</td>
          <td class = "text-right">' . ($total['refund'] > 0 ? fnumber($total['refund'], 2) : '-') . '</td>
          <td class = "text-right">' . ($data['PayrollRecord']['net'] > 0 ? fnumber($data['PayrollRecord']['net'], 2) : '-') . '</td>
        </tr>
        
      ';
    }

    $output .= '</table>';
    header("Content-Type: application/xls");
    header("Content-Disposition:attachment;filename=Payroll Generation.xls");
    echo $output;
    ?>
</body>