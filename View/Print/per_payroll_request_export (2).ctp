<body>
<?php 
$output = '';

// Replace the original $logoUrl line with this logic:
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$domainName = $_SERVER['HTTP_HOST'];
$serverUrl = $protocol . $domainName;

$logoUrl = $serverUrl . '/assets/img/quezonlogo.png';

if (!empty($grouped)) {
    $globalRowCtr = 1;

    foreach ($grouped as $groupKey => $group) {
        // --- OFFICE HEADER ---
        $output .= '
        <table class="table" border="1" style="border-collapse: collapse; font-family: Arial, sans-serif; font-size: 11px; margin-bottom: 30px;">
          <thead>
            <tr>
              <th colspan="10" style="border: none;"></th>
              
              <th colspan="3" style="text-align: center; border: none; vertical-align: middle;">
                <img src="' . $logoUrl . '" width="85" height="60" alt="Municipality of Quezon, Palawan logo" />
              </th>
              
              <th colspan="18" style="text-align: left; font-size: 16px; font-weight: bold; border: none; vertical-align: middle;">
                MUNICIPALITY OF QUEZON, PALAWAN
              </th>
            </tr>
            <tr>
              <th colspan="27" style="text-align: center; font-size: 14px; border: none;">Monthly Salary</th>
            </tr>
            <tr>
              <th colspan="27" style="text-align: center; font-size: 12px; border: none; padding-bottom: 10px;">For the Month of April 2026</th>
            </tr>
            <tr>
              <th colspan="27" style="font-weight: bold; background-color: #e6f2ff; text-align: center; font-size: 13px; padding: 6px; border: 1px solid #ccc;">
                ' . strtoupper($group['office_name']) . '
              </th>
            </tr>
            
            <tr style="background-color: #f2f2f2;">
              <th rowspan="2" style="text-align: center; vertical-align: middle;">No.</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">Employees Name</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">Designation</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">MONTHLY SALARY<br>(2nd Tranche)</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">RATA</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">PERA</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">W-TAX</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">SSS<br>Contribution</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">LBP<br>LOAN</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">DBP<br>LOAN</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">EMERGENCY<br>LOAN</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">P/HEALTH<br>LOAN</th>
              <th colspan="2" style="text-align: center;">P/HEALTH</th>
              <th colspan="2" style="text-align: center;">INSURANCE PREM.</th>
              <th colspan="2" style="text-align: center;">PAG-IBIG</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">STATE<br>INS</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">GFAL<br>LOAN</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">CONSO<br>LOAN</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">MPL<br>LITE</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">POLICY</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">CPL</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">MPL</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">PAG-IBIG<br>LOAN</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">NET SALARY</th>
              <th rowspan="2" style="text-align: center; vertical-align: middle;">Signature of<br>Payee</th>
            </tr>
            <tr style="background-color: #f2f2f2;">
              <th style="text-align: center;">P/S</th>
              <th style="text-align: center;">G/S</th>
              <th style="text-align: center;">P/S</th>
              <th style="text-align: center;">G/S</th>
              <th style="text-align: center;">P/S</th>
              <th style="text-align: center;">G/S</th>
            </tr>
          </thead>
          <tbody>
        ';

        // Initialize Subtotals
        $subTotals = [
            'salary' => 0, 'rata' => 0, 'pera' => 0, 'wtax' => 0, 'sss_contrib' => 0,
            'lbp_loan' => 0, 'dbp_loan' => 0, 'emergency' => 0, 'phealth_loan' => 0,
            'ph_ps' => 0, 'ph_gs' => 0, 'ins_ps' => 0, 'ins_gs' => 0,
            'pagibig_ps' => 0, 'pagibig_gs' => 0, 'state_ins' => 0, 'gfal' => 0,
            'conso' => 0, 'mpl_lite' => 0, 'policy' => 0, 'cpl' => 0, 'mpl' => 0,
            'pagibig_loan' => 0, 'net' => 0
        ];

        // --- EMPLOYEE ROWS ---
        foreach ($group['rows'] as $datas) {
            $salary      = floatval(isset($datas['rate_per_month']) ? $datas['rate_per_month'] : 0);
            $rata        = floatval(isset($datas['rata']) ? $datas['rata'] : 0);
            $pera        = floatval(isset($datas['pera']) ? $datas['pera'] : 0);
            $wtax        = floatval(isset($datas['tax']) ? $datas['tax'] : 0);
            $sss_contrib = floatval(isset($datas['sss']) ? $datas['sss'] : 0);
            $lbp_loan    = floatval(isset($datas['lbp_loan']) ? $datas['lbp_loan'] : 0);
            $dbp_loan    = floatval(isset($datas['dbp_loan']) ? $datas['dbp_loan'] : 0);
            $emergency   = floatval(isset($datas['emergency_loan']) ? $datas['emergency_loan'] : 0);
            $phealth_loan= floatval(isset($datas['phealth_loan']) ? $datas['phealth_loan'] : 0);
            $ph_ps       = floatval(isset($datas['philhealth_ps']) ? $datas['philhealth_ps'] : 0);
            $ph_gs       = floatval(isset($datas['philhealth_gs']) ? $datas['philhealth_gs'] : 0);
            $ins_ps      = floatval(isset($datas['insurance_ps']) ? $datas['insurance_ps'] : 0);
            $ins_gs      = floatval(isset($datas['insurance_gs']) ? $datas['insurance_gs'] : 0);
            $pagibig_ps  = floatval(isset($datas['pag_ibig_ps']) ? $datas['pag_ibig_ps'] : 0);
            $pagibig_gs  = floatval(isset($datas['pag_ibig_gs']) ? $datas['pag_ibig_gs'] : 0);
            $state_ins   = floatval(isset($datas['state_ins']) ? $datas['state_ins'] : 0);
            $gfal        = floatval(isset($datas['gfal_loan']) ? $datas['gfal_loan'] : 0);
            $conso       = floatval(isset($datas['conso_loan']) ? $datas['conso_loan'] : 0);
            $mpl_lite    = floatval(isset($datas['mpl_lite']) ? $datas['mpl_lite'] : 0);
            $policy      = floatval(isset($datas['policy_loan']) ? $datas['policy_loan'] : 0);
            $cpl         = floatval(isset($datas['cpl_loan']) ? $datas['cpl_loan'] : 0);
            $mpl         = floatval(isset($datas['mpl_loan']) ? $datas['mpl_loan'] : 0);
            $pagibig_loan= floatval(isset($datas['hdmf_loan']) ? $datas['hdmf_loan'] : 0);
            $net         = floatval(isset($datas['net_income']) ? $datas['net_income'] : 0);

            // Accumulate Subtotals
            $subTotals['salary']       += $salary;
            $subTotals['rata']         += $rata;
            $subTotals['pera']         += $pera;
            $subTotals['wtax']         += $wtax;
            $subTotals['sss_contrib']  += $sss_contrib;
            $subTotals['lbp_loan']     += $lbp_loan;
            $subTotals['dbp_loan']     += $dbp_loan;
            $subTotals['emergency']    += $emergency;
            $subTotals['phealth_loan'] += $phealth_loan;
            $subTotals['ph_ps']        += $ph_ps;
            $subTotals['ph_gs']        += $ph_gs;
            $subTotals['ins_ps']       += $ins_ps;
            $subTotals['ins_gs']       += $ins_gs;
            $subTotals['pagibig_ps']   += $pagibig_ps;
            $subTotals['pagibig_gs']   += $pagibig_gs;
            $subTotals['state_ins']    += $state_ins;
            $subTotals['gfal']         += $gfal;
            $subTotals['conso']        += $conso;
            $subTotals['mpl_lite']     += $mpl_lite;
            $subTotals['policy']       += $policy;
            $subTotals['cpl']          += $cpl;
            $subTotals['mpl']          += $mpl;
            $subTotals['pagibig_loan'] += $pagibig_loan;
            $subTotals['net']          += $net;

            $output .= '
            <tr>
              <td style="text-align: center;">' . sprintf("%02d", $globalRowCtr) . '</td>
              <td style="white-space: nowrap;">' . strtoupper($datas['full_name']) . '</td>
              <td style="white-space: nowrap;">' . (isset($datas['office_name']) ? $datas['office_name'] : '-') . '</td>
              <td style="text-align: right;">' . ($salary > 0 ? fnumber($salary, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($rata > 0 ? fnumber($rata, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($pera > 0 ? fnumber($pera, 2) : '-') . '</td>
              <td style="text-align: right; background-color: #ffffcc;">' . ($wtax > 0 ? fnumber($wtax, 2) : '-') . '</td>
              <td style="text-align: right; background-color: #ffffcc;">' . ($sss_contrib > 0 ? fnumber($sss_contrib, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($lbp_loan > 0 ? fnumber($lbp_loan, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($dbp_loan > 0 ? fnumber($dbp_loan, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($emergency > 0 ? fnumber($emergency, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($phealth_loan > 0 ? fnumber($phealth_loan, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($ph_ps > 0 ? fnumber($ph_ps, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($ph_gs > 0 ? fnumber($ph_gs, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($ins_ps > 0 ? fnumber($ins_ps, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($ins_gs > 0 ? fnumber($ins_gs, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($pagibig_ps > 0 ? fnumber($pagibig_ps, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($pagibig_gs > 0 ? fnumber($pagibig_gs, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($state_ins > 0 ? fnumber($state_ins, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($gfal > 0 ? fnumber($gfal, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($conso > 0 ? fnumber($conso, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($mpl_lite > 0 ? fnumber($mpl_lite, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($policy > 0 ? fnumber($policy, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($cpl > 0 ? fnumber($cpl, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($mpl > 0 ? fnumber($mpl, 2) : '-') . '</td>
              <td style="text-align: right;">' . ($pagibig_loan > 0 ? fnumber($pagibig_loan, 2) : '-') . '</td>
              <td style="text-align: right; font-weight: bold;">' . ($net > 0 ? fnumber($net, 2) : '-') . '</td>
              <td style="text-align: center; color: #ccc;">' . $globalRowCtr . '</td>
            </tr>
            ';
            $globalRowCtr++;
        }

        // --- OFFICE FOOTER (Subtotals) ---
        $output .= '
        <tr style="font-weight: bold; background-color: #fafafa;">
          <td colspan="3" style="text-align: right;">TOTAL (' . $group['office_name'] . '):</td>
          <td style="text-align: right;">' . ($subTotals['salary'] > 0 ? fnumber($subTotals['salary'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['rata'] > 0 ? fnumber($subTotals['rata'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['pera'] > 0 ? fnumber($subTotals['pera'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['wtax'] > 0 ? fnumber($subTotals['wtax'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['sss_contrib'] > 0 ? fnumber($subTotals['sss_contrib'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['lbp_loan'] > 0 ? fnumber($subTotals['lbp_loan'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['dbp_loan'] > 0 ? fnumber($subTotals['dbp_loan'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['emergency'] > 0 ? fnumber($subTotals['emergency'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['phealth_loan'] > 0 ? fnumber($subTotals['phealth_loan'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['ph_ps'] > 0 ? fnumber($subTotals['ph_ps'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['ph_gs'] > 0 ? fnumber($subTotals['ph_gs'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['ins_ps'] > 0 ? fnumber($subTotals['ins_ps'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['ins_gs'] > 0 ? fnumber($subTotals['ins_gs'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['pagibig_ps'] > 0 ? fnumber($subTotals['pagibig_ps'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['pagibig_gs'] > 0 ? fnumber($subTotals['pagibig_gs'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['state_ins'] > 0 ? fnumber($subTotals['state_ins'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['gfal'] > 0 ? fnumber($subTotals['gfal'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['conso'] > 0 ? fnumber($subTotals['conso'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['mpl_lite'] > 0 ? fnumber($subTotals['mpl_lite'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['policy'] > 0 ? fnumber($subTotals['policy'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['cpl'] > 0 ? fnumber($subTotals['cpl'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['mpl'] > 0 ? fnumber($subTotals['mpl'], 2) : '-') . '</td>
          <td style="text-align: right;">' . ($subTotals['pagibig_loan'] > 0 ? fnumber($subTotals['pagibig_loan'], 2) : '-') . '</td>
          <td style="text-align: right; background-color: #ffffcc;">' . ($subTotals['net'] > 0 ? fnumber($subTotals['net'], 2) : '-') . '</td>
          <td></td>
        </tr>
        </tbody>
        </table>';

        // --- OFFICE CERTIFICATION FOOTER ---
        $output .= '
        <table border="0" cellspacing="0" cellpadding="0" style="font-family: Arial, sans-serif; font-size: 10px; width: 100%; margin-bottom: 20px; border: none !important; border-collapse: collapse;">
          <tr style="border: none !important;">
            <td colspan="4" valign="top" style="border: none !important; text-align: justify; width: 30%;">
              <b>(1) I HEREBY CERTIFY</b> on my official oath that the above PAYROLL is correct, and that services above stated have been duly rendered. Payment for such services is also hereby approved from the appropriation indicated.<br><br><br><br>
              <span style="text-decoration: underline; font-weight: bold;">NATIVIDAD ISABEL R. MAGBALON</span><br>Municipal Mayor
            </td>
            <td colspan="3" style="border: none !important; width: 5%;"></td>
            <td colspan="7" valign="top" style="border: none !important; text-align: center; width: 30%;">
              <b>(4) APPROVED:</b><br><br><br><br><br>
              <span style="text-decoration: underline; font-weight: bold;">NATIVIDAD ISABEL R. MAGBALON</span><br>Municipal Mayor
            </td>
            <td colspan="3" style="border: none !important; width: 5%;"></td>
            <td colspan="4" valign="top" style="border: none !important; text-align: justify; width: 30%;">
              <b>(5) I HEREBY CERTIFY</b> on my official oath that I have paid in cash to each official and employee whose name appears on the above roll the amount set opposite his name, under column 21, he having signed or marked his name under column 24, above, in my presence and at the time that payment was made to him, in acknowledgment of receipt of the money paid him.<br><br><br>
              <span style="text-decoration: underline; font-weight: bold;">RONNIE G. FERRIOL</span><br>Municipal Treasurer
            </td>
          </tr>
        </table>
        
        <table border="0" style="border-collapse: collapse;">
          <tr><td style="height: 40px; border: none;"></td></tr>
        </table>
        ';
    }

} else {
    $output .= '<table border="1"><tr><td class="text-center">No payroll data found.</td></tr></table>';
}

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Municipality_Quezon_Payroll.xls");
echo $output;
exit();
?>
</body>