<?php if (hasAccess('property acknowledgement receipt/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PROPERTY ACKNOWLEDGEMENT RECEIPT INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 15%;"> ENTITY NAME : </th>
            <td class="uppercase italic">{{ data.PropertyAcknowledgementReceipt.entity_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> FUND CLUSTER : </th>
            <td class="uppercase italic">{{ data.PropertyAcknowledgementReceipt.cluster }}</td> 
          </tr>
          <tr>
            <th class="text-right"> PAR NO. : </th>
            <td class="uppercase italic">{{ data.PropertyAcknowledgementReceipt.par_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> PO NO. : </th>
            <td class="uppercase italic">{{ data.PropertyAcknowledgementReceipt.po_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE : </th>
            <td class="uppercase italic">{{ data.PropertyAcknowledgementReceipt.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> RECEIVED BY : </th>
            <td class="uppercase italic">{{ data.PropertyAcknowledgementReceipt.received_by }}</td>
          </tr>
          <tr>
            <th class="text-right"> ISSUED BY : </th>
            <td class="uppercase italic">{{ data.PropertyAcknowledgementReceipt.issued_by }}</td> 
          </tr>
        </table>
      </div> 
    </div>
    <div class="clearfix"></div><hr>
    <div class="col-md-12">
      <table class="table table-bordered table-striped table-hover">
        <thead>
          <tr class="bg-info">
            <th class = "text-left" colspan="7">LIST OF ITEMS</th>
          </tr>
          <tr>
            <th class="w30px text-center"> # </th>
            <th class="text-center"> QUANTITY </th>
            <th class="text-center"> UNIT </th>   
            <th class="text-center"> DESCRIPTION </th>
            <th class="text-center"> PROPERTY NUMBER </th>   
            <th class="text-center"> DATE AQUIRED </th>
            <th class="text-center">AMOUNT</th>
          </tr>
        </thead>
        <tbody ng-repeat="par in data.PropertyAcknowledgementReceiptSub">
          <tr ng-repeat="parSub in par.StockSub">
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="uppercase text-center">{{ parSub.qty }}</td>
            <td class="uppercase text-center">{{ par.um }}</td>
            <td class="uppercase text-left">{{ par.item_name }} - {{ par.description }}</td>
            <td class="text-center">{{ parSub.stock_no }}</td>
            <td class="text-center">{{ par.date_aquired }}</td>
            <td class="uppercase text-right">{{ par.item_price | number : 2 }}</td>
          </tr>
          <tr ng-if="data.PropertyAcknowledgementReceiptSub == ''">
            <td colspan="7" class="text-center">No data available</td>
          </tr> 
        </tbody>         
      </table>
    </div>
    <div class="clearfix"></div><hr>

    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('property acknowledgement receipt/approve', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="approve(data.PropertyAcknowledgementReceipt)" ng-disabled="data.PropertyAcknowledgementReceipt.approved_by_id != null" class="btn btn-warning btn-min btn-sm" title="approve"><i class="fa fa-check" ></i> APPROVE</a>
          <?php endif ?>
          <?php if (hasAccess('property acknowledgement receipt/edit', $currentUser)): ?>
            <a href="#/property-acknowledgement-receipt/edit/{{ data.PropertyAcknowledgementReceipt.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('property acknowledgement receipt/print par', $currentUser)): ?>
            <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?>
        </div> 
      </div>
    </div>
  </div>
</div>
<?php endif ?>

<style>
  .table-wrapper{
    width:100%;
    height:500px;
    overflow-y:auto;
  }
</style>