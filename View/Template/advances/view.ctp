<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW CASH ADVANCE </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th style="width:15%">EMPLOYEE :</th>
            <td style="width:35%" class="italic">{{ data.Employee.full_name }}</td>
            <th style="width:15%" class="uppercase italic"></th>
            <td style="width:35%" class="italic"></td>
          </tr>
          <tr>
            <th>BALANCE :</th>
           <!--  <td class="italic">{{ data.CashAdvance.balance > 0 ? (data.CashAdvance.balance | number:2) : '0.00' }}</td> -->
            <td class="italic">{{ balance > 0 ? (balance | number:2) : '0.00' }}</td>
            <th class="uppercase italic"> DATE FILED: </th>
            <td class="italic">{{ data.CashAdvance.date }}</td>
          </tr>
        </table>
      </div>      
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th class="bg-info" colspan="5"> PAYMENT RECORDS</th>
            </tr>
            <tr>
              <th class="w30px">#</th>
              <th class="text-center">MONTH</th>
              <th class="text-center">PERIOD</th>
              <th class="text-center">AMOUNT</th>
              <th  class="w80px"></th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in data.CashAdvancePayment" >
              <td class="w30px">{{ $index + 1 }}</td>
              <td class="text-left">{{ data.payMonth | date: 'MMMM yyyy' }}</td>
              <td class="text-center uppercase">{{ data.payPeriod }}</td>
              <td class="text-right uppercase">{{ data.payAmount | number : 2 }}</td>
              <td class="text-center">
                <div class="btn-group btn-group-xs">
                
                  <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                  
                </div>
              </td>
            </tr>
            <tr ng-if="data.CashAdvancePayment == ''">
              <td colspan="5">No data available.</td>
            </tr>
          </tbody>
          <tfoot>    
            <tr ng-if="data.CashAdvancePayment != ''">
              <th class="text-right" colspan="3">TOTAL </th>
              <th class="text-right">{{ payAmount > 0 ? ( payAmount | number : 2 ) : '0.00' }}</th>
              <th class="text-right"></th>
            </tr>     
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>
