<?php if (hasAccess('purchase order/edit', $currentUser)): ?>
<div class="panel panel-primary"> 
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> PURCHASE ORDER (P.O) </div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-4">
          <div class="form-group">
            <label> P.O. # <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.PurchaseOrder.po_no" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> CANVASS NO. <i class="required">*</i></label>
            <select class="form-control uppercase" ng-model="data.PurchaseOrder.canvass_id" ng-options="opt.id as opt.value for opt in canvasses" data-validation-engine="validate[required]" ng-change = "getCanvassData(data.PurchaseOrder.canvass_id)">
              <option value=""></option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> REFERENCE <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.PurchaseOrder.reference" data-validation-engine="validate[required]">
          </div>
        </div>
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
        <div class="col-md-6">
          <div class="form-group">
            <label> DATE FILED <i class="required">*</i></label>
            <input type="text" class="form-control datepicker" ng-model="data.PurchaseOrder.date" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> DATE OF DELIVERY <i class="required">*</i></label>
            <input type="text" class="form-control datepicker" ng-model="data.PurchaseOrder.delivery_date" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> PLACE OF DELIVERY <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.PurchaseOrder.place" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> DELIVERY TERMS <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.PurchaseOrder.delivery_terms" data-validation-engine="validate[required]">
          </div>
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
      </div>    
    </form>
   
    <div class="clearfix"></div>
    <hr>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <button class="btn btn-danger btn-sm btn-min" ng-click="cancel()">CANCEL</button>
          <button class="btn btn-primary btn-sm btn-min" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
 </div>
<?php endif ?>  
 <style>
 #id, #pr,#supplier,#itemWork,#payment,#items
 {
  display: block !important;
  height: 0px;
  visibility: hidden;
  border: none;
 }
</style>
