<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW LOAN INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.Loan.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="italic">{{ data.Employee.full_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE GRANTED : </th>
            <td class="italic">{{ data.Loan.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> DUE DATE : </th>
            <td class="italic">{{ data.Loan.due_date }}</td>
          </tr>
          <tr>
            <th class="text-right"> LOAN TYPE : </th>
            <td class="italic">{{ data.LoanType.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> TERMS (MONTHS) : </th>
            <td class="italic">{{ data.Loan.months }}</td>
          </tr>
          <tr>
            <th class="text-right"> LOAN AMOUNT : </th>
            <td class="italic">{{ data.Loan.amount | number : 2 }}</td>
          </tr>
          <tr>
            <th class="text-right"> AMOUNT DEDUCTION/PAYROLL : </th>
            <td class="italic">{{ data.Loan.deduct | number : 2 }}</td>
          </tr>
          <tr>
            <th class="text-right"> BALANCE : </th>
            <td class="italic">{{ data.Loan.balance | number : 2 }}</td>
          </tr>
          <tr>
            <th class="text-right"> ON HOLD : </th>
            <td class="uppercase italic">
              <span class="label label-danger" ng-if="data.Loan.hold">YES</span>
              <span class="label label-primary" ng-if="!data.Loan.hold">NO</span>
            </td>
          </tr>
          <tr>
            <th class="text-right"> LOAN CLOSED : </th>
            <td class="uppercase italic">
              <span class="label label-danger" ng-if="data.Loan.closed">YES</span>
              <span class="label label-primary" ng-if="!data.Loan.closed">NO</span>
            </td>
          </tr>
        </table>
      </div>      
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th class="bg-info" colspan="6"> PAYMENT RECORDS</th>
            </tr>
            <tr>
              <th class="w30px">#</th>
              <th class="text-center"> POSTED DATE </th>
              <th class="text-center"> REFERENCE </th>
              <th class="text-center"> AMOUNT PAID </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in data.LoanPayment">
              <td class="w30px">{{ $index + 1 }}</td>
              <td class="text-center">{{ data.date_paid }}</td>
              <td class="text-center uppercase">{{ data.reference }}</td>
              <td class="text-right">{{ data.payAmount | number : 2}}</td>
            </tr>  
            <tr ng-if = "data.LoanPayment == ''">
              <td class="text-center" colspan="4"> No data available </td>
            </tr> 
            <tr ng-if = "data.LoanPayment != ''">
              <th class="text-right" colspan="3">TOTAL </th>
              <th class="text-right">{{ data.Loan.totalPaid | number: 2 }}</th>
            </tr> 
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
