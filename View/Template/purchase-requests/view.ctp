<?php if (hasAccess('purchase request/view', $currentUser)): ?>  
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PURCHASE REQUEST </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 15%;"> DOC. CODE : </th>
            <td style="width: 35%;" class="uppercase italic">{{ data.PurchaseRequest.doc_code }}</td>
            <th class="text-right" style="width: 15%;"> REVISION NO. : </th>
            <td style="width: 35%;" class="uppercase italic">{{ data.PurchaseRequest.revision_no  }}</td>
          </tr>
          <tr>
            <th class="text-right"> DIVISION : </th>
            <td class="uppercase italic">{{ data.PlantillaDivision.name }}</td>
            <th class="text-right"> PR NO. : </th>
            <td class="uppercase italic">{{ data.PurchaseRequest.pr_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE : </th>
            <td class="uppercase italic">{{ data.PurchaseRequest.date }}</td>
            <th class="text-right"> SECTION : </th>
            <td class="uppercase italic">{{ data.PlantillaSection.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> REQUESTED BY : </th>
            <td class="uppercase italic">{{ data.PurchaseRequest.requested_by }}</td>
            <th class="text-right"> PURPOSE : </th>
            <td class="uppercase italic">{{ data.PurchaseRequest.purpose }}</td>
          </tr>
          <tr>
            <th class="text-right"> SAI NO. : </th>
            <td class="uppercase italic">{{ data.PurchaseRequest.sai_no }}</td>
            <th class="text-right"> SAI DATE : </th>
            <td class="uppercase italic">{{ data.PurchaseRequest.sai_date }}</td>
          </tr>
          <tr ng-show = "data.PurchaseRequest.approved_by_name != ''">
            <th class="text-right"> APPROVED BY : </th>
            <td class="italic" colspan="3">{{ data.PurchaseRequest.approved_by_name }}</td>
          </tr>
          <tr ng-show = "data.PurchaseRequest.confirmed_by_name != ''">
            <th class="text-right"> CONFIRMED BY : </th>
            <td class="italic" colspan="3">{{ data.PurchaseRequest.confirmed_by_name }}</td>
          </tr>
          <tr ng-show = "data.PurchaseRequest.disapproved_by_name != ''">
            <th class="text-right"> DISAPPROVED BY : </th>
            <td class="italic" colspan="3">{{ data.PurchaseRequest.disapproved_by_name }}</td>
          </tr>
          <tr ng-show = "data.PurchaseRequest.disapproved_by_name != ''">
            <th class="text-right"> REASON FOR DISAPPROVAL : </th>
            <td class="italic" colspan="3">{{ data.PurchaseRequest.disapproved_reason }}</td>
          </tr>
          <tr ng-show = "data.PurchaseRequest.cancelled_by_name != ''">
            <th class="text-right"> CANCELLED BY : </th>
            <td class="italic" colspan="3">{{ data.PurchaseRequest.cancelled_by_name }}</td>
          </tr>
          <tr ng-show = "data.PurchaseRequest.cancelled_by_name != ''">
            <th class="text-right"> REASON FOR CANCELLATION : </th>
            <td class="italic" colspan="3">{{ data.PurchaseRequest.cancelled_reason }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic" colspan="3">
              <span ng-if="data.PurchaseRequest.approve == 4"> CONFIRMED </span>
              <span ng-if="data.PurchaseRequest.approve == 3"> CANCELLED </span>
              <span ng-if="data.PurchaseRequest.approve == 2"> DISAPPROVED </span>
              <span ng-if="data.PurchaseRequest.approve == 1"> APPROVED </span>
              <span ng-if="data.PurchaseRequest.approve == 0"> PENDING </span>
            </td>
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
            <th class="w30px text-center">#</th>
            <th class="text-center"> ITEM ID </th>
            <th class="text-center"> ITEM NAME </th>
            <th class="text-center"> QTY </th>   
            <th class="text-center"> UM </th>   
            <th class="text-center"> DESCRIPTION </th>
          </tr>
        </thead>
        <tbody>
          <tr ng-repeat="sub in data.PurchaseRequestSub">
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="text-center">{{ sub.item_no }}</td>
            <td class="text-left uppercase">{{ sub.item_name }}</td>
            <td class="text-center">{{ sub.qty }}</td>
            <td class="text-center uppercase">{{ sub.um }}</td>
            <td class="text-left uppercase">{{ sub.description }}</td>
          </tr>
          <tr ng-if="data.PurchaseRequestSub == ''">
            <td colspan="6" class="text-center">No data available</td>
          </tr> 
        </tbody>         
      </table>
    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('purchase request/approve', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="approve(data.PurchaseRequest)" ng-disabled="data.PurchaseRequest.approve == 1 || data.PurchaseRequest.approve == 4 || data.PurchaseRequest.approve == 3" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('purchase request/confirm', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="confirm(data.PurchaseRequest)" ng-disabled="data.PurchaseRequest.approve != 1" class="btn btn-success btn-sm btn-min" ><i class="fa fa-check"></i> CONFIRM </a>
          <?php endif ?>
          <?php if (hasAccess('purchase request/disapprove', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="disapprove(data.PurchaseRequest)" ng-disabled="data.PurchaseRequest.approve == 2 || data.PurchaseRequest.approve == 4 || data.PurchaseRequest.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-close"></i> DISAPPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('purchase request/edit', $currentUser)): ?>
            <a href="#/purchase-requests/edit/{{ data.PurchaseRequest.id }}" ng-disabled="data.PurchaseRequest.approve == 4 || data.PurchaseRequest.approve == 3" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('purchase request/print purchase requests', $currentUser)): ?>
            <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.PurchaseRequest.id )"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?>
          <?php if (hasAccess('purchase request/cancel', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="cancel(data.PurchaseRequest)" ng-disabled = "data.PurchaseRequest.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-warning"></i> CANCEL </a> 
          <?php endif ?>
        </div> 
      </div>
    </div>
  </div>
</div>
<?php endif ?>
