<?php if (hasAccess('purchase order/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PURCHASE ORDER INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 15%;"> PO NO : </th>
            <td class="uppercase italic">{{ data.PurchaseOrder.po_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="uppercase italic">{{ data.PurchaseOrder.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> PLACE OF DELIVERY : </th>
            <td class="uppercase italic">{{ data.PurchaseOrder.place  }}</td>
          </tr>
          <tr>
            <th class="text-right"> DELIVERY TERMS : </th>
            <td class="uppercase italic">{{ data.PurchaseOrder.delivery_terms  }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE OF DELIVERY  : </th>
            <td class="uppercase italic">{{ data.PurchaseOrder.delivery_date  }}</td>
          </tr>
          <tr ng-show = "data.PurchaseOrder.approved_by_name != ''">
            <th class="text-right"> APPROVED BY : </th>
            <td class="italic" colspan="3">{{ data.PurchaseOrder.approved_by_name }}</td>
          </tr>
          <tr ng-show = "data.PurchaseOrder.confirmed_by_name != ''">
            <th class="text-right"> CONFIRMED BY : </th>
            <td class="italic" colspan="3">{{ data.PurchaseOrder.confirmed_by_name }}</td>
          </tr>
          <tr ng-show = "data.PurchaseOrder.disapproved_by_name != ''">
            <th class="text-right"> DISAPPROVED BY : </th>
            <td class="italic" colspan="3">{{ data.PurchaseOrder.disapproved_by_name }}</td>
          </tr>
          <tr ng-show = "data.PurchaseOrder.disapproved_by_name != ''">
            <th class="text-right"> REASON FOR DISAPPROVAL : </th>
            <td class="italic" colspan="3">{{ data.PurchaseOrder.disapproved_reason }}</td>
          </tr>
          <tr ng-show = "data.PurchaseOrder.cancelled_by_name != ''">
            <th class="text-right"> CANCELLED BY : </th>
            <td class="italic" colspan="3">{{ data.PurchaseOrder.cancelled_by_name }}</td>
          </tr>
          <tr ng-show = "data.PurchaseOrder.cancelled_by_name != ''">
            <th class="text-right"> REASON FOR CANCELLATION : </th>
            <td class="italic" colspan="3">{{ data.PurchaseOrder.cancelled_reason }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic" colspan="3">
              <span ng-if="data.PurchaseOrder.approve == 4"> CONFIRMED </span>
              <span ng-if="data.PurchaseOrder.approve == 3"> CANCELLED </span>
              <span ng-if="data.PurchaseOrder.approve == 2"> DISAPPROVED </span>
              <span ng-if="data.PurchaseOrder.approve == 1"> APPROVED </span>
              <span ng-if="data.PurchaseOrder.approve == 0"> PENDING </span>
            </td>
          </tr> 
        </table>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th class = "text-center" colspan="2"> PURCHASE REQUEST INFORMATION</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <th class="text-right" style="width: 15%;"> PR NO. : </th>
                <td class="uppercase italic">{{ data.PurchaseOrder.pr_no }}</td>
              </tr>
              <tr>
                <th class="text-right"> DATE REQUESTED : </th>
                <td class="uppercase italic">{{ data.PurchaseOrder.date_requested }}</td>
              </tr>
              <tr>
                <th class="text-right"> SUPPLIER NAME : </th>
                <td class="uppercase italic">{{ data.PurchaseOrder.supplier_name }}</td>
              </tr>
              <tr>
                <th class="text-right"> ADDRESS : </th>
                <td class="uppercase italic">{{ data.PurchaseOrder.address }}</td>
              </tr>
              <tr>
                <th class="text-right"> TIN NO. : </th>
                <td class="uppercase italic">{{ data.PurchaseOrder.tin }}</td>
              </tr>
              <tr>
                <th class="text-right"> PURPOSE : </th>
                <td class="uppercase italic">{{ data.PurchaseOrder.purpose }}</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th class = "text-left" colspan="8">LIST OF ITEMS</th>
              </tr>
              <tr>
                <th class="w30px text-center"> # </th>
                <th class="text-center" style="width: 10%"> ITEM ID </th>
                <th class="text-center"> ITEM NAME </th>
                <th class="text-center"> DESCRIPTION </th>  
                <th class="text-center"> UM </th>  
                <th class="text-center"> QTY </th>  
                <th class="text-center" style="width: 10%"> ITEM PRICE </th>            
                <th class="text-center" style="width: 10%"> TOTAL PRICE </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.PurchaseOrderSub">
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ sub.item_no }}</td>
                <td class="text-left uppercase">{{ sub.item_name }}</td>
                <td class="text-left uppercase">{{ sub.description }}</td>
                <td class="text-center uppercase">{{ sub.um }}</td>
                <td class="text-center">{{ sub.qty }}</td>
                <td class="text-right">{{ sub.item_price | number : 2 }}</td>
                <td class="text-right">{{ sub.total_price | number : 2 }}</td>
              </tr>
              <tr ng-if="data.PurchaseOrderSub == ''">
                <td colspan="8" class="text-center">No data available</td>
              </tr>
              <tr ng-show="data.PurchaseOrderSub != ''">
                <th class="text-left" colspan="7">SUB TOTAL</th>
                <th class="text-right">{{ data.PurchaseOrder.total_price | number : 2 }}</th>
              </tr>
            </tbody>          
          </table>
        </div>
        <div class="clearfix"></div><hr> 
        <div class="row">
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('purchase order/approve', $currentUser)): ?>
                <a href="javascript:void(0)" ng-click="approve(data.PurchaseOrder)" ng-disabled="data.PurchaseOrder.approve == 1 || data.PurchaseOrder.approve == 4 || data.PurchaseOrder.approve == 3" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
              <?php endif ?>
              <?php if (hasAccess('purchase order/confirm', $currentUser)): ?>
                <a href="javascript:void(0)" ng-click="confirm(data.PurchaseOrder)" ng-disabled="data.PurchaseOrder.approve != 1" class="btn btn-success btn-sm btn-min" ><i class="fa fa-check"></i> CONFIRM </a>
              <?php endif ?>
              <?php if (hasAccess('purchase order/disapprove', $currentUser)): ?>
                <a href="javascript:void(0)" ng-click="disapprove(data.PurchaseOrder)" ng-disabled="data.PurchaseOrder.approve == 2 || data.PurchaseOrder.approve == 4 || data.PurchaseOrder.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-close"></i> DISAPPROVE </a>
              <?php endif ?>
              <?php if (hasAccess('purchase order/edit', $currentUser)): ?>
                <a href="#/purchase-order/edit/{{ data.PurchaseOrder.id }}" ng-disabled="data.PurchaseOrder.approve == 4 || data.PurchaseOrder.approve == 3" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 
              <?php endif ?>
              <?php if (hasAccess('purchase order/print purchase order', $currentUser)): ?>
                <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.PurchaseOrder.id )"><i class="fa fa-print"></i> PRINT</button>
              <?php endif ?>
              <?php if (hasAccess('purchase order/cancel', $currentUser)): ?>
                <a href="javascript:void(0)" ng-click="cancel(data.PurchaseOrder)" ng-disabled = "data.PurchaseOrder.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-warning"></i> CANCEL </a> 
              <?php endif ?>
            </div> 
          </div>
        </div>
      </div>      
    </div>
  </div>
</div>

<?php endif ?>  