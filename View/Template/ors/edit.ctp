<?php if (hasAccess('ors/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT ENTRY</div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-4">
            <div class="form-group">
              <label> TYPE OF REMMITANCE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.Ors.type_of_remmitance" data-validation-engine="validate[required]" ng-change = "getPayroll(data.Ors.type_of_remmitance)">
                <option value=""></option>
                <option value="SALARY">SALARY</option>
                <option value="PROMOTION">PROMOTION</option>
                <option value="INCENTIVE">INCENTIVE</option>
                <option value="STEP INCREMENT">STEP INCREMENT</option>
                <option value="MONETIZATION">MONETIZATION</option>
                <option value="ALLOWANCE - PERA">ALLOWANCE - PERA</option>
                <option value="ALLOWANCE - RATA">ALLOWANCE - RATA</option>
                <option value="ALLOWANCE - EXTRAORDINARY">ALLOWANCE - EXTRAORDINARY</option>
              </select>
            </div>
          </div> 
          <div class="col-md-4" ng-show = "data.Ors.type_of_remmitance == 'SALARY'">
            <div class="form-group">
              <label> CUT OFF <i class="required">*</i></label>
              <select class="form-control" ng-model="data.Ors.cutoff" ng-change = "getTotalAmount()" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="FIRST CUT-OFF">FIRST CUT-OFF</option>
                <option value="SECOND CUT-OFF">SECOND CUT-OFF</option>
              </select>
            </div>
          </div> 
          <div class="col-md-4">
            <div class="form-group">
              <label> PAYROLL <i class="required">*</i></label>
              <select class="form-control" ng-model="data.Ors.pay_gen_id" ng-change = "getTotalAmount()" ng-options="opt.id as opt.value for opt in payrollRecords" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> FUND CLUSTER <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Ors.fund_cluster" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-4">
            <div class="form-group">
              <label> DV. NO <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Ors.code" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> ORS/BURS NO. <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Ors.ors_no" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-4">
            <div class="form-group">
              <label> MODE OF PROCUREMENT <i class="required">*</i></label>
              <select class="form-control" ng-model="data.Ors.modeofpayment" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="MDS CHECK">MDS CHECK</option>
                <option value="COMMERCIAL CHECK">COMMERCIAL CHECK</option>
                <option value="ADA">ADA</option>
                <option value="OTHER">OTHER</option>
              </select>
            </div>
          </div> 
          <div class="col-md-4" ng-show = "data.Ors.modeofpayment == 'OTHER'">
            <div class="form-group">
              <label> (PLEASE SPECIFY) <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Ors.mode_of_procurement_other" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-4">
            <div class="form-group">
              <label> PAYEE <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Ors.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> TIN/EMPLOYEE NO. </label>
              <input type="text" class="form-control" ng-model="data.Ors.employee_no">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> ADDRESS </label>
              <input type="text" class="form-control" ng-model="data.Ors.address">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.Ors.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> AMOUNT <i class="required">*</i></label>
              <input ng-disabled = "true" type="text" decimal  class="form-control" n ng-model="data.Ors.amount" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label>PARTICULARS<i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Ors.explanation" data-validation-engine="validate[required]">
            </div>
          </div>
        </div><br>
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" id = "save" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<div class="modal fade" id="new-entry-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">ADD ACCOUNTING ENTRY</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label>Account  <i class="required">*</i></label>
              <select selectize class="uppercase" id="account-id" ng-model="aentry.account_id" ng-options="opt.id as opt.value for opt in accounts">
                <option value="">--Select--</option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label>Debit  <i class="required">*</i></label>
              <input type="text" class="form-control" decimal ng-model="aentry.debit">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label>Credit <i class="required">*</i></label>
              <input type="text" class="form-control" decimal ng-model="aentry.credit">
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="addEntry()"> ADD</button>
        </div> 
      </div>
    </div>
  </div>
</div>

