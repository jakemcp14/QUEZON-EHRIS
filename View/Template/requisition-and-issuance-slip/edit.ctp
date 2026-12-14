<?php if (hasAccess('requisition and issuance slip/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ADD REQUISITION AND ISSUANCE SLIP </div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-4">
          <div class="form-group">
            <label> RIS NO. <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.RequisitionAndIssuanceSlip.mif_no" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> AIR NO. <i class="required">*</i></label>
            <select class="form-control" ng-options="opt.id as opt.value for opt in rr"  ng-model="data.RequisitionAndIssuanceSlip.rr_id" ng-change="getAirData(data.RequisitionAndIssuanceSlip.rr_id)" data-validation-engine="validate[required]">
              <option></option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> FUND CLUSTER <i class="required">*</i></label>
           <select class="form-control uppercase" ng-model="data.RequisitionAndIssuanceSlip.cluster_id" disabled="" ng-change = "getCluster(data.RequisitionAndIssuanceSlip.cluster_id)" ng-options="opt.id as opt.value for opt in clusters" data-validation-engine="validate[required]">
              <option value=""></option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> DIVISION <i class="required">*</i></label>
             <select class="form-control uppercase" ng-model="data.RequisitionAndIssuanceSlip.division" disabled="" ng-change = "filterFpp(data.RequisitionAndIssuanceSlip.division)" ng-options="opt.id as opt.value for opt in departments" data-validation-engine="validate[required]">
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> OFFICE <i class="required">*</i></label>
            <select class="form-control uppercase" disabled="" ng-model="data.RequisitionAndIssuanceSlip.office_id" ng-options="opt.id as opt.value for opt in offices" data-validation-engine="validate[required]">
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> DATE <i class="required">*</i></label>
            <input type="text" class="form-control datepicker" ng-model="data.RequisitionAndIssuanceSlip.date" data-validation-engine="validate[required]">
          </div>
        </div> 
        <div class="col-md-4">
          <div class="form-group">
            <label> REQUESTED BY <i class="required">*</i></label>
            <input type="text" class="form-control" disabled="" ng-model="data.RequisitionAndIssuanceSlip.requested_by" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> ISSUED BY <i class="required">*</i></label>
            <input type="text" autocomplete="off" class="form-control" ng-model="data.RequisitionAndIssuanceSlip.issued_by" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> RECEIVED BY <i class="required">*</i></label>
            <input type="text" autocomplete="off" class="form-control" ng-model="data.RequisitionAndIssuanceSlip.received_by" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th class="w30px text-center" rowspan="2">#</th>
                <th class="text-center" colspan="4">REQUISITION</th>
                <th class="text-center" colspan="2">ISSUANCE</th>
              </tr>
              <tr class="bg-info">
                <th class="text-center">STOCK NO.</th>
                <th class="text-center">UNIT</th>
                <th class="text-center">DESCRIPTION</th>
                <th class="text-center">QUANTITY</th>
                <th class="w40px text-center">QUANTITY</th>
                <th class="text-center">REMARKS</th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="pr in data.RequisitionAndIssuanceSlipSub">
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ pr.item_no}}</td>
                <td class="uppercase text-left">{{ pr.um }}</td>
                <td class="uppercase text-left">{{ pr.item_name }} - {{ pr.description }}</td>
                <td class="uppercase text-center">{{ pr.qty }}</td>
                <td class="uppercase text-center"><input type="text" class="form-control" decimalqty = "true" ng-model="pr.issue_qty"></td>
                <td class="uppercase text-center"><input type="text" class="form-control" ng-model="pr.issue_remarks"></td>
              </tr>
            </tbody>
            <tbody ng-if="data.RequisitionAndIssuanceSlipSub == ''">
              <td colspan="9" class="text-center">No data available</td>
            </tbody>        
          </table>
        </div>
        
        
      </div><!-- ./row -->
    </form><!-- /form -->
    
    <div class="clearfix"></div>
    <hr>

    <div class="row">
      <?php if (hasAccess('property - acceptance and inspection report/add', $currentUser)): ?>
      <div class="col-md-2 pull-right">
        <button class="btn btn-primary btn-sm btn-block" id="save" ng-click="save()">SAVE</button>
        <br/>
      </div>
      <?php endif ?>
    </div>
  </div>
</div>
<?php endif ?>