<?php if (hasAccess('inventory custodian slip/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PROPERTY ACKNOWLEDGEMENT RECEIPT INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 15%;"> ENTITY NAME : </th>
            <td class="uppercase italic">{{ data.InventoryCustodianSlip.entity_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> FUND CLUSTER : </th>
            <td class="uppercase italic">{{ data.InventoryCustodianSlip.cluster }}</td> 
          </tr>
          <tr>
            <th class="text-right"> PAR NO. : </th>
            <td class="uppercase italic">{{ data.InventoryCustodianSlip.ics_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> PO NO. : </th>
            <td class="uppercase italic">{{ data.InventoryCustodianSlip.po_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE : </th>
            <td class="uppercase italic">{{ data.InventoryCustodianSlip.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> RECEIVED BY : </th>
            <td class="uppercase italic">{{ data.InventoryCustodianSlip.received_by }}</td>
          </tr>
          <tr>
            <th class="text-right"> RECEIVED FROM : </th>
            <td class="uppercase italic">{{ data.InventoryCustodianSlip.received_from }}</td> 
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
        <tbody ng-repeat="par in data.InventoryCustodianSlipSub">
          <tr ng-repeat="parSub in par.StockSub">
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="uppercase text-center">{{ parSub.qty }}</td>
            <td class="uppercase text-center">{{ par.um }}</td>
            <td class="uppercase text-left">{{ par.item_name }} - {{ par.description }}</td>
            <td class="text-center">{{ parSub.stock_no }}</td>
            <td class="text-center">{{ par.date_aquired }}</td>
            <td class="uppercase text-right">{{ par.item_price | number : 2 }}</td>
          </tr>
          <tr ng-if="data.InventoryCustodianSlipSub == ''">
            <td colspan="7" class="text-center">No data available</td>
          </tr> 
        </tbody>         
      </table>
    </div>
    <div class="clearfix"></div><hr>

    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('inventory custodian slip/approve', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="approve(data.InventoryCustodianSlip)" ng-disabled="data.InventoryCustodianSlip.approved_by_id != null" class="btn btn-warning btn-min btn-sm" title="approve"><i class="fa fa-check" ></i> APPROVE</a>
          <?php endif ?>
          <?php if (hasAccess('inventory custodian slip/edit', $currentUser)): ?>
            <a href="#/inventory-custodian-slip/edit/{{ data.InventoryCustodianSlip.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('inventory custodian slip/print ics', $currentUser)): ?>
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