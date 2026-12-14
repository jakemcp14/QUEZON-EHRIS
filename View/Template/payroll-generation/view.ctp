<?php if (hasAccess('payroll generation/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW GENERATION OF PAYROLL </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 20%"> CODE : </th>
            <td class="uppercase italic">{{ data.PayrollRequest.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> PAYROLL CODE : </th>
            <td class="uppercase italic">{{ data.PayrollRecord.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> PAYROLL TYPE : </th>
            <td class="uppercase italic">{{ data.PayrollRecord.pay_type }}</td>
          </tr>
          <tr>
            <th class="text-right"> PAYROLL PERIOD : </th>
            <td class="uppercase italic">{{ data.PayrollRecord.period }}</td>
          </tr>
          <tr>
            <th class="text-right"> PAYEE : </th>
            <td class="uppercase italic">{{ data.PayrollRequest.charge_to }}</td>
          </tr>
          <tr>
            <th class="text-right"> EXPLANATION : </th>
            <td class="uppercase italic">{{ data.PayrollRequest.description }}</td>
          </tr>
          <tr>
            <th class="text-right"> REQUESTED BY : </th>
            <td class="uppercase italic">{{ data.Employee.full_name }}</td>
          </tr>
          <tr>              
            <th class="text-right"> AMOUNT : </th>
            <td class="uppercase italic">{{ data.PayrollRequest.amount | number : 2 }}</td>
          </tr>  
          <tr>           
            <th class="text-right"> REQUESTED DATE : </th>
            <td class="uppercase italic">{{ data.PayrollRequest.date }}</td>
          </tr>                     
        </table>
      </div>
    </div>
    <div class="clearfix"></div><hr>
    <div class="col-md-12">  
      <div class="row">
        <div class="clearfix"></div>
        <div class="col-md-12">        
          <div class="panel-group" id="accordion1">
            <div class="panel panel-default">
              <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion1" data-target="#appropriation">
                <h4 class="panel-title">
                  GENERAL APPROPRIATION ACT - PAYROLL
                </h4>
              </div>
              <div id="appropriation" class="panel-collapse collapse">
                <div class="panel-body">

                  <!-- MONTHLY SALARY -->
                  <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;" ng-show="data.PayrollRecord.type == 'MONTHLY SALARY'">
                    <div class="col-md-12">
                      <?php if (hasAccess('payroll generation/print general appropriation act payroll', $currentUser)): ?>
                      <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT </button>
                      <?php endif ?>
                      <?php if (hasAccess('payroll generation/export general appropriation act payroll', $currentUser)): ?>
                      <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="export()"><i class="fa fa-file-excel-o"></i> CSV </button>
                      <?php endif ?>
                    </div>
                    <div class="clearfix"></div><hr>
                    <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
                      <thead>
                        <tr class="bg-info">
                          <th colspan="28">GENERAL PAYROLL INFORMATION</th>
                        </tr>
                        <tr>
                          <th class="text-center" rowspan="2"> NO. </th>
                          <th class="text-center" rowspan="2"> EMPLOYEE NAME </th>
                          <th class="text-center" rowspan="2"> DESIGNATION </th>
                          <!-- <th class="text-center" rowspan="2"> MONTHLY SALARY<br>(2nd Tranche) </th> -->
                          <th class="text-center" rowspan="2"> MONTHLY SALARY </th>
                          <th class="text-center" rowspan="2"> RATA </th>
                          <th class="text-center" rowspan="2"> PERA </th>
                          <th class="text-center" rowspan="2"> W-TAX </th>
                          <th class="text-center" rowspan="2"> SSS<br>CONTRIBUTION </th>
                          <th class="text-center" rowspan="2"> LBP<br>LOAN </th>
                          <th class="text-center" rowspan="2"> DBP<br>LOAN </th>
                          <th class="text-center" rowspan="2"> EMERGENCY<br>LOAN </th>
                          <th class="text-center" colspan="2"> P/HEALTH </th>
                          <th class="text-center" colspan="2"> INSURANCE PREM. </th>
                          <th class="text-center" colspan="3"> PAG-IBIG </th>
                          <th class="text-center" rowspan="2"> STATE </th>
                          <th class="text-center" rowspan="2"> GFAL </th>
                          <th class="text-center" rowspan="2"> CONSO </th>
                          <th class="text-center" rowspan="2"> MPL<br>LITE </th>
                          <th class="text-center" rowspan="2"> POLICY </th>
                          <th class="text-center" rowspan="2"> CPL </th>
                          <th class="text-center" rowspan="2"> MPL </th>
                          <th class="text-center" rowspan="2"> PAC-IBIG<br>LOAN </th>
                          <th class="text-center" rowspan="2"> NET SALARY </th>
                          <th class="text-center" rowspan="2"> SIGNATURE<br>OF PAYEE </th>
                        </tr>
                        <tr>
                          <th class="text-center"> P/S </th>
                          <th class="text-center"> G/S </th>
                          <th class="text-center"> P/S </th>
                          <th class="text-center"> G/S </th>
                          <th class="text-center"> P/S </th>
                          <th class="text-center"> G/S </th>
                          <th class="text-center"> INS </th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="sub in data.PayrollRecord.PayrollRecordSub">
                          <td class="text-center">{{ $index + 1 }}</td>
                          <td class="text-left uppercase">{{ sub.full_name }}</td>
                          <td class="text-left uppercase">{{ sub.position }}</td>
                          <td class="text-right">{{ (sub.rate_per_month || 0) | number : 2 }}</td>
                          <td class="text-right">{{ getRataAmount(sub) | number : 2 }}</td>
                          <td class="text-right">{{ getPeraAmount(sub) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.tax || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.sss || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.lbp_loan || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.dbp_loan || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.emergency_loan || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.ph_ps || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.ph_gs || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.ins_ps || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.ins_gs || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.pag_ps || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.pag_gs || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.pag_ibig || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.state || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.gfal || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.conso || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.mpl_lite || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.policy || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.cpl || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.mpl || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.hdmf_loan || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (sub.net_income || 0) | number : 2 }}</td>
                          <td class="text-center"></td>
                        </tr>
                        <tr ng-if="data.PayrollRecord.PayrollRecordSub.length == 0">
                          <td colspan="28" class="text-center">No data available...</td>
                        </tr>
                      </tbody>
                      <tr ng-if="data.PayrollRecord.PayrollRecordSub.length > 0">
                        <th class="text-left" colspan="3">GRAND TOTAL</th>
                        <th class="text-right"><i>{{ (total.rate_per_month || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ getTotalRata(data.PayrollRecord.PayrollRecordSub) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ getTotalPera(data.PayrollRecord.PayrollRecordSub) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.tax || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.sss || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.lbp_loan || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.dbp_loan || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.emergency_loan || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.ph_ps || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.ph_gs || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.ins_ps || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.ins_gs || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.pag_ps || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.pag_gs || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.pag_ibig || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.state || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.gfal || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.conso || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.mpl_lite || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.policy || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.cpl || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.mpl || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (total.hdmf_loan || 0) | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ (data.PayrollRecord.net || 0) | number : 2 }}</i></th>
                        <th></th>
                      </tr>
                    </table>
                  </div>

                  <!-- OVERTIME -->
                  <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;" ng-show="data.PayrollRecord.type == 'OVERTIME'">
                    <div class="col-md-12">
                      <?php if (hasAccess('payroll generation/print general appropriation act payroll', $currentUser)): ?>
                      <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printOvertime()"><i class="fa fa-print"></i> PRINT </button>
                      <?php endif ?>
                      <?php if (hasAccess('payroll generation/export general appropriation act payroll', $currentUser)): ?>
                      <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="exportOvertime()"><i class="fa fa-file-excel-o"></i> CSV </button>
                      <?php endif ?>
                    </div>
                    <div class="clearfix"></div><hr>
                    <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
                      <thead>
                        <tr class="bg-info">
                          <th colspan="11">GENERAL PAYROLL INFORMATION</th>
                        </tr>
                        <tr>
                          <th class="text-center"> NO. </th>
                          <th class="text-center"> NAME </th>
                          <th class="text-center"> POSITION </th>
                          <th class="text-center"> EMPLOYEE<br>NO. </th>
                          <th class="text-center"> DAILY RATE </th>
                          <th class="text-center"> MONTHLY SALARY </th>
                          <th class="text-center"> NO. OF HOURS<br>WEEKDAY (125%) </th>
                          <th class="text-center"> AMOUNT </th>
                          <th class="text-center"> NO. OF HOURS<br>WEEKENDS/LEGAL & SPECIAL<br>HOLIDAYS (125%) </th>
                          <th class="text-center"> AMOUNT </th>
                          <th class="text-center"> TOTAL OVERTIME PAY </th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="data in data.PayrollRecord.PayrollRecordSub">
                          <td class="text-center">{{ $index + 1 }}</td>
                          <td class="text-left uppercase">{{ data.full_name }}</td>
                          <td class="text-left uppercase">{{ data.position }}</td>
                          <td class="text-center">{{ data.employeeNumber }}</td>
                          <td class="text-right">{{ (data.rate_per_day || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.rate_per_month || 0) | number : 2 }}</td>
                          <td class="text-right">{{ data.totalHours || '0.00' }}</td>
                          <td class="text-right">{{ (data.regular_ot || 0) | number : 2 }}</td>
                          <td class="text-right">{{ data.totalHoursHoliday || '0.00' }}</td>
                          <td class="text-right">{{ (data.holiday_ot || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.net_income || 0) | number : 2 }}</td>
                        </tr>
                        <tr ng-if="datas.PayrollRecordSub == ''">
                          <td colspan="11" class="text-center">No data available...</td>
                        </tr>
                        <tr ng-if="datas.PayrollRecordSub != ''">
                          <th class="text-left" colspan="5"> TOTAL </th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.gross || 0) | number : 2 }}</i></th>
                          <th></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.regular_ot || 0) | number : 2 }}</i></th>
                          <th></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.holiday_ot || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.net || 0) | number : 2 }}</i></th>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <!-- ALLOWANCE (non-RATA) -->
                  <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;" ng-show="data.PayrollRecord.type == 'ALLOWANCE' && data.PayrollRecord.pay_type_value != 'RATA'">
                    <div class="col-md-12">
                      <?php if (hasAccess('payroll generation/print general appropriation act payroll', $currentUser)): ?>
                      <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printAllowance()"><i class="fa fa-print"></i> PRINT </button>
                      <?php endif ?>
                      <?php if (hasAccess('payroll generation/export general appropriation act payroll', $currentUser)): ?>
                      <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="exportAllowance()"><i class="fa fa-file-excel-o"></i> CSV </button>
                      <?php endif ?>
                    </div>
                    <div class="clearfix"></div><hr>
                    <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
                      <thead>
                        <tr class="bg-info">
                          <th colspan="5">GENERAL PAYROLL INFORMATION</th>
                        </tr>
                        <tr>
                          <th class="text-center"> NO. </th>
                          <th class="text-center"> NAME </th>
                          <th class="text-center"> POSITION </th>
                          <th class="text-center uppercase"> {{ data.PayrollRecord.pay_type_value }} </th>
                          <th class="text-center"> NET AMOUNT RECEIVED </th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="data in data.PayrollRecord.PayrollRecordSub">
                          <td class="text-center">{{ $index + 1 }}</td>
                          <td class="text-left uppercase">{{ data.full_name }}</td>
                          <td class="text-left uppercase">{{ data.position }}</td>
                          <td class="text-right">{{ (data.allowances || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.net_income || 0) | number : 2 }}</td>
                        </tr>
                        <tr ng-if="datas.PayrollRecordSub == ''">
                          <td colspan="5" class="text-center">No data available...</td>
                        </tr>
                        <tr ng-if="datas.PayrollRecordSub != ''">
                          <th class="text-left" colspan="3"> TOTAL </th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.allowance || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.net || 0) | number : 2 }}</i></th>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <!-- ALLOWANCE (RATA) -->
                  <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;" ng-show="data.PayrollRecord.type == 'ALLOWANCE' && data.PayrollRecord.pay_type_value == 'RATA'">
                    <div class="col-md-12">
                      <?php if (hasAccess('payroll generation/print general appropriation act payroll', $currentUser)): ?>
                      <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printRataAllowance()"><i class="fa fa-print"></i> PRINT </button>
                      <?php endif ?>
                      <?php if (hasAccess('payroll generation/export general appropriation act payroll', $currentUser)): ?>
                      <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="exportRataAllowance()"><i class="fa fa-file-excel-o"></i> CSV </button>
                      <?php endif ?>
                    </div>
                    <div class="clearfix"></div><hr>
                    <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
                      <thead>
                        <tr class="bg-info">
                          <th colspan="11">GENERAL PAYROLL INFORMATION</th>
                        </tr>
                        <tr>
                          <th class="text-center"> NO. </th>
                          <th class="text-center"> NAME OF EMPLOYEE </th>
                          <th class="text-center"> POSITION </th>
                          <th class="text-center"> MONTHLY<br>SALARY </th>
                          <th class="text-center"> REPRESENTATION<br>ALLOWANCE </th>
                          <th class="text-center"> DEDUCTIONS </th>
                          <th class="text-center"> TOTAL </th>
                          <th class="text-center"> TRANSPORTATION<br>ALLOWANCE </th>
                          <th class="text-center"> DEDUCTIONS </th>
                          <th class="text-center"> TOTAL </th>
                          <th class="text-center"> NET AMOUNT </th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="data in data.PayrollRecord.PayrollRecordSub">
                          <td class="text-center">{{ $index + 1 }}</td>
                          <td class="text-left uppercase">{{ data.full_name }}</td>
                          <td class="text-left uppercase">{{ data.position }}</td>
                          <td class="text-right">{{ (data.rate_per_month || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.allowances || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.deduction || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.total || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.allowance_2 || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.deduction_2 || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.total2 || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.net_income || 0) | number : 2 }}</td>
                        </tr>
                        <tr ng-if="datas.PayrollRecordSub == ''">
                          <td colspan="11" class="text-center">No data available...</td>
                        </tr>
                        <tr ng-if="datas.PayrollRecordSub != ''">
                          <th class="text-left" colspan="3"> TOTAL </th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.gross || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.allowance || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.deduction || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.total || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.allowance_2 || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.deduction_2 || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.total2 || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.net || 0) | number : 2 }}</i></th>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <!-- MONETIZATION -->
                  <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;" ng-show="data.PayrollRecord.type == 'MONETIZATION'">
                    <div class="col-md-12">
                      <?php if (hasAccess('payroll generation/print general appropriation act payroll', $currentUser)): ?>
                      <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printMoney()"><i class="fa fa-print"></i> PRINT </button>
                      <?php endif ?>
                      <?php if (hasAccess('payroll generation/export general appropriation act payroll', $currentUser)): ?>
                      <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="exportMoney()"><i class="fa fa-file-excel-o"></i> CSV </button>
                      <?php endif ?>
                    </div>
                    <div class="clearfix"></div><hr>
                    <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
                      <thead>
                        <tr class="bg-info">
                          <th colspan="7">GENERAL PAYROLL INFORMATION</th>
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
                      <tbody>
                        <tr ng-repeat="data in data.PayrollRecord.PayrollRecordSub">
                          <td class="text-center">{{ $index + 1 }}</td>
                          <td class="text-left uppercase">{{ data.full_name }}</td>
                          <td class="text-left uppercase">{{ data.position }}</td>
                          <td class="text-right">{{ (data.rate_per_month || 0) | number : 2 }}</td>
                          <td class="text-center">{{ (data.monetization || 0) | number : 0 }}</td>
                          <td class="text-center">{{ data.constant_factor || '0.00' }}</td>
                          <td class="text-right">{{ (data.net_income || 0) | number : 2 }}</td>
                        </tr>
                        <tr ng-if="datas.PayrollRecordSub == ''">
                          <td colspan="7" class="text-center">No data available...</td>
                        </tr>
                        <tr ng-if="datas.PayrollRecordSub != ''">
                          <th class="text-left" colspan="3"> TOTAL </th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.gross || 0) | number : 2 }}</i></th>
                          <th class="text-center"><i>{{ (data.PayrollRecord.monetization || 0) | number : 0 }}</i></th>
                          <th></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.net || 0) | number : 2 }}</i></th>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <!-- INCENTIVE -->
                  <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;" ng-show="data.PayrollRecord.type == 'INCENTIVE'">
                    <div class="col-md-12">
                      <?php if (hasAccess('payroll generation/print general appropriation act payroll', $currentUser)): ?>
                      <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printIncentive()"><i class="fa fa-print"></i> PRINT </button>
                      <?php endif ?>
                      <?php if (hasAccess('payroll generation/export general appropriation act payroll', $currentUser)): ?>
                      <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="exportIncentive()"><i class="fa fa-file-excel-o"></i> CSV </button>
                      <?php endif ?>
                    </div>
                    <div class="clearfix"></div><hr>
                    <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
                      <thead>
                        <tr class="bg-info">
                          <th colspan="8">GENERAL PAYROLL INFORMATION</th>
                        </tr>
                        <tr>
                          <th class="text-center" rowspan="2"> NO. </th>
                          <th class="text-center" rowspan="2"> NAME </th>
                          <th class="text-center" rowspan="2"> POSITION </th>
                          <th class="text-center" rowspan="2"> SALARY </th>
                          <th class="text-center" rowspan="2"> AMOUNT </th>
                          <th class="text-center" rowspan="2"> NET AMOUNT DUE </th>
                          <th class="text-center" colspan="2"> REMARKS </th>
                        </tr>
                        <tr>
                          <th class="text-center"> ORIGINAL APPOINTMENT </th>
                          <th class="text-center"> SIGNATURE </th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="data in data.PayrollRecord.PayrollRecordSub">
                          <td class="text-center">{{ $index + 1 }}</td>
                          <td class="text-left uppercase">{{ data.full_name }}</td>
                          <td class="text-left uppercase">{{ data.position }}</td>
                          <td class="text-right">{{ (data.rate_per_month || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.allowances || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.net_income || 0) | number : 2 }}</td>
                          <td class="text-center">{{ data.date_appointment || '' }}</td>
                          <td class="text-center"></td>
                        </tr>
                        <tr ng-if="datas.PayrollRecordSub == ''">
                          <td colspan="8" class="text-center">No data available...</td>
                        </tr>
                        <tr ng-if="datas.PayrollRecordSub != ''">
                          <th class="text-left" colspan="3"> TOTAL </th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.gross || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.allowance || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.net || 0) | number : 2 }}</i></th>
                          <th></th>
                          <th></th>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <!-- STEP INCREMENT -->
                  <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;" ng-show="data.PayrollRecord.type == 'STEP INCREMENT'">
                    <div class="col-md-12">
                      <?php if (hasAccess('payroll generation/print general appropriation act payroll', $currentUser)): ?>
                      <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printNosi()"><i class="fa fa-print"></i> PRINT </button>
                      <?php endif ?>
                      <?php if (hasAccess('payroll generation/export general appropriation act payroll', $currentUser)): ?>
                      <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="exportNosi()"><i class="fa fa-file-excel-o"></i> CSV </button>
                      <?php endif ?>
                    </div>
                    <div class="clearfix"></div><hr>
                    <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
                      <thead>
                        <tr class="bg-info">
                          <th colspan="12">GENERAL PAYROLL INFORMATION</th>
                        </tr>
                        <tr>
                          <th class="text-center" rowspan="2"> NO. </th>
                          <th class="text-center" rowspan="2"> NAME OF EMPLOYEE </th>
                          <th class="text-center" rowspan="2"> POSITION </th>
                          <th class="text-center" rowspan="2"> ADJUSTED<br>MONTHLY<br>BASIC SALARY </th>
                          <th class="text-center uppercase" rowspan="2"> BASIC SALARY<br>AS OF<br>{{ data.PayrollRecord.startDate | dateFormat : 'MMMM yyyy' }} </th>
                          <th class="text-center" rowspan="2"> SALARY<br>DIFFERENTIAL </th>
                          <th class="text-center" rowspan="2"> SALARY DIFFERENTIAL AS OF<br>DATE OF STEP INCREMENT </th>
                          <th class="text-center" colspan="2"> DEDUCTIONS </th>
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
                      <tbody>
                        <tr ng-repeat="data in data.PayrollRecord.PayrollRecordSub">
                          <td class="text-center">{{ $index + 1 }}</td>
                          <td class="text-left uppercase">{{ data.full_name }}</td>
                          <td class="text-left uppercase">{{ data.position }}</td>
                          <td class="text-right">{{ (data.rate_per_month || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.old_rate_per_month || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.salary_differential || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.basic || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.gsis || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.philhealth || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.net_income || 0) | number : 2 }}</td>
                          <td class="text-center">{{ data.promotion_date || '' }}</td>
                          <td class="text-center"></td>
                        </tr>
                        <tr ng-if="datas.PayrollRecordSub == ''">
                          <td colspan="12" class="text-center">No data available...</td>
                        </tr>
                        <tr ng-if="datas.PayrollRecordSub != ''">
                          <th class="text-left" colspan="3"> TOTAL </th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.gross || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.gross2 || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.salary_differential || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.basic || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (total.gsis || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (total.philhealth || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.net || 0) | number : 2 }}</i></th>
                          <th></th>
                          <th></th>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <!-- PROMOTION -->
                  <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;" ng-show="data.PayrollRecord.type == 'PROMOTION'">
                    <div class="col-md-12">
                      <?php if (hasAccess('payroll generation/print general appropriation act payroll', $currentUser)): ?>
                      <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printPromotion()"><i class="fa fa-print"></i> PRINT </button>
                      <?php endif ?>
                      <?php if (hasAccess('payroll generation/export general appropriation act payroll', $currentUser)): ?>
                      <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="exportPromotion()"><i class="fa fa-file-excel-o"></i> CSV </button>
                      <?php endif ?>
                    </div>
                    <div class="clearfix"></div><hr>
                    <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
                      <thead>
                        <tr class="bg-info">
                          <th colspan="13">GENERAL PAYROLL INFORMATION</th>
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
                      <tbody>
                        <tr ng-repeat="data in data.PayrollRecord.PayrollRecordSub">
                          <td class="text-center">{{ $index + 1 }}</td>
                          <td class="text-left uppercase">{{ data.full_name }}</td>
                          <td class="text-left uppercase">{{ data.position }}</td>
                          <td class="text-right">{{ (data.rate_per_month || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.old_rate_per_month || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.salary_differential || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.basic || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.gsis || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.philhealth || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.tax || 0) | number : 2 }}</td>
                          <td class="text-right">{{ (data.net_income || 0) | number : 2 }}</td>
                          <td class="text-center">{{ data.promotion_date || '' }}</td>
                          <td class="text-center"></td>
                        </tr>
                        <tr ng-if="datas.PayrollRecordSub == ''">
                          <td colspan="13" class="text-center">No data available...</td>
                        </tr>
                        <tr ng-if="datas.PayrollRecordSub != ''">
                          <th class="text-left" colspan="3"> TOTAL </th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.gross || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.gross2 || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.salary_differential || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.basic || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (total.gsis || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (total.philhealth || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (total.tax || 0) | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ (data.PayrollRecord.net || 0) | number : 2 }}</i></th>
                          <th></th>
                          <th></th>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="clearfix"></div><hr>
    <div class="col-md-12">
      <div class="pull-right">
        <?php if (hasAccess('payroll generation/approve', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="approve(data.PayrollRequest)" ng-disabled="data.PayrollRequest.approvedStatus" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
        <?php  endif ?>
        <?php if (hasAccess('payroll generation/disapprove', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="disapprove(data.PayrollRequest)" ng-disabled="data.PayrollRequest.disapprovedStatus" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-times"></i> DISAPPROVED </a>
        <?php  endif ?>
        <?php if (hasAccess('payroll generation/edit', $currentUser)): ?>
          <a href="#/payroll-generation/edit/{{ data.PayrollRequest.id }}" ng-disabled="data.PayrollRequest.approvedStatus || data.PayrollRequest.disapprovedStatus" class="btn btn-primary btn-sm btn-min"><i class="fa fa-pencil"></i> EDIT </a>
        <?php  endif ?>
      </div>
    </div>
  </div>
</div>
<?php  endif ?>
<div class="modal fade" id="approval-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title"> CHECK DETAILS</h4>
      </div>
      <div class="modal-body">
        <form id="bank_form">
          <div class="col-md-12">
            <div class="form-group">
              <label>SELECT BANK <i class="required">*</i></label>
              <select class="form-control" ng-model="app.bank" id="bank" ng-options="opt.id as opt.value for opt in bank_coas" data-validation-engine="validate[required]"></select>
              <option value=""></option>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>CHECK NUMBER </label>
              <input type="text" number class="form-control"  ng-model="app.check_number" >
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>CHECK DATE <i class="required">*</i></label>
              <input type="text"  class="form-control datepicker" ng-model="app.check_date" ng-init="app.check_date = today" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-disabled="app.bank == '' || app.bank == null || app.check_date == '' || app.check_date == null" ng-click="final_approve()"> APPROVE</button>
        </div> 
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->