<?php if (hasAccess('payroll processing/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PAYROLL </div>
  <div class="panel-body">
    <div class="col-md-12">
      <dl class="dl-horizontal dl-data dl-bordered">
        <!-- <dt> PAYROLL ID (for debugging) : </dt> -->
        <dd>{{ data.PayrollRecord.id }}</dd>
        <dt> PAYROLL CODE : </dt>
        <dd>{{ data.PayrollRecord.code }}</dd>
        <dt> DTR CODE : </dt>
        <dd>{{ data.PayrollRecord.daily_time_record_code }}</dd>
        <dt> YEAR - MONTH : </dt>
        <dd class="text-capitalize">{{ data.PayrollRecord.month }}</dd>
        <dt class="text-right"> PAY PERIOD : </dt>
        <dd class="uppercase italic" colspan="3">
          <span ng-if="data.PayrollRecord.selectPeriod == 'first'" class="label label-info">FIRST PERIOD OF {{ data.PayrollRecord.month }}</span>
          <span ng-if="data.PayrollRecord.selectPeriod == 'second'" class="label label-danger">SECOND PERIOD OF {{ data.PayrollRecord.month }}</span>
        </dd>
        <dt> TRANSACTION DATE : </dt>
        <dd class="text-capitalize">{{ data.PayrollRecord.date }}</dd>
        <dt> FROM : </dt>
        <dd class="text-capitalize">{{ data.PayrollRecord.startDate }}</dd>
        <dt> TO : </dt>
        <dd class="text-capitalize">{{ data.PayrollRecord.endDate }}</dd>
        <dt> PAY TYPE : </dt>
        <dd class="text-capitalize">{{ data.PayrollRecord.pay_type }}</dd>
        <dt> REMARKS : </dt>
        <dd class="text-capitalize">{{ data.PayrollRecord.remarks }}</dd>
      </dl>
    </div>      
    <div class="col-md-3">
      <?php if (hasAccess('payroll processing/print payslip', $currentUser)): ?>
        <button ng-click="payslip()" class="btn btn-info btn-sm btn-min"><i class="fa fa-print"></i> PAYSLIP</button>
      <?php endif ?> 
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
            <th class="text-center"> THIS PAY/PERIOD </th>     
            <th class="text-center"> TOTAL ALLOWANCE </th>         
            <th class="text-center"> GROSS AMOUNT </th>
            <th class="text-center"> TOTAL DEDUCTION </th>
            <th class="text-center"> NET INCOME </th>
          </tr>
        </thead>
        <tbody>
          <tr ng-repeat="data in data.PayrollRecordSub" >
            <td class="text-left uppercase">{{ $index + 1 }}</td>
            <td class="text-center">
              <?php if (hasAccess('payroll processing/print employee payslip', $currentUser)): ?>
              <a class="btn btn-primary btn-xs no-border-radius" ng-click="print_payslip(data)"><i class="fa fa-print"></i></a>
              <?php endif ?>
            </td>
            <td class="text-center"><i><a href="javascript:void(0)" ng-click="viewDetails(data)">VIEW DETAILS</a></i></td>
            <td class="text-center">{{ data.employeeNumber }}</td>
            <td class="text-left uppercase">{{ data.full_name }}</td>
            <td class="text-left uppercase">{{ data.position }}</td>                
            <td class="text-right">{{ data.totalHours | number: 3 }}</td>
            <td class="text-right">{{ data.basic | number: 2 }}</td>
            <td class="text-right">{{ data.allowances | number: 2 }}</td>
            <td class="text-right">{{ data.gross | number: 2 }}</td>
            <td class="text-right">{{ data.deduction | number: 2 }}</td>
            <td class="text-right">{{ data.net_income | number: 2 }}</td>
          </tr>
          <tr ng-if="datas.PayrollRecordSub == ''">
            <td colspan="13" class="text-center">No data available...</td>
          </tr>
          <tr ng-if="datas.PayrollRecordSub != ''">
            <th class="text-left" colspan="7">GRAND TOTAL</th>
            <th class="text-right"><i>{{ data.PayrollRecord.totalHours | number:3 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.allowance | number:2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.gross | number:2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.deduction | number:2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.net  | number:2 }}</i></th>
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
              <?php if (hasAccess('payroll processing/print employee payslip', $currentUser)): ?>
              <a class="btn btn-primary btn-xs no-border-radius" ng-click="print_payslip(data)"><i class="fa fa-print"></i></a>
              <?php endif ?>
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
          <tr ng-if="datas.PayrollRecordSub == ''">
            <td colspan="12" class="text-center">No data available...</td>
          </tr>
          <tr ng-if="datas.PayrollRecordSub != ''">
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

      <table class="table table-bordered table-striped shares-table center table-condensed content-loader" ng-show = "data.PayrollRecord.type == 'ALLOWANCE' && data.PayrollRecord.pay_type_value != 'RATA'">
        <thead>
          <tr class="bg-info">
            <th class="text-center"> # </th>
            <th class="text-center" style="width: 100px"> ACTION </th>
            <th class="text-center"> EMPLOYEE NUMBER </th>
            <th class="text-center"> EMPLOYEE NAME </th>
            <th class="text-center"> POSITION </th>             
            <th class="text-center"> DAILY RATE </th>
            <th class="text-center"> MONTHLY SALARY </th>
            <th class="text-center uppercase"> {{ data.PayrollRecord.pay_type_value }} </th> 
            <th class="text-center"> DEDUCTION </th> 
            <th class="text-center"> NET INCOME </th>
          </tr>
        </thead>
        <tbody>
          <tr ng-repeat="data in data.PayrollRecordSub">
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="text-center">
              <?php if (hasAccess('payroll processing/print employee payslip', $currentUser)): ?>
              <a class="btn btn-primary btn-xs no-border-radius" ng-click="print_payslip(data)"><i class="fa fa-print"></i></a>
              <?php endif ?>
            </td>
            <td class="text-center">{{ data.employeeNumber }}</td>
            <td class="text-left uppercase">{{ data.full_name }}</td>
            <td class="text-left uppercase">{{ data.position }}</td>                
            <td class="text-right">{{ data.rate_per_day | number: 2 }}</td>
            <td class="text-right">{{ data.rate_per_month | number: 2 }}</td>
            <td class="text-right">{{ data.allowances | number: 2 }}</td>
            <td class="text-right">{{ data.deduction | number: 2 }}</td>
            <td class="text-right">{{ data.net_income | number: 2 }}</td>
          </tr>
          <tr ng-if="datas.PayrollRecordSub == ''">
            <td colspan="10" class="text-center">No data available...</td>
          </tr>
          <tr ng-if="datas.PayrollRecordSub != ''">
            <th class="text-left" colspan="6"> TOTAL </th>
            <th class="text-right"><i>{{ data.PayrollRecord.gross | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.allowance | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.deduction | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.net  | number : 2 }}</i></th>
          </tr>
        </tbody>
      </table>

      <table class="table table-bordered table-striped shares-table center table-condensed content-loader" ng-show = "data.PayrollRecord.type == 'ALLOWANCE' && data.PayrollRecord.pay_type_value == 'RATA'">
        <thead>
          <tr class="bg-info">
            <th class="text-center"> # </th>
            <th class="text-center" style="width: 100px"> ACTION </th>
            <th class="text-center"> EMPLOYEE NUMBER </th>
            <th class="text-center"> EMPLOYEE NAME </th>
            <th class="text-center"> POSITION </th>      
            <th class="text-center"> MONTHLY SALARY </th>
            <th class="text-center"> REPRESENTATION ALLOWANCE </th> 
            <th class="text-center"> DEDUCTION </th>
            <th class="text-center"> TOTAL </th>
            <th class="text-center"> TRANSPORTATION ALLOWANCE </th> 
            <th class="text-center"> DEDUCTION </th>
            <th class="text-center"> TOTAL </th>
            <th class="text-center"> NET INCOME </th>
          </tr>
        </thead>
        <tbody>
          <tr ng-repeat="data in data.PayrollRecordSub">
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="text-center">
              <?php if (hasAccess('payroll processing/print employee payslip', $currentUser)): ?>
              <a class="btn btn-primary btn-xs no-border-radius" ng-click="print_payslip(data)"><i class="fa fa-print"></i></a>
              <?php endif ?>
            </td>
            <td class="text-center">{{ data.employeeNumber }}</td>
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
            <td colspan="13" class="text-center">No data available...</td>
          </tr>
          <tr ng-if="datas.PayrollRecordSub != ''">
            <th class="text-left" colspan="5"> TOTAL </th>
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

      <table class="table table-bordered table-striped shares-table center table-condensed content-loader" ng-show = "data.PayrollRecord.type == 'MONETIZATION'">
        <thead>
          <tr class="bg-info">
            <th class="text-center"> # </th>
            <th class="text-center" style="width: 100px"> ACTION </th>
            <th class="text-center"> EMPLOYEE NUMBER </th>
            <th class="text-center"> EMPLOYEE NAME </th>
            <th class="text-center"> POSITION </th>    
            <th class="text-center"> BASIC SALARY </th>
            <th class="text-center uppercase"> NO. OF DAYS TO BE MONETIZED</th> 
            <th class="text-center"> CONSTANT FACTOR </th>
            <th class="text-center"> NET INCOME </th>
          </tr>
        </thead>
        <tbody>
          <tr ng-repeat="data in data.PayrollRecordSub">
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="text-center">
              <?php if (hasAccess('payroll processing/print employee payslip', $currentUser)): ?>
              <a class="btn btn-primary btn-xs no-border-radius" ng-click="print_payslip(data)"><i class="fa fa-print"></i></a>
              <?php endif ?>
            </td>
            <td class="text-center">{{ data.employeeNumber }}</td>
            <td class="text-left uppercase">{{ data.full_name }}</td>
            <td class="text-left uppercase">{{ data.position }}</td>         
            <td class="text-right">{{ data.rate_per_month | number: 2 }}</td>
            <td class="text-center">{{ data.monetization | number : 0 }}</td>
            <td class="text-center">{{ data.constant_factor }}</td>
            <td class="text-right">{{ data.net_income | number: 2 }}</td>
          </tr>
          <tr ng-if="data.PayrollRecordSub == ''">
            <td colspan="9" class="text-center">No data available...</td>
          </tr>
          <tr ng-if="data.PayrollRecordSub != ''">
            <th class="text-left" colspan="5"> TOTAL </th>
            <th class="text-right"><i>{{ data.PayrollRecord.gross | number : 2 }}</i></th>
            <th class="text-center"><i>{{ data.PayrollRecord.monetization | number : 0 }}</i></th>
            <th></th>
            <th class="text-right"><i>{{ data.PayrollRecord.net  | number : 2 }}</i></th>
          </tr>
        </tbody>
      </table>

      <table class="table table-bordered table-striped shares-table center table-condensed content-loader" ng-show = "data.PayrollRecord.type == 'INCENTIVE'">
        <thead>
          <tr class="bg-info">
            <th class="text-center"> # </th>
            <th class="text-center" style="width: 100px"> ACTION </th>
            <th class="text-center"> EMPLOYEE NUMBER </th>
            <th class="text-center"> EMPLOYEE NAME </th>
            <th class="text-center"> POSITION </th>    
            <th class="text-center"> ORIGINAL APPOINTMENT </th>      
            <th class="text-center"> BASIC SALARY </th>
            <th class="text-center uppercase"> {{ data.PayrollRecord.pay_type_value }} </th> 
            <th class="text-center"> NET INCOME </th>
          </tr>
        </thead>
        <tbody>
          <tr ng-repeat="data in data.PayrollRecordSub">
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="text-center">
              <?php if (hasAccess('payroll processing/print employee payslip', $currentUser)): ?>
              <a class="btn btn-primary btn-xs no-border-radius" ng-click="print_payslip(data)"><i class="fa fa-print"></i></a>
              <?php endif ?>
            </td>
            <td class="text-center">{{ data.employeeNumber }}</td>
            <td class="text-left uppercase">{{ data.full_name }}</td>
            <td class="text-left uppercase">{{ data.position }}</td>   
            <td class="text-center">{{ data.date_appointment }}</td>        
            <td class="text-right">{{ data.rate_per_month | number: 2 }}</td>
            <td class="text-right">{{ data.allowances | number: 2 }}</td>
            <td class="text-right">{{ data.net_income | number: 2 }}</td>
          </tr>
          <tr ng-if="datas.PayrollRecordSub == ''">
            <td colspan="9" class="text-center">No data available...</td>
          </tr>
          <tr ng-if="datas.PayrollRecordSub != ''">
            <th class="text-left" colspan="6"> TOTAL </th>
            <th class="text-right"><i>{{ data.PayrollRecord.gross | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.allowance | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.net  | number : 2 }}</i></th>
          </tr>
        </tbody>
      </table>

      <table class="table table-bordered table-striped shares-table center table-condensed content-loader" ng-show = "data.PayrollRecord.type == 'STEP INCREMENT'">
        <thead>
          <tr class="bg-info">
            <th class="text-center"> # </th>
            <th class="text-center"></th>
            <th class="text-center" style="width: 100px"> ACTION </th>
            <th class="text-center"> EMPLOYEE NUMBER </th>
            <th class="text-center"> EMPLOYEE NAME </th>
            <th class="text-center"> POSITION </th>    
            <th class="text-center"> ADJUSTED MONTHLY<br>BASIC SALARY </th>
            <th class="text-center uppercase"> BASIC SALARY<br>AS OF {{ data.PayrollRecord.startDate | dateFormat : 'MMMM yyyy'}} </th>
            <th class="text-center"> SALARY DIFFERENTIAL </th>
            <th class="text-center"> SALARY DIFFERENTIAL<br>AS OF DATE OF STEP INCREMENT </th>
            <th class="text-center"> TOTAL DEDUCTION </th>
            <th class="text-center"> NET INCOME </th>
          </tr>
        </thead>
        <tbody>
          <tr ng-repeat="data in data.PayrollRecordSub">
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="text-center"><i><a href="javascript:void(0)" ng-click="viewDetails(data)">VIEW DETAILS</a></i></td>
            <td class="text-center">
              <?php if (hasAccess('payroll processing/print employee payslip', $currentUser)): ?>
              <a class="btn btn-primary btn-xs no-border-radius" ng-click="print_payslip(data)"><i class="fa fa-print"></i></a>
              <?php endif ?>
            </td>
            <td class="text-center">{{ data.employeeNumber }}</td>
            <td class="text-left uppercase">{{ data.full_name }}</td>
            <td class="text-left uppercase">{{ data.position }}</td>         
            <td class="text-right">{{ data.rate_per_month | number: 2 }}</td>
            <td class="text-right">{{ data.old_rate_per_month | number: 2 }}</td>
            <td class="text-right">{{ data.salary_differential | number : 2 }}</td>
            <td class="text-right">{{ data.basic | number : 2 }}</td>
            <td class="text-right">{{ data.deduction | number: 2 }}</td>
            <td class="text-right">{{ data.net_income | number: 2 }}</td>
          </tr>
          <tr ng-if="datas.PayrollRecordSub == ''">
            <td colspan="12" class="text-center">No data available...</td>
          </tr>
          <tr ng-if="datas.PayrollRecordSub != ''">
            <th class="text-left" colspan="6"> TOTAL </th>
            <th class="text-right"><i>{{ data.PayrollRecord.gross | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.gross2 | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.salary_differential | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.basic | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.deduction | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.net  | number : 2 }}</i></th>
          </tr>
        </tbody>
      </table>

      <table class="table table-bordered table-striped shares-table center table-condensed content-loader" ng-show = "data.PayrollRecord.type == 'PROMOTION'">
        <thead>
          <tr class="bg-info">
            <th class="text-center"> # </th>
            <th class="text-center"></th>
            <th class="text-center" style="width: 100px"> ACTION </th>
            <th class="text-center"> EMPLOYEE NUMBER </th>
            <th class="text-center"> EMPLOYEE NAME </th>
            <th class="text-center"> POSITION </th>    
            <th class="text-center"> ADJUSTED MONTHLY<br>BASIC SALARY </th>
            <th class="text-center uppercase"> BASIC SALARY </th>
            <th class="text-center"> SALARY DIFFERENTIAL </th>
            <th class="text-center"> SALARY DIFFERENTIAL<br>AS OF DATE OF PROMOTION </th>
            <th class="text-center"> TOTAL DEDUCTION </th>
            <th class="text-center"> NET INCOME </th>
          </tr>
        </thead>
        <tbody>
          <tr ng-repeat="data in data.PayrollRecordSub">
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="text-center"><i><a href="javascript:void(0)" ng-click="viewDetails(data)">VIEW DETAILS</a></i></td>
            <td class="text-center">
              <?php if (hasAccess('payroll processing/print employee payslip', $currentUser)): ?>
              <a class="btn btn-primary btn-xs no-border-radius" ng-click="print_payslip(data)"><i class="fa fa-print"></i></a>
              <?php endif ?>
            </td>
            <td class="text-center">{{ data.employeeNumber }}</td>
            <td class="text-left uppercase">{{ data.full_name }}</td>
            <td class="text-left uppercase">{{ data.position }}</td>         
            <td class="text-right">{{ data.rate_per_month | number: 2 }}</td>
            <td class="text-right">{{ data.old_rate_per_month | number: 2 }}</td>
            <td class="text-right">{{ data.salary_differential | number : 2 }}</td>
            <td class="text-right">{{ data.basic | number : 2 }}</td>
            <td class="text-right">{{ data.deduction | number: 2 }}</td>
            <td class="text-right">{{ data.net_income | number: 2 }}</td>
          </tr>
          <tr ng-if="datas.PayrollRecordSub == ''">
            <td colspan="12" class="text-center">No data available...</td>
          </tr>
          <tr ng-if="datas.PayrollRecordSub != ''">
            <th class="text-left" colspan="6"> TOTAL </th>
            <th class="text-right"><i>{{ data.PayrollRecord.gross | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.gross2 | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.salary_differential | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.basic | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.deduction | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.net  | number : 2 }}</i></th>
          </tr>
        </tbody>
      </table>
        
      <table class="table table-bordered table-striped shares-table center table-condensed content-loader" ng-show = "data.PayrollRecord.type == 'BONUS'">
        <thead>
          <tr class="bg-info">
            <th class="text-center"> # </th>
            <th class="text-center" style="width: 100px"> ACTION </th>
            <th class="text-center"> EMPLOYEE NUMBER </th>
            <th class="text-center"> EMPLOYEE NAME </th>
            <th class="text-center"> POSITION </th>    
            <th class="text-center"> ORIGINAL APPOINTMENT </th>      
            <th class="text-center"> BASIC SALARY </th>
            <th class="text-center uppercase"> {{ data.PayrollRecord.pay_type_value }} </th> 
            <th class="text-center"> HEALTH CARD PROVIDER </th>
            <th class="text-center"> NET INCOME </th>
          </tr>
        </thead>
        <tbody>
          <tr ng-repeat="data in data.PayrollRecordSub">
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="text-center">
              <?php if (hasAccess('payroll processing/print employee payslip', $currentUser)): ?>
              <a class="btn btn-primary btn-xs no-border-radius" ng-click="print_payslip(data)"><i class="fa fa-print"></i></a>
              <?php endif ?>
            </td>
            <td class="text-center">{{ data.employeeNumber }}</td>
            <td class="text-left uppercase">{{ data.full_name }}</td>
            <td class="text-left uppercase">{{ data.position }}</td>   
            <td class="text-center">{{ data.date_appointment }}</td>        
            <td class="text-right">{{ data.rate_per_month | number: 2 }}</td>
            <td class="text-right">{{ data.allowances | number: 2 }}</td>
            <td class="text-right">{{ data.card_provider | number: 2 }}</td>
            <td class="text-right">{{ data.net_income | number: 2 }}</td>
          </tr>
          <tr ng-if="datas.PayrollRecordSub == ''">
            <td colspan="9" class="text-center">No data available...</td>
          </tr>
          <tr ng-if="datas.PayrollRecordSub != ''">
            <th class="text-left" colspan="6"> TOTAL </th>
            <th class="text-right"><i>{{ data.PayrollRecord.gross | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.allowance | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.card_provider | number : 2 }}</i></th>
            <th class="text-right"><i>{{ data.PayrollRecord.net  | number : 2 }}</i></th>
          </tr>
        </tbody>
      </table>

    </div>

    <div class="clearfix"></div><hr>        
    <div class="col-md-12">
      <div class="pull-right"> 
        <?php if (hasAccess('payroll processing/edit', $currentUser)): ?>
          <a href="#/payrolls/edit/{{ data.PayrollRecord.id }}" class="btn btn-primary btn-sm btn-min"><i class="fa fa-pencil"></i> EDIT </a>
        <?php  endif ?>
        <?php if (hasAccess('payroll processing/print general payroll', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="print()" class="btn btn-info btn-sm btn-min" ><i class="fa fa-print"></i> PRINT </a>
        <?php  endif ?>
        <?php if (hasAccess('payroll processing/delete', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-trash"></i> DELETE </a>
        <?php  endif ?>
      </div>
    </div>
  </div>
</div>
<?php endif ?> 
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
       
          <dt> SSS : </dt>
          <dd class="uppercase">{{ sub.sss | number : 2 }}</dd>
       
          <dt> PAGIBIG : </dt>
          <dd class="uppercase">{{ sub.pag_ibig | number : 2 }}</dd>
        
          <dt> TARDINESS : </dt>
          <dd class="uppercase">{{ sub.tardiness | number : 2 }}</dd>

          <dt> LWP : </dt>
          <dd class="uppercase">{{ sub.lwp | number : 3 }}</dd>

          <dt> LWOP : </dt>
          <dd class="uppercase">{{ sub.lwop | number : 3 }}</dd>
      
        </dl>
        <h4 class="modal-title uppercase"> OTHER DEDUCTIONS </h4>
        <dl class="dl-horizontal dl-data dl-bordered">
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> DEDUCTION </th>
                  <th class="text-center" style="width: 200px"> AMOUNT </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="ded in sub.PayrollRecordDeduction">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left uppercase">{{ ded.type }}</td>
                  <td class="text-right">{{ ded.amount | number : 2 }}</td>
                </tr>
                <tr>
                  <td style="width: 15px;"> {{ sub.PayrollRecordDeduction.length + 1 }} </td>
                  <td class="text-left uppercase">TAX</td>
                  <td class="text-right">{{ sub.tax | number : 2 }}</td>
                </tr>
                <tr>
                  <th class="text-right" colspan="2">SUB-TOTAL</th>
                  <th class="text-right">{{ sub.otherDeductionTotal | number : 2 }}</th>
                </tr>
              </tbody>
            </table>
          </div>
        </dl>
        <h4 class="modal-title uppercase"> GROSS PAY AND ALLOWANCES </h4>
        <dl class="dl-horizontal dl-data dl-bordered">
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> DESCRIPTION </th>
                  <th class="text-center" style="width: 200px"> AMOUNT </th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td style="width: 15px;"> 1. </td>
                  <td class="text-left uppercase"> THIS PAY/PERIOD </td>
                  <td class="text-right">{{ sub.rate_per_month | number : 2 }}</td>
                </tr>
                <tr>
                  <td style="width: 15px;"> 2. </td>
                  <td class="text-left uppercase"> OVERTIME </td>
                  <td class="text-right">{{ sub.over_time | number : 2 }}</td>
                </tr>
                <tr>
                  <td style="width: 15px;"> 3. </td>
                  <td class="text-left uppercase"> ALLOWANCE </td>
                  <td class="text-right">{{ sub.allowances | number : 2 }}</td>
                </tr>
                <tr>
                  <th class="text-right" colspan="2">SUB-TOTAL</th>
                  <th class="text-right">{{ sub.gross | number : 2 }}</th>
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

