<?php if (hasAccess('loan management/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW LOAN INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.Loan.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="italic">{{ data.Employee.full_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE GRANTED : </th>
            <td class="italic">{{ data.Loan.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> DUE DATE : </th>
            <td class="italic">{{ data.Loan.due_date }}</td>
          </tr>
          <tr>
            <th class="text-right"> LOAN TYPE : </th>
            <td class="italic">{{ data.LoanType.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> TERMS (MONTHS) : </th>
            <td class="italic">{{ data.Loan.months }}</td>
          </tr>
          <tr>
            <th class="text-right"> LOAN AMOUNT : </th>
            <td class="italic">{{ data.Loan.amount | number : 2 }}</td>
          </tr>
          <tr>
            <th class="text-right"> DEDUCTION(FIRST PERIOD) : </th>
            <td class="italic">{{ data.Loan.deduct | number : 2 }}</td>
          </tr>
          <tr>
            <th class="text-right"> DEDUCTION(SECOND PERIOD) : </th>
            <td class="italic">{{ data.Loan.deduct_two | number : 2 }}</td>
          </tr>
          <tr>
            <th class="text-right"> BALANCE : </th>
            <td class="italic">{{ data.Loan.balance | number : 2 }}</td>
          </tr>
          <tr>
            <th class="text-right"> ON HOLD : </th>
            <td class="uppercase italic">
              <span class="label label-danger" ng-if="data.Loan.hold">YES</span>
              <span class="label label-primary" ng-if="!data.Loan.hold">NO</span>
            </td>
          </tr>
          <tr>
            <th class="text-right"> LOAN CLOSED : </th>
            <td class="uppercase italic">
              <span class="label label-danger" ng-if="data.Loan.closed">YES</span>
              <span class="label label-primary" ng-if="!data.Loan.closed">NO</span>
            </td>
          </tr>
        </table>
      </div>      
      <div class="clearfix"></div><hr>
      <div class="col-md-6" style="margin-bottom: 5px">
        <?php if (hasAccess('loan management/add payment', $currentUser)): ?>
        <button class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp;ADD PAYMENT</button>
        <?php endif ?>
      </div>
      <div class="col-md-12">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th class="bg-info" colspan="6"> PAYMENT RECORDS</th>
            </tr>
            <tr>
              <th class="w30px">#</th>
              <th class="text-center"> POSTED DATE </th>
              <th class="text-center"> REFERENCE </th>
              <th class="text-center"> AMOUNT PAID </th>
              <th style="width: 100px"></th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in data.LoanPayment">
              <td class="w30px">{{ $index + 1 }}</td>
              <td class="text-center">{{ data.date_paid }}</td>
              <td class="text-center uppercase">{{ data.reference }}</td>
              <td class="text-right">{{ data.payAmount | number : 2}}</td>
              <td class="w90px text-center">
                <div class="btn-group btn-group-xs"></div>
                <?php if (hasAccess('loan management/add payment', $currentUser)): ?>
                <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-disabled = "data.payroll_record_id != null" ng-click="editRecord($index, data)"><i class="fa fa-edit"></i></a>
                <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-disabled = "data.payroll_record_id != null" ng-click="removeRecord(data)"><i class="fa fa-trash"></i></a>
                <?php endif ?>
              </td>
            </tr>  
            <tr ng-if = "data.LoanPayment == ''">
              <td class="text-center" colspan="5"> No data available </td>
            </tr> 
            <tr ng-if = "data.LoanPayment != ''">
              <th class="text-right" colspan="3">TOTAL </th>
              <th class="text-right">{{ data.Loan.totalPaid | number: 2 }}</th>
              <td></td>
            </tr> 
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>     
      <div class="col-md-12">
        <div class="pull-right"> 
          <?php if (hasAccess('loan management/hold', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="hold(data)" ng-disabled = "data.Loan.hold || data.Loan.closed" class="btn btn-success btn-sm btn-min" ><i class="fa fa-ban"></i> HOLD </a>
          <?php endif ?>
          <?php if (hasAccess('loan management/close', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="closed(data)" ng-disabled = "data.Loan.closed" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-times"></i> CLOSE </a>
          <?php endif ?>
          <?php if (hasAccess('loan management/edit', $currentUser)): ?>
          <a href="#/loan/edit/{{ data.Loan.id }}" class="btn btn-primary btn-sm btn-min"><i class="fa fa-pencil"></i> EDIT </a>
          <?php endif ?>
          <?php if (hasAccess('loan management/delete', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-trash"></i> DELETE </a>
          <?php endif ?>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="add-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD PAYMENT INFORMATION </h4>
      </div>
      <div class="modal-body">
        <form id="record_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="record.date_paid" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> REFERENCE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.reference" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> AMOUNT PAID <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal = "true" ng-model="record.payAmount" data-validation-engine="validate[required]">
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
        <h4 class="modal-title uppercase"> UPDATE PAYMENT INFORMATION </h4>
      </div>
      <div class="modal-body">
        <form id="edit_record_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="record.date_paid" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> REFERENCE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.reference" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> AMOUNT PAID <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal = "true" ng-model="record.payAmount" data-validation-engine="validate[required]">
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
<?php endif ?>
