 <?php if (hasAccess('stock card/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> STOCK CARD INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 15%;"> ITEM NO. : </th>
            <td class="uppercase italic">{{ data.Purchase.item_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> ITEM NAME : </th>
            <td class="uppercase italic">{{ data.Purchase.item_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DESCRIPTION : </th>
            <td class="uppercase italic">{{ data.Purchase.description }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE : </th>
            <td class="uppercase italic">{{ data.Purchase.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> UNIT : </th>
            <td class="uppercase italic">{{ data.Purchase.um }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="uppercase italic" style="word-break:break-all;width: 400px;" colspan="3">{{ data.Purchase.remarks }}</td>
          </tr>
        </table>
        <div class="clearfix"></div><hr>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
            <thead>
              <tr class="bg-info">
                <th colspan="10" class="text-center"> STOCK CARD </th>
              </tr>
              <tr >
                <th class="w30px text-center" rowspan="2">#</th>
                <th class="text-center" rowspan="2"> DATE </th>
                <th class="text-center" rowspan="2"> REFERENCE </th> 
                <th class="text-center italic"> RECEIPT </th>
                <th class="text-center italic" colspan="2"> ISSUE </th>
                <th class="text-center italic">BALANCE</th>
                <th class="text-center" rowspan="2"> NO. OF DAYS TO CONSUME </th>
                <th class="w90px" rowspan="2"></th>
              </tr>
              <tr>
                <th class="text-center italic"> QTY. </th>
                <th class="text-center italic"> QTY. </th>
                <th class="text-center italic"> OFFICE </th>
                <th class="text-center italic"> QTY. </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="stock in data.PurchaseStock">
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="uppercase text-center">{{ stock.date | date : 'MM/dd/yyyy' }}</td>
                <td class="uppercase text-center">{{ stock.reference_no }}</td>
                <td class="uppercase text-center">{{ stock.qty_received }}</td>
                <td class="uppercase text-center">{{ stock.qty_issued }}</td>
                <td class="uppercase text-left">{{ stock.office }}</td>
                <td class="uppercase text-center">{{ stock.balance }}</td>
                <td class="uppercase text-center">{{ stock.no_days }}</td>
                <td class="text-center">
                  <a class="btn btn-success btn-xs" title="Print" ng-click="print(stock)"><i class="fa fa-print"></i></a>
                </td>
              </tr>
              <tr ng-if = "data.PurchaseStock == ''">
                <td colspan="10" class="text-center">No data available.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>
<?php endif ?>
<style>

 #category
 {
  display: block !important;
  height: 0px;
  visibility: hidden;
  border: none;
 }
</style>
<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>