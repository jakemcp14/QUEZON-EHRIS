<?php if (hasAccess('bir computation/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> UPDATE BIR COMPUTATION </div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-12">
          <div class="form-group">
            <label> PAY TYPE <i class="required">*</i></label>
            <select class="form-control" ng-model="data.Tax.type">
              <option value=""></option>
              <option value="DAILY">DAILY</option>
              <option value="WEEKLY">WEEKLY</option>
              <option value="SEMI-MONTHLY">SEMI-MONTHLY</option>
              <option value="MONTHLY">MONTHLY</option>
            </select>
          </div>
        </div>
        <div class="clearfix"></div><hr>

        <div class="col-md-6" style="margin-bottom: 5px">
          <button type="button" class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp; ADD RECORD </button>
        </div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th style="width: 15px;">#</th>
                <th class="text-center"> COMPENSATION RANGE </th>
                <th class="text-center"> PRESCRIBED WITHHOLDING TAX </th>
                <th style="width: 100px"></th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.TaxSub">
                <td style="width: 15px;"> {{ $index + 1 }} </td>
                <td class="text-left">{{ sub.range_from | number : 2 }} - {{ sub.range_to | number : 2  }}</td>
                <td class="text-left">{{ sub.tax | number : 2 }}<br>{{ sub.description }}</td>
                <td class="w90px text-center">
                  <div class="btn-group btn-group-xs"></div>
                  <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index, sub)"><i class="fa fa-edit"></i></a>
                  <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                </td>
              </tr>
              <tr ng-if="data.TaxSub == ''">
                <td class="text-center" colspan="4">No data available.</td>
              </tr>
            </tbody>
          </table>
        </div>

      </div>
    </form> 

    <div class="row">
      <div class="pull-right" style="margin-right:  15px;">
  
        <button class="btn btn-primary btn-sm btn-min" id="save" ng-click="save()">SAVE</button>
 
      </div>
    </div>
  </div>
</div>
<?php endif ?>

<div class="modal fade" id="add-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD RECORD </h4>
      </div>
      <div class="modal-body">
        <form id="record_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> SALARY RANGE (FROM) <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal = "true" ng-model="record.range_from" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SALARY RANGE (TO) <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal = "true" ng-model="record.range_to" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> TAX <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal = "true" ng-model="record.tax" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ADDITION (PERCENT) <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal = "true" ng-model="record.percent" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveRecord(record)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>  

<div class="modal fade" id="edit-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> UPDATE RECORD </h4>
      </div>
      <div class="modal-body">
        <form id="edit_record_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> SALARY RANGE (FROM) <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal = "true" ng-model="record.range_from" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SALARY RANGE (TO) <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal = "true" ng-model="record.range_to" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> TAX <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal = "true" ng-model="record.tax" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ADDITION (PERCENT) <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal = "true" ng-model="record.percent" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateRecord(record)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div> 

