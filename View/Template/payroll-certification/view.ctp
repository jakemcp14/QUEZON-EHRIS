<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PAYROLL </div>
  <div class="panel-body">
    <div class="col-md-12">
      <dl class="dl-horizontal dl-data dl-bordered">
        <dt> PAYROLL CODE : </dt>
        <dd>{{ data.PayrollRecord.code }}</dd>
        <dt> DTR CODE : </dt>
        <dd>{{ data.PayrollRecord.daily_time_record_code }}</dd>
        <dt> EMPLOYEE TYPE : </dt>
        <dd class="text-capitalize">{{ data.EmploymentStatus.name }}</dd>
        <dt> YEAR - MONTH : </dt>
        <dd class="text-capitalize">{{ data.PayrollRecord.month }}</dd>
        <dt> TRANSACTION DATE : </dt>
        <dd class="text-capitalize">{{ data.PayrollRecord.date }}</dd>
        <dt> FROM : </dt>
        <dd class="text-capitalize">{{ data.PayrollRecord.startDate }}</dd>
        <dt> TO : </dt>
        <dd class="text-capitalize">{{ data.PayrollRecord.endDate }}</dd>
        <dt> REMARKS : </dt>
        <dd class="text-capitalize">{{ data.PayrollRecord.remarks }}</dd>
      </dl>
    </div>      
    <div class="clearfix"></div><hr> 
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <table class="table table-bordered table-striped shares-table center table-condensed content-loader" ng-show = "data.PayrollRecord.type == 'MONTHLY SALARY'">
        <thead>
          <tr class="bg-info">
            <th class="text-center"> # </th>
            <th class="text-center"></th>
            <th class="text-center" style="width: 100px"> ACTION </th>
            <th class="text-center"> EMPLOYEE NUMBER </th>
            <th class="text-center"> EMPLOYEE NAME </th>
            <th class="text-center"> POSITION </th>
            <th class="text-center"> TOTAL # OF HRS. </th>              
            <th class="text-center"> GROSS AMOUNT </th>
            <th class="text-center"> TOTAL ALLOWANCE </th>
            <th class="text-center"> TOTAL DEDUCTION </th>
            <th class="text-center"> NET INCOME </th>
          </tr>
        </thead>
        <tbody>
          <tr ng-repeat="sub in data.PayrollRecordSub" >
            <td class="text-left uppercase">{{ $index + 1 }}</td>
            <td class="text-center">
              <!-- <?php if (hasAccess('payroll processing/print employee payslip', $currentUser)): ?>
              <a class="btn btn-primary btn-xs no-border-radius" ng-click="print_payslip(sub)"><i class="fa fa-print"></i></a>
              <?php endif ?> -->
              <a class="btn btn-primary btn-xs no-border-radius" ng-click="print_payslip(sub)"><i class="fa fa-print"></i></a>
            </td>
            <td class="text-center"><i><a href="javascript:void(0)" ng-click="viewDetails(sub)">VIEW DETAILS</a></i></td>
            <td class="text-center">{{ sub.employeeNumber }}</td>
            <td class="text-left uppercase">{{ sub.full_name }}</td>
            <td class="text-left uppercase">{{ sub.position }}</td>                
            <td class="text-right">{{ sub.totalHours | number: 3 }}</td>
            <td class="text-right">{{ sub.rate_per_month | number: 2 }}</td>
            <td class="text-right">{{ sub.allowances | number: 2 }}</td>
            <td class="text-right">{{ sub.deduction | number: 2 }}</td>
            <td class="text-right">{{ sub.net_income | number: 2 }}</td>
          </tr>
          <tr ng-if="!data.PayrollRecordSub || data.PayrollRecordSub.length == 0">
            <td colspan="11" class="text-center">No data available...</td>
          </tr>
          <tr ng-if="data.PayrollRecordSub && data.PayrollRecordSub.length > 0">
            <th class="text-left" colspan="7">GRAND TOTAL</th>
            <th class="text-right"><i>{{ data.PayrollRecord.gross | number:2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.allowance | number:2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.deduction | number:2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.net  | number:2 }}</i></th>
          </tr>
        </tbody>
      </table>

      <table class="table table-bordered table-striped shares-table center table-condensed content-loader" ng-show = "data.PayrollRecord.type == 'ALLOWANCE'">
        <thead>
          <tr class="bg-info">
            <th class="text-center"> # </th>
            <th class="text-center" style="width: 100px"> ACTION </th>
            <th class="text-center"> EMPLOYEE NUMBER </th>
            <th class="text-center"> EMPLOYEE NAME </th>
            <th class="text-center"> POSITION </th>             
            <th class="text-center"> DAILY RATE </th>
            <th class="text-center"> MONTHLY SALARY </th>
            <th class="text-center uppercase"> {{ data.PayrollRecord.allowance_type }} </th>
            <th class="text-center" ng-show="data.PayrollRecord.allowance_type != 'ACA/PERA'"> DEDUCTION </th> 
            <th class="text-center"> NET INCOME </th>
          </tr>
        </thead>
        <tbody>
          <tr ng-repeat="datas in data.PayrollRecordSub">
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="text-center">
              <a class="btn btn-primary btn-xs no-border-radius" ng-click="print_payslip(datas)"><i class="fa fa-print"></i></a>
            </td>
            <td class="text-center">{{ datas.employeeNumber }}</td>
            <td class="text-left uppercase">{{ datas.full_name }}</td>
            <td class="text-left uppercase">{{ datas.position }}</td>                
            <td class="text-right">{{ datas.rate_per_day | number: 2 }}</td>
            <td class="text-right">{{ datas.rate_per_month | number: 2 }}</td>
            <td class="text-right">{{ datas.allowances | number: 2 }}</td>
            <td class="text-right" ng-show="data.PayrollRecord.allowance_type != 'ACA/PERA'">{{ datas.deduction | number: 2 }}</td>
            <td class="text-right">{{ datas.net_income | number: 2 }}</td>
          </tr>
          <tr ng-if="!data.PayrollRecordSub || data.PayrollRecordSub.length == 0">
            <td colspan="10" class="text-center">No data available...</td>
          </tr>
          <tr ng-if="data.PayrollRecordSub && data.PayrollRecordSub.length > 0">
            <th class="text-left" colspan="6"> TOTAL </th>
            <th class="text-right"><i>{{ data.PayrollRecord.gross | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.allowance | number : 2 }}</i></th>
            <th class="text-right" ng-show="data.PayrollRecord.allowance_type != 'ACA/PERA'"><i>{{ data.PayrollRecord.deduction | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.net  | number : 2 }}</i></th>
          </tr>
        </tbody>
      </table>

      <table class="table table-bordered table-striped shares-table center table-condensed content-loader" ng-show = "data.PayrollRecord.type == 'OVERTIME'">
        <thead>
          <tr class="bg-info">
            <th class="text-center"> # </th>
            <th class="text-center" style="width: 100px"> ACTION </th>
            <th class="text-center"> EMPLOYEE NUMBER </th>
            <th class="text-center"> EMPLOYEE NAME </th>
            <th class="text-center"> POSITION </th>             
            <th class="text-center"> DAILY RATE </th>
            <th class="text-center"> MONTHLY SALARY </th>
            <th class="text-center"> NO. OF HOURS (Weekdays) </th> 
            <th class="text-center"> AMOUNT </th>
            <th class="text-center"> NO. OF HOURS (Weekends) </th> 
            <th class="text-center"> AMOUNT </th>
            <th class="text-center"> TOTAL OVERTIME PAY </th>
          </tr>
        </thead>
        <tbody>
          <tr ng-repeat="data in data.PayrollRecordSub">
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="text-center">
              <a class="btn btn-primary btn-xs no-border-radius" ng-click="print_payslip(data)"><i class="fa fa-print"></i></a>
            </td>
            <td class="text-center">{{ data.employeeNumber }}</td>
            <td class="text-left uppercase">{{ data.full_name }}</td>
            <td class="text-left uppercase">{{ data.position }}</td>                
            <td class="text-right">{{ data.rate_per_day | number: 2 }}</td>
            <td class="text-right">{{ data.rate_per_month | number: 2 }}</td>
            <td class="text-right">{{ data.totalHours }}</td>
            <td class="text-right">{{ data.regular_ot | number: 2 }}</td>
            <td class="text-right">{{ data.totalHoursHoliday }}</td>
            <td class="text-right">{{ data.holiday_ot | number: 2 }}</td>
            <td class="text-right">{{ data.net_income | number: 2 }}</td>
          </tr>
          <tr ng-if="!data.PayrollRecordSub || data.PayrollRecordSub.length == 0">
            <td colspan="12" class="text-center">No data available...</td>
          </tr>
          <tr ng-if="data.PayrollRecordSub && data.PayrollRecordSub.length > 0">
            <th class="text-left" colspan="6"> TOTAL </th>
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
    <div class="clearfix"></div><hr>        

  </div>
</div>
<div class="modal fade" id="view-payroll-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title"> VIEW PAYROLL SUMMARY </h4>
      </div>
      <div class="modal-body">
        <h4> EMPLOYEE INFORMATION </h4>
        <dl class="dl-horizontal dl-data dl-bordered">
          <dt> EMPLOYEE NUMBER : </dt>
          <dd class="uppercase">{{ sub.employeeNumber }}</dd>
        
          <dt> EMPLOYEE NAME : </dt>
          <dd class="uppercase">{{ sub.full_name }}</dd>
       
          <dt> POSITION : </dt>
          <dd class="uppercase">{{ sub.position }}</dd>
      
        </dl>
        <hr>
        <h4> BANK ACCOUNT INFORMATION </h4>
        <dl class="dl-horizontal dl-data dl-bordered">
          <dt> BANK NAME : </dt>
          <dd class="uppercase">{{ sub.bank }}</dd>
        
          <dt> ACCOUNT NAME : </dt>
          <dd class="uppercase">{{ sub.account_name }}</dd>
       
          <dt> ACCOUNT NUMBER : </dt>
          <dd class="uppercase">{{ sub.account_number }}</dd>
       
          <dt> BRANCH : </dt>
          <dd class="uppercase">{{ sub.branch }}</dd>
      
        </dl>
        <hr>
        <h4> DEDUCTIONS </h4>
        <dl class="dl-horizontal dl-data dl-bordered">
       
          <dt> PHILHEALTH : </dt>
          <dd class="uppercase">{{ sub.philhealth | number : 2 }}</dd>
       
          <dt> GSIS : </dt>
          <dd class="uppercase">{{ sub.gsis | number : 2 }}</dd>
       
          <dt> PAGIBIG : </dt>
          <dd class="uppercase">{{ sub.pag_ibig | number : 2 }}</dd>
        
          <dt> TAX : </dt>
          <dd class="uppercase">{{ sub.tax | number : 2 }}</dd>
        
          <!-- <dt> TARDINESS : </dt>
          <dd class="uppercase">{{ sub.tardiness | number : 2 }}</dd>

          <dt> LWP : </dt>
          <dd class="uppercase">{{ sub.lwp | number : 3 }}</dd>

          <dt> LWOP : </dt>
          <dd class="uppercase">{{ sub.lwop | number : 3 }}</dd> -->
      
        </dl>
        <h4 class="modal-title uppercase"> ALLOWANCES </h4>
        <dl class="dl-horizontal dl-data dl-bordered">
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> ALLOWANCE TYPE </th>
                  <th class="text-center"> AMOUNT </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="allow in sub.PayrollRecordAllowance">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left uppercase">{{ allow.type }} {{ allow.other }}</td>
                  <td class="text-right">{{ allow.amount | number : 2 }}</td>
                </tr>
                <tr ng-if="sub.PayrollRecordAllowance != ''">
                  <th class="text-right" colspan="2">SUB-TOTAL</th>
                  <th class="text-right">{{ sub.allowances | number : 2 }}</th>
                </tr>
                <tr ng-if="sub.PayrollRecordAllowance == ''">
                  <td class="text-center" colspan="3">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </dl>
        <h4 class="modal-title uppercase"> OTHER DEDUCTIONS </h4>
        <dl class="dl-horizontal dl-data dl-bordered">
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> DEDUCTION </th>
                  <th class="text-center"> AMOUNT </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="ded in sub.PayrollRecordDeduction">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left uppercase">{{ ded.type }}</td>
                  <td class="text-right">{{ ded.amount | number : 2 }}</td>
                </tr>
                <tr ng-if="sub.PayrollRecordDeduction != ''">
                  <th class="text-right" colspan="2">SUB-TOTAL</th>
                  <th class="text-right">{{ sub.otherDeduction | number : 2 }}</th>
                </tr>
                <tr ng-if="sub.PayrollRecordDeduction == ''">
                  <td class="text-center" colspan="3">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </dl>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
      </div>
    </div>
  </div>
</div>

<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>

