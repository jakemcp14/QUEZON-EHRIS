<?php if (hasAccess('canvass/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ADD CANVASS </div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-4">
          <div class="form-group">
            <label> RFQ NO. <i class="required">*</i></label>
            <input type="text" disabled="" class="form-control" ng-model="data.Canvass.canvass_no" data-validation-engine="validate[required]">
          </div>
        </div> 
        <div class="col-md-4">
          <div class="form-group">
            <label> REQUESTED DATE <i class="required">*</i></label>
            <input type="text" disabled="" class="form-control datepicker" ng-model="data.Canvass.date" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> PR NO. <i class="required">*</i></label>
            <select selectize class="uppercase" data-validation-engine="validate[required]" ng-model="data.Canvass.pr_id" ng-options="opt.id as opt.value for opt in requests" ng-change = "getRequestdata(data.Canvass.pr_id)">
              <option value = ""></option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> SUPPLIER NAME<i class="required">*</i></label>
            <select selectize data-validation-engine="validate[required]" ng-model="data.Canvass.supplier_id" ng-options="opt.id as opt.value for opt in suppliers" ng-change = "getSupplierName(data.Canvass.supplier_id)">
              <option value = ""></option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> SUPPLIER REPRESENTATIVE NAME <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.Canvass.supplier_representative_name" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> NO. OF DAYS <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.Canvass.no_of_days" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="clearfix"></div>
        
        <div class="col-md-4">
          <div class="form-group">
            <label> REQUESTING OFFICER <i class="required">*</i></label>
            <input type="text" disabled="" class="form-control" ng-model="data.Canvass.canvass_by" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-8">
          <div class="form-group">
            <label> REMARKS <i class="required">*</i></label>
            <textarea type="text" class="form-control" ng-model="data.Canvass.remarks" data-validation-engine="validate[required]"></textarea>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th class="w30px">
                  <input icheck type="checkbox" ng-disabled = "countchecked <= 0" ng-init="selectAll = false" ng-model="selectAllItem" ng-change="selectallitems()">
                </th>   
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
              <tr ng-repeat="sub in data.CanvassSub">
                <td>
                  <input icheck type="checkbox" ng-init="sub.selected = false" ng-model="sub.selected" ng-change = "compute()">
                </td> 
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ sub.item_no }}</td>
                <td class="text-left uppercase">{{ sub.item_name }}</td>
                <td class="text-left uppercase">{{ sub.description }}</td>
                <td class="text-center uppercase">{{ sub.um }}</td>
                <td class="text-center">{{ sub.qty }}</td>
                <td class="text-right">
                  <input type="text" class="form-control text-right" decimal = "true" ng-disabled = "!sub.selected" ng-model="sub.item_price" ng-change = "compute()">
                </td>
                <td class="text-right">{{ sub.total_price | number : 2 }}</td>
              </tr>
              <tr ng-if="data.CanvassSub == ''">
                <td colspan="9" class="text-center">No data available</td>
              </tr>
              <tr ng-show="data.CanvassSub != ''">
                <th class="text-left" colspan="8">SUB TOTAL</th>
                <th class="text-right">{{ data.Canvass.sub_total_price | number : 2 }}</th>
              </tr>
            </tbody>          
          </table>
        </div>

      </div><!-- ./row -->
    </form><!-- /form -->
    <div class="clearfix"></div><hr>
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


<style type="text/css">
  


</style>