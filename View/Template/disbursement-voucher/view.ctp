<?php if (hasAccess('disbursement voucher/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> DISBURSEMENT VOUCHER INFORMATION</div>
  <div class="panel-body">
    <div class="col-md-12">
      <table class="table vcenter">
        <tr>
          <th class="text-right" style="width: 15%"> TYPE OF REMMITANCE : </th>
          <td class="uppercase italic">{{ data.AccountingEntry.type_of_remmitance }}</td>
        </tr>
        <tr>
          <th class="text-right"> PAYROLL GENERATION CODE : </th>
          <td class="uppercase italic">{{ data.PayrollRequest.code }}</td>
        </tr>
        <!-- <tr>
          <th class="text-right"> FUND CLUSTER : </th>
          <td class="uppercase italic">{{ data.AccountingEntry.fund_cluster }}</td>
        </tr> -->
        <tr>
          <th class="text-right"> DV. NO : </th>
          <td class="uppercase italic">{{ data.AccountingEntry.code }}</td>
        </tr>
        <!-- <tr>
          <th class="text-right"> ORS/BURS NO. : </th>
          <td class="uppercase italic">{{ data.AccountingEntry.ors_no }}</td>
        </tr> -->
        <tr>
          <th class="text-right"> MODE OF PROCUREMENT : </th>
          <td class="uppercase italic">{{ data.AccountingEntry.modeofpayment }} {{ data.AccountingEntry.modeofpayment == 'OTHERS' ? ' - '+ data.AccountingEntry.mode_of_procurement_other : ''}}</td>
        </tr>
        <tr>
          <th class="text-right"> PAYEE : </th>
          <td class="uppercase italic">{{ data.AccountingEntry.name }}</td>
        </tr>
        <tr>
          <th class="text-right"> TIN/EMPLOYEE NO. : </th>
          <td class="uppercase italic">{{ data.AccountingEntry.employee_no }}</td>
        </tr>
        <tr>
          <th class="text-right"> ADDRESS : </th>
          <td class="uppercase italic">{{ data.AccountingEntry.address }}</td>
        </tr>
        <tr>
          <th class="text-right"> DATE : </th>
          <td class="uppercase italic">{{ data.AccountingEntry.date }}</td>
        </tr>
        <tr>
          <th class="text-right"> AMOUNT : </th>
          <td class="uppercase italic">{{ data.AccountingEntry.amount | number : 2 }}</td>
        </tr>
        <tr>
          <th class="text-right"> PARTICULARS : </th>
          <td class="uppercase italic">{{ data.AccountingEntry.explanation }}</td>
        </tr>
      </table>
      <div ng-show = "data.PayrollRecord.type == 'MONTHLY SALARY' && data.AccountingEntry.type_of_remmitance == 'SALARY'">
        <div class="clearfix"></div><hr>
        <div class="panel-group" id="accordion4">
          <div class="panel panel-default">
            <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion4" data-target="#salary">
              <h4 class="panel-title">
                GENERAL PAYROLL
              </h4>
            </div>
            <div id="salary" class="panel-collapse collapse">
              <div class="panel-body">
                <div class="col-md-12">
                  <?php if (hasAccess('disbursement voucher/print list', $currentUser)): ?>
                    <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="printGenPayroll()"><i class="fa fa-print"></i> LIST </button>
                  <?php endif ?>
                  <!-- <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printGenOrs()"><i class="fa fa-print"></i> ORS </button>
                  <?php endif ?> -->
                  <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printGenVoucher()"><i class="fa fa-print"></i> VOUCHER </button>
                  <?php endif ?>
                </div>
                <div class="clearfix"></div><hr>
                <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                  <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
                    <thead>
                      <tr class="bg-info">
                        <th colspan="26">GENERAL PAYROLL INFORMATION</th>
                      </tr>
                      <tr>
                        <th class="text-center" rowspan="2"> NO. </th>
                        <th class="text-center" rowspan="2"> NAME </th>
                        <th class="text-center" rowspan="2"> POSITION </th>
                        <th class="text-center" rowspan="2"> EMPLOYEE <br> NO. </th>
                        <th class="text-center" rowspan="2"> MONTHLY SALARY </th>              
                        <th class="text-center" rowspan="2"> GROSS AMOUNT EARNED </th>
                        <th class="text-center" colspan="18"> DEDUCTIONS </th>
                        <th class="text-center" rowspan="2"> TOTAL DEDUCTION </th>
                        <th class="text-center" rowspan="2"> NET AMOUNT DUE </th>
                      </tr>
                      <tr>
                        <th class="text-center"> W/HOLDING TAX </th>
                        <th class="text-center"> GSIS L & R </th>
                        <th class="text-center"> MEDICARE </th>
                        <th class="text-center"> PAG-IBIG 1 </th>
                        <th class="text-center"> GSIS - POLICY <br> LOAN </th>
                        <th class="text-center"> GSIS - GFAL </th>
                        <th class="text-center"> GSIS-SALARY/ <br> CONSO LOAN </th>
                        <th class="text-center"> GSIS CL/EL </th>
                        <th class="text-center"> GSIS MPL </th>
                        <th class="text-center"> GSIS <br> COMPUTER LOAN </th>
                        <th class="text-center"> PAG-IBIG MPL </th>
                        <th class="text-center"> PAG-IBIG 2 </th>
                        <th class="text-center"> ICAB <br> MONTHLY DUES </th>
                        <th class="text-center"> PROVIDENT LOAN </th>
                        <th class="text-center"> PROVIDENT FUND </th>
                        <th class="text-center"> ICABEA <br> MULTI-PURPOSE <br> LOAN </th>
                        <th class="text-center"> LOAD <br> DISALLOWANCE </th>
                        <th class="text-center"> INSULAR <br> LIFE </th>
                        
                      </tr>
                    </thead>
                    <tbody ng-repeat="data in data.PayrollRecord.PayrollRecordSub">
                      <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-left uppercase">{{ data.full_name }}</td>
                        <td class="text-left uppercase">{{ data.position }}</td>  
                        <td class="text-center">{{ data.employeeNumber }}</td>      
                        <td class="text-right">{{ data.rate_per_month | number : 2 }}</td> 
                        <td class="text-right">{{ data.rate_per_month | number: 2 }}</td> 
                        <td class="text-right">{{ data.tax | number: 2 }}</td> 
                        <td class="text-right">{{ data.gsis | number: 2 }}</td>
                        <td class="text-right">{{ data.philhealth | number: 2 }}</td> 
                        <td class="text-right">{{ data.pag_ibig | number: 2 }}</td>
                        <td class="text-right">{{ data.gsis_policy_loan | number: 2 }}</td> 
                        <td class="text-right">{{ data.gsis_gfal | number: 2 }}</td>
                        <td class="text-right">{{ data.gsis_conso_loan | number: 2 }}</td> 
                        <td class="text-right">{{ data.gsis_cl_el | number: 2 }}</td>
                        <td class="text-right">{{ data.gsis_mpl | number: 2 }}</td>
                        <td class="text-right">{{ data.gsis_cl | number: 2 }}</td> 
                        <td class="text-right">{{ data.pagibig_mpl | number: 2 }}</td> 
                        <td class="text-right">{{ data.pagibig_two | number: 2 }}</td>
                        <td class="text-right">{{ data.icabea_mdues | number: 2 }}</td>
                        <td class="text-right">{{ data.provident_loan | number: 2 }}</td> 
                        <td class="text-right">{{ data.provident_fund | number: 2 }}</td>
                        <td class="text-right">{{ data.icabea_loan | number: 2 }}</td>
                        <td class="text-right">{{ data.load_disallowance | number: 2 }}</td>
                        <td class="text-right">{{ data.insular_life | number: 2 }}</td>
                        <td class="text-right">{{ data.deduction | number: 2 }}</td>
                        <td class="text-right">{{ data.first | number: 2 }}</td>
                      </tr>
                      <tr>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td> 
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right">{{ data.second | number: 2 }}</td>
                      </tr>
                      <tr ng-if="datas.PayrollRecordSub == ''">
                        <td colspan="24" class="text-center">No data available...</td>
                      </tr>
                    </tbody>
                    <tr ng-if="datas.PayrollRecordSub != ''">
                      <th class="text-left" colspan="4">GRAND TOTAL</th>
                      <th class="text-right"><i>{{ data.PayrollRecord.gross | number : 2 }}</i></th>
                      <th class="text-right"><i>{{ data.PayrollRecord.gross | number : 2 }}</i></th>
                      <th class="text-right"><i>{{ total.tax | number:2 }}</i></th>
                      <th class="text-right"><i>{{ total.gsis | number:2 }}</i></th>
                      <th class="text-right"><i>{{ total.philhealth | number:2 }}</i></th>
                      <th class="text-right"><i>{{ total.pag_ibig | number:2 }}</i></th>
                      <th class="text-right"><i>{{ total.Totalgsis_policy_loan | number:2 }}</i></th>
                      <th class="text-right"><i>{{ total.Totalgsis_gfal | number:2 }}</i></th>
                      <th class="text-right"><i>{{ total.Totalgsis_conso_loan | number:2 }}</i></th>
                      <th class="text-right"><i>{{ total.Totalgsis_cl_el | number:2 }}</i></th>
                      <th class="text-right"><i>{{ total.Totalgsis_mpl | number:2 }}</i></th>
                      <th class="text-right"><i>{{ total.Totalgsis_cl | number:2 }}</i></th>
                      <th class="text-right"><i>{{ total.Totalpagibig_mpl | number:2 }}</i></th>
                      <th class="text-right"><i>{{ total.Totalpagibig_two | number:2 }}</i></th>
                      <th class="text-right"><i>{{ total.Totalicabea_mdues | number:2 }}</i></th>
                      <th class="text-right"><i>{{ total.Totalprovident_loan | number:2 }}</i></th>
                      <th class="text-right"><i>{{ total.Totalprovident_fund | number:2 }}</i></th>
                      <th class="text-right"><i>{{ total.Totalicabea_loan | number:2 }}</i></th>
                      <th class="text-right"><i>{{ total.Totalload_disallowance | number:2 }}</i></th>
                      <th class="text-right"><i>{{ total.Totalinsular_life | number:2 }}</i></th>
                      <th class="text-right"><i>{{ total.Totaldeduction | number:2 }}</i></th>
                      <th class="text-right"><i>{{ data.PayrollRecord.net | number : 2 }}</i></th>
                    </tr>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>   
      </div>
      <div ng-show = "data.AccountingEntry.type_of_remmitance == 'OVERTIME'">
        <div class="clearfix"></div><hr>
        <div class="panel-group" id="accordion4">
          <div class="panel panel-default">
            <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion4" data-target="#overtime">
              <h4 class="panel-title">
                OVERTIME
              </h4>
            </div>
            <div id="overtime" class="panel-collapse collapse">
              <div class="panel-body">
                <div class="col-md-12">
                  <?php if (hasAccess('disbursement voucher/print list', $currentUser)): ?>
                    <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="printOvertime()"><i class="fa fa-print"></i> LIST </button>
                  <?php endif ?>
                  <!-- <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printOvertimeOrs()"><i class="fa fa-print"></i> ORS </button>
                  <?php endif ?> -->
                  <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printOvertimeVoucher()"><i class="fa fa-print"></i> VOUCHER </button>
                  <?php endif ?>
                </div>
                <div class="clearfix"></div><hr>
                <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                  <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
                    <thead>
                      <tr class="bg-info">
                        <th colspan="24">GENERAL PAYROLL INFORMATION</th>
                      </tr>
                      <tr>
                        <th class="text-center"> NO. </th>
                        <th class="text-center"> NAME </th>
                        <th class="text-center"> POSITION </th>
                        <th class="text-center"> EMPLOYEE <br> NO. </th>
                        <th class="text-center"> DAILY RATE </th>    
                        <th class="text-center"> MONTHLY SALARY </th>              
                        <th class="text-center"> NO. OF HOURS <br> WEEKDAY (125%) </th>
                        <th class="text-center"> AMOUNT </th>
                        <th class="text-center"> NO. OF HOURS <br> WEEKENDS/LEGAL & SPECIAL <br> HOLIDAYS (125%) </th>
                        <th class="text-center"> AMOUNT </th>
                        <th class="text-center"> TOTAL OVERTIME PAY </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr ng-repeat="data in data.PayrollRecord.PayrollRecordSub" >
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-left uppercase">{{ data.full_name }}</td>
                        <td class="text-left uppercase">{{ data.position }}</td>  
                        <td class="text-center">{{ data.employeeNumber }}</td>      
                        <td class="text-right">{{ data.rate_per_day  | number: 2 }}</td> 
                        <td class="text-right">{{ data.rate_per_month | number: 2 }}</td> 
                        <td class="text-right">{{ data.totalHours }}</td> 
                        <td class="text-right">{{ data.regular_ot | number: 2 }}</td>
                        <td class="text-right">{{ data.totalHoursHoliday }}</td> 
                        <td class="text-right">{{ data.holiday_ot | number: 2 }}</td>
                        <td class="text-right">{{ data.net_income | number: 2 }}</td> 
                      </tr>
                      <tr ng-if="datas.PayrollRecordSub == ''">
                        <td colspan="11" class="text-center">No data available...</td>
                      </tr>
                      <tr ng-if="datas.PayrollRecordSub != ''">
                        <th class="text-left" colspan="5"> TOTAL </th>
                        <th class="text-right"><i>{{ data.PayrollRecord.gross | number : 2 }}</i></th>
                        <th></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.regular_ot | number : 2 }}</i></th>
                        <th></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.holiday_ot | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.net  | number : 2 }}</i></th>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>   
      </div>
      <div ng-show = "data.PayrollRecord.type == 'MONTHLY SALARY' && data.AccountingEntry.type_of_remmitance == 'ESL'">
        <div class="clearfix"></div><hr>
        <div class="panel-group" id="accordion">
          <div class="panel panel-default">
            <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion" data-target="#esl">
              <h4 class="panel-title">
                LANDBANK - ELECTRONIC SALARY LOAN
              </h4>
            </div>
            <div id="esl" class="panel-collapse collapse">
              <div class="panel-body">
                <div class="col-md-12">
                  <?php if (hasAccess('disbursement voucher/print list', $currentUser)): ?>
                    <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="printList()"><i class="fa fa-print"></i> LIST </button>
                  <?php endif ?>
                  <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printVoucher()"><i class="fa fa-print"></i> VOUCHER </button>
                  <?php endif ?>
                </div>
                <div class="clearfix"></div><hr>
                <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                  <table class="table table-bordered table-striped table-hover">
                    <thead>
                      <tr class="bg-info">
                        <th class="text-center w30px"> # </th>
                        <th class="text-center"> NAME </th>
                        <th class="text-center" style="width: 15%"> AMOUNT </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr ng-repeat="sub in data.PayrollRecord.PayrollRecordSubLb">
                        <td class="text-center"> {{ $index + 1 }} </td>
                        <td class="text-left uppercase">{{ sub.employee_name }}</td>
                        <td class="text-right">{{ sub.amount | number : 2 }}</td>
                      </tr>
                      <tr ng-if="data.PayrollRecord.PayrollRecordSubLb != ''">
                        <th class="text-right" colspan="2"> GRAND TOTAL </th>
                        <th class="text-right">{{ total.lbp_salary_loan | number : 2 }}</th>
                      </tr>
                      <tr ng-if="data.PayrollRecord.PayrollRecordSubLb == ''">
                        <td class="text-center" colspan="3">No data available.</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>   
      </div>
      <div ng-show = "data.AccountingEntry.type_of_remmitance == 'INCENTIVE'">
        <div class="clearfix"></div><hr>
        <div class="panel-group" id="accordion5">
          <div class="panel panel-default">
            <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion5" data-target="#loyalty">
              <h4 class="panel-title">
                LOYALTY AWARD - INCENTIVE
              </h4>
            </div>
            <div id="loyalty" class="panel-collapse collapse">
              <div class="panel-body">
                <div class="col-md-12">
                  <?php if (hasAccess('disbursement voucher/print list', $currentUser)): ?>
                    <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="printIncentive()"><i class="fa fa-print"></i> LIST </button>
                  <?php endif ?>
                  <!-- <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printIncentiveOrs()"><i class="fa fa-print"></i> ORS </button>
                  <?php endif ?> -->
                  <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printIncentiveVoucher()"><i class="fa fa-print"></i> VOUCHER </button>
                  <?php endif ?>
                </div>
                <div class="clearfix"></div><hr>
                <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                  <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
                      <thead>
                        <tr class="bg-info">
                          <th colspan="24">GENERAL PAYROLL INFORMATION</th>
                        </tr>
                        <tr>
                          <th class="text-center" rowspan="2"> NO. </th>
                          <th class="text-center" rowspan="2"> NAME </th>
                          <th class="text-center" rowspan="2"> POSITION </th>
                          <th class="text-center" rowspan="2"> SALARY </th>
                          <th class="text-center" rowspan="2"> AMOUNT </th>
                          <th class="text-center" rowspan="2"> NET AMOUNT DIE </th>
                          <th class="text-center" colspan="2"> REMARKS </th>
                        </tr>
                        <tr>
                          <th class="text-center"> ORIGINAL APPOINTMENT </th>
                          <th class="text-center"> SIGNATURE </th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="data in data.PayrollRecord.PayrollRecordSub" >
                          <td class="text-center">{{ $index + 1 }}</td>
                          <td class="text-left uppercase">{{ data.full_name }}</td>
                          <td class="text-left uppercase">{{ data.position }}</td>     
                          <td class="text-right">{{ data.rate_per_month | number: 2 }}</td> 
                          <td class="text-right">{{ data.allowances | number: 2 }}</td> 
                          <td class="text-right">{{ data.net_income | number: 2 }}</td> 
                          <td class="text-center">{{ data.date_appointment }}</td> 
                          <td class="text-center"></td> 
                        </tr>
                        <tr ng-if="datas.PayrollRecordSub == ''">
                          <td colspan="8" class="text-center">No data available...</td>
                        </tr>
                        <tr ng-if="datas.PayrollRecordSub != ''">
                          <th class="text-left" colspan="3"> TOTAL </th>
                          <th class="text-right"><i>{{ data.PayrollRecord.gross | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ data.PayrollRecord.allowance | number : 2 }}</i></th>
                          <th class="text-right"><i>{{ data.PayrollRecord.net  | number : 2 }}</i></th>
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
      <div ng-show = "data.AccountingEntry.type_of_remmitance == 'STEP INCREMENT'">
        <div class="clearfix"></div><hr>
        <div class="panel-group" id="accordion5">
          <div class="panel panel-default">
            <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion5" data-target="#step">
              <h4 class="panel-title">
                SALARY DIFERENTIAL DUE TO STEP INCREMENT
              </h4>
            </div>
            <div id="step" class="panel-collapse collapse">
              <div class="panel-body">
                <div class="col-md-12">
                  <?php if (hasAccess('disbursement voucher/print list', $currentUser)): ?>
                    <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="printStep()"><i class="fa fa-print"></i> LIST </button>
                  <?php endif ?>
                  <!-- <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printStepOrs()"><i class="fa fa-print"></i> ORS </button>
                  <?php endif ?> -->
                  <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printStepVoucher()"><i class="fa fa-print"></i> VOUCHER </button>
                  <?php endif ?>
                </div>
                <div class="clearfix"></div><hr>
                <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                  <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
                    <thead>
                      <tr class="bg-info">
                        <th colspan="24">GENERAL PAYROLL INFORMATION</th>
                      </tr>
                      <tr>
                        <th class="text-center" rowspan="2"> NO. </th>
                        <th class="text-center" rowspan="2"> NAME OF EMPLOYEE </th>
                        <th class="text-center" rowspan="2"> POSITION </th>
                        <th class="text-center" rowspan="2"> ADJUSTED<br>MONTHLY<br>BASIC SALARY </th>
                        <th class="text-center uppercase" rowspan="2"> BASIC SALARY<br>AS OF<br>{{ data.PayrollRecord.startDate | dateFormat : 'MMMM yyyy'}} </th>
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
                      <tr ng-repeat="data in data.PayrollRecord.PayrollRecordSub" >
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-left uppercase">{{ data.full_name }}</td>
                        <td class="text-left uppercase">{{ data.position }}</td>     
                        <td class="text-right">{{ data.rate_per_month | number: 2 }}</td>
                        <td class="text-right">{{ data.old_rate_per_month | number: 2 }}</td>
                        <td class="text-right">{{ data.salary_differential | number : 2 }}</td>
                        <td class="text-right">{{ data.basic | number : 2 }}</td>
                        <td class="text-right">{{ data.gsis | number: 2 }}</td>
                        <td class="text-right">{{ data.philhealth | number: 2 }}</td>
                        <td class="text-right">{{ data.net_income | number: 2 }}</td>
                        <td class="text-center">{{ data.promotion_date }}</td> 
                        <td class="text-center"></td> 
                      </tr>
                      <tr ng-if="datas.PayrollRecordSub == ''">
                        <td colspan="12" class="text-center">No data available...</td>
                      </tr>
                      <tr ng-if="datas.PayrollRecordSub != ''">
                        <th class="text-left" colspan="3"> TOTAL </th>
                        <th class="text-right"><i>{{ data.PayrollRecord.gross | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.gross2 | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.salary_differential | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.basic | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ total.gsis | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ total.philhealth | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.net  | number : 2 }}</i></th>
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
      <div ng-show = "data.AccountingEntry.type_of_remmitance == 'MONETIZATION'">
        <div class="clearfix"></div><hr>
        <div class="panel-group" id="accordion5">
          <div class="panel panel-default">
            <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion5" data-target="#monetization">
              <h4 class="panel-title">
                MONETIZATION OF LEAVE CREDITS
              </h4>
            </div>
            <div id="monetization" class="panel-collapse collapse">
              <div class="panel-body">
                <div class="col-md-12">
                  <?php if (hasAccess('disbursement voucher/print list', $currentUser)): ?>
                    <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="printMoney()"><i class="fa fa-print"></i> LIST </button>
                  <?php endif ?>
                  <!-- <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printMoneyOrs()"><i class="fa fa-print"></i> ORS </button>
                  <?php endif ?> -->
                  <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printMoneyVoucher()"><i class="fa fa-print"></i> VOUCHER </button>
                  <?php endif ?>
                </div>
                <div class="clearfix"></div><hr>
                <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                  <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
                    <thead>
                      <tr class="bg-info">
                        <th colspan="6">GENERAL PAYROLL INFORMATION</th>
                      </tr>
                      <tr>
                        <th class="text-center"> # </th>
                        <th class="text-center"> NAME </th>
                        <th class="text-center"> POSITION </th>
                        <th class="text-center"> SALARY </th>
                        <th class="text-center"> NO. OF DAYS TO BE MONETIZED </th>
                        <th class="text-center"> MONEY VALUE OF THE MONETIZED LEAVE </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr ng-repeat="data in data.PayrollRecord.PayrollRecordSub" >
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-left uppercase">{{ data.full_name }}</td>
                        <td class="text-left uppercase">{{ data.position }}</td>     
                        <td class="text-right">{{ data.rate_per_month | number: 2 }}</td> 
                        <td class="text-center">{{ data.monetization | number: 0 }}</td> 
                        <td class="text-right">{{ data.net_income | number: 2 }}</td> 
                      </tr>
                      <tr ng-if="datas.PayrollRecordSub == ''">
                        <td colspan="6" class="text-center">No data available...</td>
                      </tr>
                      <tr ng-if="datas.PayrollRecordSub != ''">
                        <th class="text-left" colspan="3"> TOTAL </th>
                        <th class="text-right"><i>{{ data.PayrollRecord.gross | number : 2 }}</i></th>
                        <th class="text-center"><i>{{ data.PayrollRecord.monetization | number : 0 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.net  | number : 2 }}</i></th>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>   
      </div>
      <div ng-show = "data.AccountingEntry.type_of_remmitance == 'ALLOWANCE - PERA'">
        <div class="clearfix"></div><hr>
        <div class="panel-group" id="accordion5">
          <div class="panel panel-default">
            <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion5" data-target="#pera">
              <h4 class="panel-title">
                ALLOWANCE - PERA
              </h4>
            </div>
            <div id="pera" class="panel-collapse collapse">
              <div class="panel-body">
                <div class="col-md-12">
                  <?php if (hasAccess('disbursement voucher/print list', $currentUser)): ?>
                    <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="printPera()"><i class="fa fa-print"></i> LIST </button>
                  <?php endif ?>
                  <!-- <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printPeraOrs()"><i class="fa fa-print"></i> ORS </button>
                  <?php endif ?> -->
                  <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printPeraVoucher()"><i class="fa fa-print"></i> VOUCHER </button>
                  <?php endif ?>
                </div>
                <div class="clearfix"></div><hr>
                <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                  <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
                    <thead>
                      <tr class="bg-info">
                        <th colspan="24">GENERAL PAYROLL INFORMATION</th>
                      </tr>
                      <tr>
                        <th class="text-center" rowspan="2"> NO. </th>
                        <th class="text-center" rowspan="2"> NAME OF EMPLOYEE </th>
                        <th class="text-center" rowspan="2"> POSITION </th>
                        <th class="text-center" rowspan="2"> EMPLOYEE NO. </th>
                        <th class="text-center" rowspan="2"> MONTHLY SALARY </th>
                        <th class="text-center" rowspan="2"> AMOUNT DUE </th>
                        <th class="text-center" colspan="2"> DEDUCTIONS </th>
                        <th class="text-center" rowspan="2"> NET AMOUNT DUE </th>
                      </tr>
                      <tr>
                        <th class="text-center"> UNDERTIME/ABSENCES </th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr ng-repeat="data in data.PayrollRecord.PayrollRecordSub" >
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-left uppercase">{{ data.full_name }}</td>
                        <td class="text-left uppercase">{{ data.position }}</td>   
                        <td class="text-center">{{ data.employeeNumber }}</td>  
                        <td class="text-right">{{ data.rate_per_month | number: 2 }}</td> 
                        <td class="text-right">{{ data.allowances | number: 2 }}</td> 
                        <td class="text-center">{{ data.dayDeduction | number : 3 }}</td> 
                        <td class="text-right">{{ data.deduction | number: 2 }}</td> 
                        <td class="text-right">{{ data.net_income | number: 2 }}</td> 
                      </tr>
                      <tr ng-if="datas.PayrollRecordSub == ''">
                        <td colspan="9" class="text-center">No data available...</td>
                      </tr>
                      <tr ng-if="datas.PayrollRecordSub != ''">
                        <th class="text-left" colspan="4"> TOTAL </th>
                        <th class="text-right"><i>{{ data.PayrollRecord.gross | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.allowance | number : 2 }}</i></th>
                        <th class="text-center"><i>{{ data.PayrollRecord.tardiness | number : 3 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.deduction  | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.net  | number : 2 }}</i></th>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>   
      </div>
      <div ng-show = "data.AccountingEntry.type_of_remmitance == 'ALLOWANCE - RATA'">
        <div class="clearfix"></div><hr>
        <div class="panel-group" id="accordion5">
          <div class="panel panel-default">
            <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion5" data-target="#rata">
              <h4 class="panel-title">
                ALLOWANCE - RATA
              </h4>
            </div>
            <div id="rata" class="panel-collapse collapse">
              <div class="panel-body">
                <div class="col-md-12">
                  <?php if (hasAccess('disbursement voucher/print list', $currentUser)): ?>
                    <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="printRata()"><i class="fa fa-print"></i> LIST </button>
                  <?php endif ?>
                  <!-- <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printRataOrs()"><i class="fa fa-print"></i> ORS </button>
                  <?php endif ?> -->
                  <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printRataVoucher()"><i class="fa fa-print"></i> VOUCHER </button>
                  <?php endif ?>                
                </div>
                <div class="clearfix"></div><hr>
                <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                  <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
                    <thead>
                      <tr class="bg-info">
                        <th colspan="24">GENERAL PAYROLL INFORMATION</th>
                      </tr>
                      <tr>
                        <th class="text-center"> NO. </th>
                        <th class="text-center"> NAME OF EMPLOYEE </th>
                        <th class="text-center"> POSITION </th> 
                        <th class="text-center"> MONTHLY<br>SALARY </th>
                        <th class="text-center"> REPRESENTATION<br>ALLOWANCE </th>
                        <th class="text-center"> DEDUCTIONS </th>
                        <th class="text-center"> TOTAL </th>
                        <th class="text-center"> TRAVEL<br>ALLOWANCE </th>
                        <th class="text-center"> DEDUCTIONS </th>
                        <th class="text-center"> TOTAL </th>
                        <th class="text-center"> NET AMOUNT </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr ng-repeat="data in data.PayrollRecord.PayrollRecordSub" >
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-left uppercase">{{ data.full_name }}</td>
                        <td class="text-left uppercase">{{ data.position }}</td>   
                        <td class="text-right">{{ data.rate_per_month | number: 2 }}</td> 
                        <td class="text-right">{{ data.allowances | number: 2 }}</td> 
                        <td class="text-right">{{ data.deduction | number: 2 }}</td>
                        <td class="text-right">{{ data.total | number: 2 }}</td>
                        <td class="text-right">{{ data.allowance_2 | number: 2 }}</td> 
                        <td class="text-right">{{ data.deduction_2 | number: 2 }}</td>  
                        <td class="text-right">{{ data.total2 | number: 2 }}</td>
                        <td class="text-right">{{ data.net_income | number: 2 }}</td> 
                      </tr>
                      <tr ng-if="datas.PayrollRecordSub == ''">
                        <td colspan="11" class="text-center">No data available...</td>
                      </tr>
                      <tr ng-if="datas.PayrollRecordSub != ''">
                        <th class="text-left" colspan="3"> TOTAL </th>
                        <th class="text-right"><i>{{ data.PayrollRecord.gross | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.allowance | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.deduction | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.total | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.allowance_2 | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.deduction_2 | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.total2 | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.net  | number : 2 }}</i></th>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>   
      </div>

      <div ng-show = "data.PayrollRecord.type == 'ALLOWANCE' && data.AccountingEntry.type_of_remmitance != 'ALLOWANCE - RATA' && data.AccountingEntry.type_of_remmitance != 'ALLOWANCE - PERA'">
        <div class="clearfix"></div><hr>
        <div class="panel-group" id="accordion6">
          <div class="panel panel-default">
            <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion6" data-target="#representation">
              <h4 class="panel-title">
                {{ data.AccountingEntry.type_of_remmitance }}
              </h4>
            </div>
            <div id="representation" class="panel-collapse collapse">
              <div class="panel-body">
                <div class="col-md-12">
                  <?php if (hasAccess('disbursement voucher/print list', $currentUser)): ?>
                    <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="printAllowances()"><i class="fa fa-print"></i> LIST </button>
                  <?php endif ?>
                  <!-- <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printPeraOrs()"><i class="fa fa-print"></i> ORS </button>
                  <?php endif ?> -->
                  <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printAllowanceVoucher()"><i class="fa fa-print"></i> VOUCHER </button>
                  <?php endif ?>
                </div>
                <div class="clearfix"></div><hr>
                <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                  <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
                    <thead>
                      <tr class="bg-info">
                        <th colspan="24">GENERAL PAYROLL INFORMATION</th>
                      </tr>
                      <tr>
                        <th class="text-center" rowspan="2"> NO. </th>
                        <th class="text-center" rowspan="2"> NAME OF EMPLOYEE </th>
                        <th class="text-center" rowspan="2"> POSITION </th>
                        <th class="text-center" rowspan="2"> EMPLOYEE NO. </th>
                        <th class="text-center" rowspan="2"> MONTHLY SALARY </th>
                        <th class="text-center" rowspan="2"> AMOUNT DUE </th>
                        <th class="text-center" colspan="2"> DEDUCTIONS </th>
                        <th class="text-center" rowspan="2"> NET AMOUNT DUE </th>
                      </tr>
                      <tr>
                        <th class="text-center"> UNDERTIME/ABSENCES </th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr ng-repeat="data in data.PayrollRecord.PayrollRecordSub" >
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-left uppercase">{{ data.full_name }}</td>
                        <td class="text-left uppercase">{{ data.position }}</td>   
                        <td class="text-center">{{ data.employeeNumber }}</td>  
                        <td class="text-right">{{ data.rate_per_month | number: 2 }}</td> 
                        <td class="text-right">{{ data.allowances | number: 2 }}</td> 
                        <td class="text-center">{{ data.dayDeduction | number : 3 }}</td> 
                        <td class="text-right">{{ data.deduction | number: 2 }}</td> 
                        <td class="text-right">{{ data.net_income | number: 2 }}</td> 
                      </tr>
                      <tr ng-if="datas.PayrollRecordSub == ''">
                        <td colspan="9" class="text-center">No data available...</td>
                      </tr>
                      <tr ng-if="datas.PayrollRecordSub != ''">
                        <th class="text-left" colspan="4"> TOTAL </th>
                        <th class="text-right"><i>{{ data.PayrollRecord.gross | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.allowance | number : 2 }}</i></th>
                        <th class="text-center"><i>{{ data.PayrollRecord.tardiness | number : 3 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.deduction  | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.net  | number : 2 }}</i></th>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>   
      </div>

      <div ng-show = "data.PayrollRecord.type == 'BONUS'">
        <div class="clearfix"></div><hr>
        <div class="panel-group" id="accordion5">
          <div class="panel panel-default">
            <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion5" data-target="#bns">
              <h4 class="panel-title">
                {{ data.AccountingEntry.type_of_remmitance }}
              </h4>
            </div>
            <div id="bns" class="panel-collapse collapse">
              <div class="panel-body">
                <div class="col-md-12">
                  <?php if (hasAccess('disbursement voucher/print list', $currentUser)): ?>
                    <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="printBonus()"><i class="fa fa-print"></i> LIST </button>
                  <?php endif ?>
                  <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printBonusVoucher()"><i class="fa fa-print"></i> VOUCHER </button>
                  <?php endif ?>
                </div>
                <div class="clearfix"></div><hr>
                <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                  <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
                    <thead>
                      <tr class="bg-info">
                        <th colspan="24">GENERAL PAYROLL INFORMATION</th>
                      </tr>
                      <tr>
                        <th class="text-center" rowspan="2"> NO. </th>
                        <th class="text-center" rowspan="2"> NAME OF EMPLOYEE </th>
                        <th class="text-center" rowspan="2"> POSITION </th>
                        <th class="text-center" rowspan="2"> EMPLOYEE NO. </th>
                        <th class="text-center" rowspan="2"> MONTHLY SALARY </th>
                        <th class="text-center" rowspan="2"> AMOUNT DUE </th>
                        <th class="text-center" colspan="2"> DEDUCTIONS </th>
                        <th class="text-center" rowspan="2"> NET AMOUNT DUE </th>
                      </tr>
                      <tr>
                        <th class="text-center"> UNDERTIME/ABSENCES </th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr ng-repeat="data in data.PayrollRecord.PayrollRecordSub" >
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-left uppercase">{{ data.full_name }}</td>
                        <td class="text-left uppercase">{{ data.position }}</td>   
                        <td class="text-center">{{ data.employeeNumber }}</td>  
                        <td class="text-right">{{ data.rate_per_month | number: 2 }}</td> 
                        <td class="text-right">{{ data.allowances | number: 2 }}</td> 
                        <td class="text-center">{{ data.dayDeduction | number : 3 }}</td> 
                        <td class="text-right">{{ data.deduction | number: 2 }}</td> 
                        <td class="text-right">{{ data.net_income | number: 2 }}</td> 
                      </tr>
                      <tr ng-if="datas.PayrollRecordSub == ''">
                        <td colspan="9" class="text-center">No data available...</td>
                      </tr>
                      <tr ng-if="datas.PayrollRecordSub != ''">
                        <th class="text-left" colspan="4"> TOTAL </th>
                        <th class="text-right"><i>{{ data.PayrollRecord.gross | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.allowance | number : 2 }}</i></th>
                        <th class="text-center"><i>{{ data.PayrollRecord.tardiness | number : 3 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.deduction  | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.net  | number : 2 }}</i></th>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>   
      </div>

      <div ng-show = "data.AccountingEntry.type_of_remmitance == 'PROMOTION'">
        <div class="clearfix"></div><hr>
        <div class="panel-group" id="accordion7">
          <div class="panel panel-default">
            <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion7" data-target="#promotion">
              <h4 class="panel-title">
                SALARY DIFERENTIAL DUE TO PROMOTION
              </h4>
            </div>
            <div id="promotion" class="panel-collapse collapse">
              <div class="panel-body">
                <div class="col-md-12">
                  <?php if (hasAccess('disbursement voucher/print list', $currentUser)): ?>
                    <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="printPromotion()"><i class="fa fa-print"></i> LIST </button>
                  <?php endif ?>
                  <!-- <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printPromotionOrs()"><i class="fa fa-print"></i> ORS </button>
                  <?php endif ?> -->
                  <?php if (hasAccess('disbursement voucher/print voucher', $currentUser)): ?>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printPromotionVoucher()"><i class="fa fa-print"></i> VOUCHER </button>
                  <?php endif ?>
                </div>
                <div class="clearfix"></div><hr>
                <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                  <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
                    <thead>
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
                    <tbody>
                      <tr ng-repeat="data in data.PayrollRecord.PayrollRecordSub" >
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-left uppercase">{{ data.full_name }}</td>
                        <td class="text-left uppercase">{{ data.position }}</td>     
                        <td class="text-right">{{ data.rate_per_month | number: 2 }}</td>
                        <td class="text-right">{{ data.old_rate_per_month | number: 2 }}</td>
                        <td class="text-right">{{ data.salary_differential | number : 2 }}</td>
                        <td class="text-right">{{ data.basic | number : 2 }}</td>
                        <td class="text-right">{{ data.gsis | number: 2 }}</td>
                        <td class="text-right">{{ data.philhealth | number: 2 }}</td>
                        <td class="text-right">{{ data.tax | number: 2 }}</td>
                        <td class="text-right">{{ data.net_income | number: 2 }}</td>
                        <td class="text-center">{{ data.promotion_date }}</td> 
                        <td class="text-center"></td> 
                      </tr>
                      <tr ng-if="datas.PayrollRecordSub == ''">
                        <td colspan="13" class="text-center">No data available...</td>
                      </tr>
                      <tr ng-if="datas.PayrollRecordSub != ''">
                        <th class="text-left" colspan="3"> TOTAL </th>
                        <th class="text-right"><i>{{ data.PayrollRecord.gross | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.gross2 | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.salary_differential | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.basic | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ total.gsis | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ total.philhealth | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ total.tax | number : 2 }}</i></th>
                        <th class="text-right"><i>{{ data.PayrollRecord.net  | number : 2 }}</i></th>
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
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <table class="table table-bordered vcenter">
          <thead>
            <tr>
              <th class="bg-info" colspan="4">ACCOUNTING ENTRY</th>
            </tr>
            <tr>
              <th class="w30px">#</th>
              <th>ACCOUNT NAME</th>
              <th class="text-right" style="width:120px">DEBIT</th>
              <th class="text-right" style="width:120px">CREDIT</th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="account in data.AccountingEntrySub">
              <td>{{ $index + 1 }}</td>
              <td class="uppercase italic">{{ account.Account.name }}</td>
              <td class="text-right">{{ account.debit  | number:2 }}</td>
              <td class="text-right">{{ account.credit | number:2 }}</td>
            </tr>
            <tr ng-if="data.AccountingEntrySub == ''">
              <td colspan="5">No data available.</td>
            </tr>
          </tbody>
          <tfoot ng-show="data.AccountingEntrySub != ''">
            <tr>
              <td colspan="2"></td>
              <th class="text-right">{{ data.AccountingEntrySub | total:'debit'  | number:2 }}</th>
              <th class="text-right">{{ data.AccountingEntrySub | total:'credit' | number:2 }}</th>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="clearfix"></div><hr>

      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('disbursement voucher/edit', $currentUser)): ?>
            <a href="#/disbursement-voucher/edit/{{data.AccountingEntry.id}}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT</a>
          <?php endif ?>
          <?php if (hasAccess('disbursement voucher/print check voucher', $currentUser)): ?>
          <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printCheckVoucher()"><i class="fa fa-print"></i> CHECK VOUCHER </button>
          <?php endif ?>  
        </div>
      </div>
    </div>
  </div>
</div>

<?php endif ?>
