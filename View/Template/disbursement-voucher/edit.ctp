<?php if (hasAccess('disbursement voucher/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT ENTRY</div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-4">
            <div class="form-group">
              <label> TYPE OF REMMITANCE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.AccountingEntry.type_of_remmitance" data-validation-engine="validate[required]" ng-change = "getPayroll(data.AccountingEntry.type_of_remmitance)">
                <option value=""></option>
                <option value="SALARY">SALARY</option>
                <option value="ESL">ESL</option>
                <option value="PROMOTION">PROMOTION</option>
                <option value="INCENTIVE">INCENTIVE</option>
                <option value="STEP INCREMENT">STEP INCREMENT</option>
                <option value="MONETIZATION">MONETIZATION</option>
                <option value="ALLOWANCE - PERA">ALLOWANCE - PERA</option>
                <option value="ALLOWANCE - RATA">ALLOWANCE - RATA</option>
                <option value="ALLOWANCE - EXTRAORDINARY">ALLOWANCE - EXTRAORDINARY</option>
                <option value="ALLOWANCE - HAZARD">ALLOWANCE - HAZARD</option>
                <option value="ALLOWANCE - CLOTHING">ALLOWANCE - CLOTHING</option>
                <option value="ALLOWANCE - MOBILE LOAD">ALLOWANCE - MOBILE LOAD</option>
                <option value="ALLOWANCE - REPRESENTATION">ALLOWANCE - REPRESENTATION</option>
                <option value="ALLOWANCE - TRANSPORTATION">ALLOWANCE - TRANSPORTATION</option>
                <option value="BONUS - MID-YEAR BONUS">BONUS - MID-YEAR BONUS</option>
                <option value="BONUS - PRODUCTIVITY ENHANCEMENT INCENTIVE">BONUS - PRODUCTIVITY ENHANCEMENT INCENTIVE</option>
                <option value="BONUS - PERFORMANCE BASED BONUS">BONUS - PERFORMANCE BASED BONUS</option>
                <option value="BONUS - ANNIVERSARY BONUS">BONUS - ANNIVERSARY BONUS</option>
                <option value="OVERTIME">OVERTIME</option>
              </select>
            </div>
          </div> 
          <div class="col-md-4">
            <div class="form-group">
              <label> PAYROLL <i class="required">*</i></label>
              <select class="form-control" ng-model="data.AccountingEntry.pay_gen_id" ng-change = "getTotalAmount(data.AccountingEntry.pay_gen_id)" ng-options="opt.id as opt.value for opt in payrollRecords" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <!-- <div class="col-md-4">
            <div class="form-group">
              <label> FUND CLUSTER <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.AccountingEntry.fund_cluster" data-validation-engine="validate[required]">
            </div>
          </div>  -->
          <div class="col-md-4">
            <div class="form-group">
              <label> DV. NO <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.AccountingEntry.code" data-validation-engine="validate[required]">
            </div>
          </div>
          <!-- <div class="col-md-4">
            <div class="form-group">
              <label> ORS/BURS NO. <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.AccountingEntry.ors_no" data-validation-engine="validate[required]">
            </div>
          </div>  -->
          <div class="col-md-4">
            <div class="form-group">
              <label> MODE OF PROCUREMENT <i class="required">*</i></label>
              <select class="form-control" ng-model="data.AccountingEntry.modeofpayment" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="MDS CHECK">MDS CHECK</option>
                <option value="COMMERCIAL CHECK">COMMERCIAL CHECK</option>
                <option value="ADA">ADA</option>
                <option value="OTHER">OTHER</option>
              </select>
            </div>
          </div> 
          <div class="col-md-4" ng-show = "data.AccountingEntry.modeofpayment == 'OTHER'">
            <div class="form-group">
              <label> (PLEASE SPECIFY) <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.AccountingEntry.mode_of_procurement_other" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-4">
            <div class="form-group">
              <label> PAYEE <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.AccountingEntry.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> TIN/EMPLOYEE NO. </label>
              <input type="text" class="form-control" ng-model="data.AccountingEntry.employee_no">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> ADDRESS </label>
              <input type="text" class="form-control" ng-model="data.AccountingEntry.address">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.AccountingEntry.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> AMOUNT <i class="required">*</i></label>
              <input ng-disabled = "true" type="text" decimal  class="form-control" n ng-model="data.AccountingEntry.amount" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label>PARTICULARS<i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.AccountingEntry.explanation" data-validation-engine="validate[required]">
            </div>
          </div>
        </div><br>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <h3 class="table-title" style="margin:0px 0px 15px 0px"><i class="fa fa-dot-circle-o"></i> ACCOUNTING ENTRY </h3>
        </div>
        <div class="col-md-12">
          <table class="table table-bordered table-striped table-hover center vcenter">
            <thead>
              <tr>
                <th class="w30px"> # </th>
                <th> ACCOUNT NAME </th>
                <th class="text-right" style="width:120px"> DEBIT </th>
                <th class="text-right" style="width:120px"> CREDIT </th>
                <th style="width:90px"></th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="account in data.AccountingEntrySub">
                <td>{{ $index + 1 }}</td>
                <td class="text-left uppercase italic">{{ account.name }}</td>
                <td class="text-right">{{ account.debit  | number:2 }}</td>
                <td class="text-right">{{ account.credit | number:2 }}</td>
                <td>
                  <a href="javascript:void(0)" ng-click="removeRow($index,account)" class="btn btn-danger btn-xs no-border-radius"><i class="fa fa-trash"></i></a>
                </td>
              </tr>
              <tr ng-if="data.AccountingEntrySub != ''">
                <td colspan="2"></td>
                <th class="text-right">{{ data.AccountingEntrySub | total:'debit'  | number:2 }}</th>
                <th class="text-right">{{ data.AccountingEntrySub | total:'credit' | number:2 }}</th>
                <td></td>
              </tr>
              <tr ng-if="data.AccountingEntrySub == ''">
                <td colspan="5">No data available.</td>
              </tr>
            </tbody>
          </table>
          <a href="javascript:void(0)" class="btn btn-primary btn-xs btn-min" id="newrow" ng-click="newEntry()"><i class="fa fa-plus"></i> NEW ENTRY </a>
        </div>
      </form>
      <hr>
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

