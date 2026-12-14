<?php if (hasAccess('employee leave credits/view', $currentUser)): ?>

  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW LEAVE CREDITS </div>
    <div class="panel-body">
      <div class="row">
        <div class="col-md-12">
          <table class="table table-striped">
            <tr>
              <th class="text-right" style="width:20%"> CODE : </th>
              <td class="italic">{{ data.LeaveCredit.code }}</td>
            </tr>
            <tr>
              <th class="text-right"> EMPLOYEE NAME : </th>
              <td class="italic">{{ data.LeaveCredit.employee_name }}</td>
            </tr>
            <tr>
              <th class="text-right"> DATE ADDED : </th>
              <td class="italic">{{ data.LeaveCredit.date }}</td>
            </tr>
            <tr>
              <th class="text-right"> REMARKS : </th>
              <td class="italic">{{ data.LeaveCredit.remarks }}</td>
            </tr>
          </table>
        </div>
        <div class="clearfix"></div>
        <hr>
        <h3 class="table-top-title"> LEAVE CREDIT BUILD-UP </h3>
        <div class="col-md-12" style="margin-bottom:15px;">
          </div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th style="width: 15px;">#</th>
                <th class="text-center"> TYPE OF LEAVE </th>
                <th class="text-center"> NO. OF LEAVE </th>
                <th class="text-center"> BALANCE </th>
                <th class="text-center"> DATE </th>
                <th class="text-center"> NOTE </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.LeaveCreditType">
                <td style="width: 15px;"> {{ $index + 1 }} </td>
                <td class="text-left uppercase">{{ sub.leave_type }}</td>
                <td class="text-center">{{ sub.no_of_leave }}</td>
                <td class="text-center">{{ sub.balance }}</td>
                <td class="text-center">{{ sub.date }}</td>
                <td class="text-left uppercase">{{ sub.note }}</td>
              </tr>
              <tr ng-if="data.LeaveCreditType == ''">
                <td class="text-center" colspan="5">No data available.</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="clearfix"></div>
        <hr>
        <h3 class="table-top-title"> APPROVED LEAVE APPLICATIONS </h3>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped table-hover">
            <tbody>
              <tr ng-repeat="sub in data.LeaveApplication">
                <td style="width: 15px;"> {{ $index + 1 }} </td>
                <td class="text-left uppercase">{{ sub.reason }}</td>
                <td class="text-center">{{ sub.date_filed }}</td>
                <td class="text-center">{{ sub.date_from }}</td>
                <td class="text-center">{{ sub.date_to }}</td>
                <td class="text-center">{{ sub.no_of_days }}</td>
              </tr>
              <tr ng-if="data.LeaveApplication == ''">
                <td class="text-center" colspan="6">No data available.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="clearfix"></div>
        <hr>
        <h3 class="table-top-title"> INDEX CARD </h3>
        <div class="col-md-12" ng-init="showCreditForm = false">
          <!-- Debug: log computations to browser console for troubleshooting -->
          <!-- <div ng-init="data.LeaveCreditComputation && window.console && console.log('LeaveCreditComputation', data.LeaveCreditComputation)"></div>
          <div ng-if="data.LeaveCreditComputation">
            <pre style="background:#f8f8f8;padding:8px;border:1px solid #ddd;">{{ data.LeaveCreditComputation | json }}</pre>
          </div>
          <div ng-if="data.LeaveCreditComputationFlat">
            <pre style="background:#f8f8f8;padding:8px;border:1px solid #ddd;">{{ data.LeaveCreditComputationFlat | json }}</pre>
          </div> -->
          <?php if (hasAccess('employee leave credits/print index card', $currentUser)): ?>
            <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.LeaveCredit.id)"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?>
          <button type="button" class="btn btn-success btn-sm btn-min" ng-click="showCreditForm = !showCreditForm">
            <i class="fa fa-plus"></i> {{ showCreditForm ? 'CANCEL' : 'ADD CREDIT' }}
          </button>
        </div>
        <div class="clearfix"></div>
        <hr>
        <div ng-show="showCreditForm">
          <div class="modal-overlay">
            <div class="modal-card">
              <button type="button" class="modal-close" ng-click="showCreditForm = false">&times;</button>
              <h4>Add Leave Credit Entry</h4>
              <div class="row">
                <div class="col-md-4">
                  <label class="control-label">Period (Month Year)</label>
                  <input type="text" class="form-control input-sm" ng-model="newComputation.period" placeholder="June 2026" />
                </div>
                <!-- <div class="col-md-4">
                  <label class="control-label">Payroll Code</label>
                  <input type="text" class="form-control input-sm" ng-model="newComputation.period" placeholder="June 2026" />
                </div> -->
                <div class="col-md-4">
                  <label class="control-label">Particulars</label>
                  <input type="text" class="form-control input-sm" ng-model="newComputation.particulars" placeholder="Particulars" />
                </div>
                <div class="col-md-2">
                  <label class="control-label">VL Earned</label>
                  <input type="number" step="0.001" class="form-control input-sm" ng-model="newComputation.vl_earned" placeholder="0.000" />
                </div>
                <div class="col-md-2">
                  <label class="control-label">SL Earned</label>
                  <input type="number" step="0.001" class="form-control input-sm" ng-model="newComputation.sl_earned" placeholder="0.000" />
                </div>
              </div>
              <div class="row" style="margin-top:16px;">
                <div class="col-md-12 text-right">
                  <button type="button" class="btn btn-success" ng-click="addComputation(); showCreditForm = false;">ADD</button>
                </div>
              </div>
            </div>
          </div>
        </div>
          <div class="row">
            <div class="col-md-2">
              <!-- <label class="control-label">Period</label>
              <input type="text" class="form-control input-sm" ng-model="newComputation.period" placeholder="June 2026" />
            </div>
            <div class="col-md-2">
              <label class="control-label">Particulars</label>
              <input type="text" class="form-control input-sm" ng-model="newComputation.particulars" placeholder="Particulars" />
            </div>
            <div class="col-md-1">
              <label class="control-label">VL Earned</label>
              <input type="number" step="0.001" class="form-control input-sm" ng-model="newComputation.vl_earned" placeholder="0.000" />
            </div>
            <div class="col-md-1">
              <label class="control-label">SL Earned</label>
              <input type="number" step="0.001" class="form-control input-sm" ng-model="newComputation.sl_earned" placeholder="0.000" />
            </div>
            <div class="col-md-2">
              <label class="control-label">Action</label>
              <input type="text" class="form-control input-sm" ng-model="newComputation.action" placeholder="Action taken" />
            </div>
            <div class="col-md-1 text-right" style="padding-top:23px;">
              <button type="button" class="btn btn-success btn-sm" ng-click="addComputation()">
                ADD
              </button> -->
            </div>
          </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-md-12">
          <div class="row" ng-show="data.LeaveCreditComputation">
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <ul class="nav nav-tabs" role="tablist" ng-if="data.LeaveCreditComputation.length > 0">
                <li ng-repeat="sub in data.LeaveCreditComputation" ng-class="{active: currentYear == sub.year}">
                  <a href="javascript:void(0)" role="tab" ng-click="setYear(sub)">{{ sub.year }}</a>
                </li>
              </ul>
              <div class="tab-content">
                <div class="tab-pane active" role="tabpanel" id="{{ currentYear }}">
                  <div class="clearfix"></div>
                  <hr>
                  <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                    <table class="table table-bordered table-striped table-hover">
                      <thead>
                        <tr>
                          <th style="width: 15px;" rowspan="2">#</th>
                          <th class="text-center" rowspan="2"> PERIOD </th>
                          <th class="text-center" rowspan="2"> PAYROLL CODE </th>
                          <th class="text-center" rowspan="2"> PARTICULARS </th>
                          <th class="text-center" colspan="3"> VACATION LEAVE </th>
                          <th class="text-center" colspan="3"> SICK LEAVE </th>
                          <th class="text-center" rowspan="2"> DATE & ACTION<br>TAKEN ON APPLICATION<br>FOR LEAVE </th>
                        </tr>
                        <tr>
                          <th class="text-center">EARNED</th>
                          <th class="text-center">ABS</th>
                          <th class="text-center">BALANCE</th>
                          <th class="text-center">EARNED</th>
                          <th class="text-center">ABS</th>
                          <th class="text-center">BALANCE</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-if="computations.length > 0">
                          <th class="text-center" colspan="2">{{ lcyear.year }}</th>
                          <td class="text-center"></td>
                          <th class="text-left">BALANCE BROUGHT FORWARD</th>
                          <td class="text-center"></td>
                          <td class="text-center"></td>
                          <th class="text-center">{{ lcyear.bf_vl_balance | number : 3 }}</th>
                          <td class="text-center"></td>
                          <td class="text-center"></td>
                          <th class="text-center">{{ lcyear.bf_sl_balance | number : 3 }}</th>
                          <td class="text-left"></td>
                        </tr>
                        <tr ng-repeat="computation in computations">
                          <td style="width: 15px;"> {{ $index + 1 }} </td>
                          <td class="text-left">{{ getPeriodText(computation, $index) }}</td>
                          <td class="text-left">{{ computation.code }}</td>
                          <td class="text-left">{{ computation.particulars }}</td>
                          <td class="text-center">{{ computation.vl_earned == 0 ? '' : (computation.vl_earned | number : 3) }}</td>
                          <td class="text-center">{{ getAbsValue(computation.vl_wp, computation.vl_wop) == 0 ? '' : (('-' + (getAbsValue(computation.vl_wp, computation.vl_wop) | number : 3))) }}</td>
                          <td class="text-center">{{ computation.vl_balance == 0 ? '' : (computation.vl_balance | number : 3) }}</td>
                          <td class="text-center">{{ computation.sl_earned == 0 ? '' : (computation.sl_earned | number : 3) }}</td>
                          <td class="text-center">{{ getAbsValue(computation.sl_wp, computation.sl_wop) == 0 ? '' : (('-' + (getAbsValue(computation.sl_wp, computation.sl_wop) | number : 3))) }}</td>
                          <td class="text-center">{{ computation.sl_balance == 0 ? '' : (computation.sl_balance | number : 3) }}</td>
                          <td class="text-left">
                            <div class="pull-left">{{ computation.action }}</div>
                            <button type="button" class="btn btn-xs btn-danger pull-right" ng-click="removeComputation($index)" title="Remove"><i class="fa fa-trash"></i></button>
                            <div class="clearfix"></div>
                          </td>
                        </tr>
                        <tr ng-if="computations.length > 0">
                          <th class="text-center"></th>
                          <th class="text-center"></th>
                          <th class="text-center"></th>
                          <th class="text-left">BALANCE CARRIED FORWARD</th>
                          <td class="text-center"></td>
                          <td class="text-center"></td>
                          <th class="text-center">{{ lcyear.bc_vl_balance | number : 3 }}</th>
                          <td class="text-center"></td>
                          <td class="text-center"></td>
                          <th class="text-center">{{ lcyear.bc_sl_balance | number : 3 }}</th>
                          <td class="text-left"></td>
                        </tr>
                        <tr ng-if="!computations.length">
                          <td class="text-center" colspan="12">No data available.</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="clearfix"></div>
        <hr>
        <h3 class="table-top-title"> COMPENSATORY TIME OFF </h3>
        <div class="col-md-12">
          <?php if (hasAccess('employee leave credits/print index card', $currentUser)): ?>
            <button type="button" class="btn btn-info btn-sm btn-min" ng-click="printCoc(data.LeaveCredit.id)"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?>
        </div>
        <div class="clearfix"></div>
        <hr>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr>
                <th style="width: 15px;">#</th>
                <th class="text-center"> PERIOD </th>
                <th class="text-center"> EARNED </th>
                <th class="text-center"> USED </th>
                <th class="text-center"> BALANCE </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.LeaveCreditComputationCoc">
                <td style="width: 15px;"> {{ $index + 1 }} </td>
                <td class="text-center">{{ sub.particulars }}</td>
                <td class="text-center">{{ sub.vl_earned | number : 3 }}</td>
                <td class="text-center">{{ sub.vl_wp | number : 3 }}</td>
                <td class="text-center">{{ sub.vl_balance | number : 3 }}</td>
              </tr>
              <tr ng-if="!data.LeaveCreditComputationCoc.length">
                <td class="text-center" colspan="5">No data available.</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="clearfix"></div>
        <hr>
        <div class="col-md-12">
          <div class="pull-right">
            <!-- <button type="button" class="btn btn-primary btn-sm btn-min" ng-show="computations.length > 0" ng-click="saveComputations()"><i class="fa fa-save"></i> SAVE INDEX CARD</button> -->
            <?php if (hasAccess('employee leave credits/edit', $currentUser)): ?>
              <a href="#/leave-credit/edit/{{ data.LeaveCredit.id }}" class="btn btn-primary btn-sm btn-min"><i class="fa fa-pencil"></i> EDIT </a>
            <?php endif ?>
            <?php if (hasAccess('employee leave credits/delete', $currentUser)): ?>
              <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger btn-sm btn-min"><i class="fa fa-trash"></i> DELETE </a>
            <?php endif ?>
          </div>
        </div>
      </div>
    </div>
  </div>

    <style>
    .modal-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.45);
      z-index: 1050;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .modal-card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 20px 80px rgba(0,0,0,0.25);
      max-width: 760px;
      width: 100%;
      padding: 24px;
      position: relative;
    }
    .modal-card h4 {
      margin-top: 0;
      margin-bottom: 16px;
      font-weight: 700;
      letter-spacing: 0.02em;
    }
    .modal-card .form-control {
      border-radius: 4px;
      box-shadow: none;
    }
    .modal-card .modal-close {
      position: absolute;
      right: 16px;
      top: 16px;
      border: none;
      background: transparent;
      font-size: 22px;
      line-height: 1;
      cursor: pointer;
      color: #999;
    }
    .modal-card .modal-close:hover {
      color: #333;
    }
    .modal-footer {
      margin-top: 20px;
      text-align: right;
    }
  </style>
<?php endif ?>