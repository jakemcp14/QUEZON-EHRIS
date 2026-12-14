<?php if (hasAccess('opcr/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW OPCR </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> REFERENCE </label>
              <input disabled type="text" class="form-control" ng-model="data.Opcr.code">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> OFFICE <i class="required">*</i></label>
                <select class="form-control" ng-model="data.Opcr.office_id" ng-options="opt.id as opt.value for opt in office" ng-change="getOffice(data.Opcr.office_id)" data-validation-engine="validate[required]">
                <option value=""></option>
                </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
              <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxt" ng-enter="searchEmployee({ search: searchTxt })">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> RATEE <i class="required">*</i></label>
              <table class="table table-bordered">
                <tr>
                  <td style="{{ data.Opcr.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.Opcr.employee_name }}</td>
                  <td style="{{ data.Opcr.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.Opcr.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.Opcr.employee_name = null; data.Opcr.employee_id = null;" ng-init="data.Opcr.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> PERIOD FROM <i class="required">*</i></label>
              <input  type="text" class="form-control datepicker" ng-model="data.Opcr.date_from" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> PERIOD TO <i class="required">*</i></label>
              <input  type="text" class="form-control datepicker" ng-model="data.Opcr.date_to" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp; ADD CORE FUNCTIONS </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;" rowspan="2"> # </th>
                  <th class="text-center" rowspan="2"> ORGANIZATIONAL OUTCOME/PAP </th>
                  <th class="text-center" rowspan="2"> SUCCESS INDICATORS (TARGETS + MEASURES) </th>
                  <th class="text-center" rowspan="2"> ALLOTED BUDGET </th>
                  <th class="text-center" rowspan="2"> DIVISION/INDIVIDUAL </th>
                  <th class="text-center" rowspan="2"> ACTUAL ACCOMPLISHMENTS </th>
                  <th class="text-center" colspan="4"> RATING </th>
                  <th class="text-center" rowspan="2"> REMARKS </th>
                  <th style="width: 100px" rowspan="2"></th>
                </tr>
                <tr class="bg-info">
                  <th class="text-center"> Q </th>
                  <th class="text-center"> E </th>
                  <th class="text-center"> T </th>
                  <th class="text-center"> A </th>
                </tr>
                <tr class="bg-info">
                  <th class="text-center"></th>
                  <th class="text-left" colspan="11"> ORGANIZATIONAL OUTCOME: Collection, access and preservation of library resources increased </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.OpcrRecord">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.mfo }}</td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrRecordSub">{{ subs.target }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrRecordSub">{{ subs.alloted_budget | number : 2 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrRecordSub">{{ subs.division }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrRecordSub">{{ subs.actual_accomplishment }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrRecordSub">{{ subs.q2 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrRecordSub">{{ subs.e2 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrRecordSub">{{ subs.t3 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrRecordSub">{{ subs.a2 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrRecordSub">{{ subs.remarks }}</div>
                  </td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.OpcrRecord == ''">
                  <td class="text-center" colspan="15">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="clearfix"></div><hr>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addSupport()"><i class="fa fa-plus"></i>&nbsp; ADD SUPPORT FUNCTION </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;" rowspan="2"> # </th>
                  <th class="text-center" rowspan="2"> ORGANIZATIONAL OUTCOME/PAP </th>
                  <th class="text-center" rowspan="2"> SUCCESS INDICATORS (TARGETS + MEASURES) </th>
                  <th class="text-center" rowspan="2"> ALLOTED BUDGET </th>
                  <th class="text-center" rowspan="2"> DIVISION/INDIVIDUALS ACCOUNTABLES </th>
                  <th class="text-center" rowspan="2"> ACTUAL ACCOMPLISHMENTS </th>
                  <th class="text-center" colspan="4"> RATING </th>
                  <th class="text-center" rowspan="2"> REMARKS </th>
                  <th style="width: 100px" rowspan="2"></th>
                </tr>
                <tr class="bg-info">
                  <th class="text-center"> Q </th>
                  <th class="text-center"> E </th>
                  <th class="text-center"> T </th>
                  <th class="text-center"> A </th>
                </tr>
                <tr class="bg-info">
                  <th class="text-center"></th>
                  <th class="text-left" colspan="11"> GENERAL ADMINISTRATIVE AND SUPPORT SERVICES </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.OpcrSupport">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.mfo }}</td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrSupportSub">{{ subs.target }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrSupportSub">{{ subs.alloted_budget | number : 2 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrSupportSub">{{ subs.division }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrSupportSub">{{ subs.actual_accomplishment }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrSupportSub">{{ subs.q2 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrSupportSub">{{ subs.e2 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrSupportSub">{{ subs.t3 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrSupportSub">{{ subs.a2 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrSupportSub">{{ subs.remarks }}</div>
                  </td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editSupport($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeSupport($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.OpcrSupport == ''">
                  <td class="text-center" colspan="15">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>


          <div class="clearfix"></div><hr>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addStrategy()"><i class="fa fa-plus"></i>&nbsp; ADD STRATEGY </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;" rowspan="2"> # </th>
                  <th class="text-center" rowspan="2"> KEY STRATEGY </th>
                  <th class="text-center" rowspan="2"> NO. </th>
                  <th class="text-center" rowspan="2"> STRATEGIC OBJECTIVE </th>
                  <th style="width: 100px" rowspan="2"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.OpcrStrategy">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.strategy }}</td>
                  <td>
                    <div ng-repeat="subs in sub.OpcrStrategySub">{{ subs.strategy_no }}</div>
                  </td>
                  <td class="text-left">
                    <div ng-repeat="subs in sub.OpcrStrategySub">{{ subs.objective }}</div>
                  </td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editStrategy($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeStrategy($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.OpcrStrategy == ''">
                  <td class="text-center" colspan="5">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="clearfix"></div><hr>
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.Opcr.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-8">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.Opcr.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </div>
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button type="button" class="btn btn-primary btn-sm btn-block" id = "save" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<?php echo $this->element('modals/employee/searched-employee-modal') ?>

<div class="modal fade" id="add-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD RECORD </h4>
      </div>
      <div class="modal-body">
        <form id="record-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> ORGANIZATIONAL OUTCOME/PAP <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="record.mfo" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addSubs()"><i class="fa fa-plus"></i>&nbsp; ADD </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;" rowspan="2">#</th>
                  <th class="text-center" rowspan="2"> SUCCESS INDICATORS (TARGETS + MEASURES) </th>
                  <th class="text-center" rowspan="2"> ALLOTED BUDGET </th>
                  <th class="text-center" rowspan="2"> DIVISION/INDIVIDUALS ACCOUNTABLES </th>
                  <th class="text-center" rowspan="2"> ACTUAL ACCOMPLISHMENTS </th>
                  <th class="text-center" colspan="4"> RATING </th>
                  <th class="text-center" rowspan="2"> REMARKS </th>
                  <th style="width: 100px" rowspan="2"></th>
                </tr>
                <tr class="bg-info">
                  <th class="text-center"> Q </th>
                  <th class="text-center"> E </th>
                  <th class="text-center"> T </th>
                  <th class="text-center"> A </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.OpcrRecordSub">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.target }}</td>
                  <td class="text-left">{{ sub.alloted_budget | number : 2 }}</td>
                  <td class="text-left">{{ sub.division }}</td>
                  <td class="text-left">{{ sub.actual_accomplishment }}</td>
                  <td class="text-center">{{ sub.q2 }}</td>
                  <td class="text-center">{{ sub.e2 }}</td>
                  <td class="text-center">{{ sub.t3 }}</td>
                  <td class="text-center">{{ sub.a2 }}</td>
                  <td class="text-left">{{ sub.remarks }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editSubs($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeSubs($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.OpcrRecordSub == ''">
                  <td class="text-center" colspan="11">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveRecord(record)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> EDIT RECORD </h4>
      </div>
      <div class="modal-body">
        <form id="edit-record-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> ORGANIZATIONAL OUTCOME/PAP <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="record.mfo" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addSubs()"><i class="fa fa-plus"></i>&nbsp; ADD </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;" rowspan="2">#</th>
                  <th class="text-center" rowspan="2"> SUCCESS INDICATORS (TARGETS + MEASURES) </th>
                  <th class="text-center" rowspan="2"> ALLOTED BUDGET </th>
                  <th class="text-center" rowspan="2"> DIVISION/INDIVIDUALS ACCOUNTABLES </th>
                  <th class="text-center" rowspan="2"> ACTUAL ACCOMPLISHMENTS </th>
                  <th class="text-center" colspan="4"> RATING </th>
                  <th class="text-center" rowspan="2"> REMARKS </th>
                  <th style="width: 100px" rowspan="2"></th>
                </tr>
                <tr class="bg-info">
                  <th class="text-center"> Q </th>
                  <th class="text-center"> E </th>
                  <th class="text-center"> T </th>
                  <th class="text-center"> A </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.OpcrRecordSub">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.target }}</td>
                  <td class="text-left">{{ sub.alloted_budget | number : 2 }}</td>
                  <td class="text-left">{{ sub.division }}</td>
                  <td class="text-left">{{ sub.actual_accomplishment }}</td>
                  <td class="text-center">{{ sub.q2 }}</td>
                  <td class="text-center">{{ sub.e2 }}</td>
                  <td class="text-center">{{ sub.t3 }}</td>
                  <td class="text-center">{{ sub.a2 }}</td>
                  <td class="text-left">{{ sub.remarks }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editSubs($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeSubs($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.OpcrRecordSub == ''">
                  <td class="text-center" colspan="11">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>

        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateRecord(record, data)">SAVE</button>
      </div>
    </div>
  </div>
</div>

<!-- SUBS MODAL ADD -->
<div class="modal fade" id="add-subs-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD </h4>
      </div>
      <div class="modal-body">
        <form id="subs-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> SUCCESS INDICATOR TARGET + MEASURES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.target" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label> ALLOTED BUDGET <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" decimal ng-model="subs.alloted_budget" data-validation-engine="validate[required]">
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label> DIVISION/INDIVIDUALS ACCOUNTABLES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.division" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ACTUAL ACCOMPLISHMENTS <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.actual_accomplishment" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> Q <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="subs.q2" ng-keyup = "Compute()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> E <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="subs.e2" ng-keyup = "Compute()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> T <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="subs.t3" ng-keyup = "Compute()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> A <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="subs.a2" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveSubs(subs)">SAVE</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="edit-subs-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD </h4>
      </div>
      <div class="modal-body">
        <form id="edit-subs-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> SUCCESS INDICATOR TARGET + MEASURES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.target" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label> ALLOTED BUDGET <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" decimal ng-model="subs.alloted_budget" data-validation-engine="validate[required]">
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label> DIVISION/INDIVIDUALS ACCOUNTABLES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.division" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label> ACTUAL ACCOMPLISHMENT <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.actual_accomplishment" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> Q1 <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="subs.q2" ng-keyup = "Compute()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> E2 <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="subs.e2" ng-keyup = "Compute()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> T3 <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="subs.t3" ng-keyup = "Compute()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> A4 <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="subs.a2" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateSubs(subs)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<!-- END SUBS MODAL ADD -->


<!-- SUPPORT FUNCTIONS -->
<div class="modal fade" id="add-support-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD SUPPORT FUNCTION </h4>
      </div>
      <div class="modal-body">
        <form id="support-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> ORGANIZATIONAL OUTCOME/PAP <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="support.mfo" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addSupportSubs()"><i class="fa fa-plus"></i>&nbsp; ADD </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;" rowspan="2">#</th>
                  <th class="text-center" rowspan="2"> SUCCESS INDICATORS (TARGETS + MEASURES) </th>
                  <th class="text-center" rowspan="2"> ALLOTED BUDGET </th>
                  <th class="text-center" rowspan="2"> DIVISION/INDIVIDUALS ACCOUNTABLES </th>
                  <th class="text-center" rowspan="2"> ACTUAL ACCOMPLISHMENTS </th>
                  <th class="text-center" colspan="4"> RATING </th>
                  <th class="text-center" rowspan="2"> REMARKS </th>
                  <th style="width: 100px" rowspan="2"></th>
                </tr>
                <tr class="bg-info">
                  <th class="text-center"> Q </th>
                  <th class="text-center"> E </th>
                  <th class="text-center"> T </th>
                  <th class="text-center"> A </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.OpcrSupportSub">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.target }}</td>
                  <td class="text-left">{{ sub.alloted_budget | number : 2 }}</td>
                  <td class="text-left">{{ sub.division }}</td>
                  <td class="text-left">{{ sub.actual_accomplishment }}</td>
                  <td class="text-center">{{ sub.q2 }}</td>
                  <td class="text-center">{{ sub.e2 }}</td>
                  <td class="text-center">{{ sub.t3 }}</td>
                  <td class="text-center">{{ sub.a2 }}</td>
                  <td class="text-left">{{ sub.remarks }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editSupportSubs($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeSupportSubs($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.OpcrSupportSub == ''">
                  <td class="text-center" colspan="11">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>


        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveSupport(support)">SAVE</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="edit-support-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> EDIT RECORD </h4>
      </div>
      <div class="modal-body">
        <form id="edit-support-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> ORGANIZATIONAL OUTCOME/PAP <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="support.mfo" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 

          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addSupportSubs()"><i class="fa fa-plus"></i>&nbsp; ADD </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;" rowspan="2">#</th>
                  <th class="text-center" rowspan="2"> SUCCESS INDICATORS (TARGETS + MEASURES) </th>
                  <th class="text-center" rowspan="2"> ALLOTED BUDGET </th>
                  <th class="text-center" rowspan="2"> DIVISION/INDIVIDUALS ACCOUNTABLES </th>
                  <th class="text-center" rowspan="2"> ACTUAL ACCOMPLISHMENTS </th>
                  <th class="text-center" colspan="4"> RATING </th>
                  <th class="text-center" rowspan="2"> REMARKS </th>
                  <th style="width: 100px" rowspan="2"></th>
                </tr>
                <tr class="bg-info">
                  <th class="text-center"> Q </th>
                  <th class="text-center"> E </th>
                  <th class="text-center"> T </th>
                  <th class="text-center"> A </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.OpcrSupportSub">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.target }}</td>
                  <td class="text-left">{{ sub.alloted_budget | number : 2 }}</td>
                  <td class="text-left">{{ sub.division }}</td>
                  <td class="text-left">{{ sub.actual_accomplishment }}</td>
                  <td class="text-center">{{ sub.q2 }}</td>
                  <td class="text-center">{{ sub.e2 }}</td>
                  <td class="text-center">{{ sub.t3 }}</td>
                  <td class="text-center">{{ sub.a2 }}</td>
                  <td class="text-left">{{ sub.remarks }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editSupportSubs($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeSupportSubs($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.OpcrSupportSub == ''">
                  <td class="text-center" colspan="11">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>

        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateSupport(support, data)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<!--END SUPPORT FUNCTIONS -->

<!--SUPPORT SUBS MODAL ADD -->
<div class="modal fade" id="add-supportSubs-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD </h4>
      </div>
      <div class="modal-body">
        <form id="supportSubs-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> SUCCESS INDICATOR TARGET + MEASURES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="supportSubs.target" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label> ALLOTED BUDGET <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" decimal ng-model="supportSubs.alloted_budget" data-validation-engine="validate[required]">
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label> DIVISION/INDIVIDUALS ACCOUNTABLES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="supportSubs.division" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ACTUAL ACCOMPLISHMENTS <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="supportSubs.actual_accomplishment" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> Q <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="supportSubs.q2" ng-keyup = "ComputeSupport()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> E <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="supportSubs.e2" ng-keyup = "ComputeSupport()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> T <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="supportSubs.t3" ng-keyup = "ComputeSupport()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> A <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="supportSubs.a2" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="supportSubs.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveSupportSubs(supportSubs)">SAVE</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="edit-supportSubs-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD </h4>
      </div>
      <div class="modal-body">
        <form id="edit-supportSubs-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> SUCCESS INDICATOR TARGET + MEASURES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="supportSubs.target" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label> ALLOTED BUDGET <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" decimal ng-model="supportSubs.alloted_budget" data-validation-engine="validate[required]">
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label> DIVISION/INDIVIDUALS ACCOUNTABLES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="supportSubs.division" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label> ACTUAL ACCOMPLISHMENT <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="supportSubs.actual_accomplishment" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> Q1 <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="supportSubs.q2" ng-keyup = "ComputeSupport()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> E2 <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="supportSubs.e2" ng-keyup = "ComputeSupport()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> T3 <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="supportSubs.t3" ng-keyup = "ComputeSupport()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> A4 <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="supportSubs.a2" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="supportSubs.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateSupportSubs(supportSubs)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<!-- END SUBS MODAL ADD -->

<!-- STRATEGY -->
<!-- STRATEGY -->
<div class="modal fade" id="add-strategy-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD RECORD </h4>
      </div>
      <div class="modal-body">
        <form id="strategy-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> KEY STRATEGY <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="strategy.strategy" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addStrategySubs()"><i class="fa fa-plus"></i>&nbsp; ADD </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;" rowspan="2"> # </th>
                  <th class="text-center" rowspan="2"> NO. </th>
                  <th class="text-center" rowspan="2"> STRATEGIC OBJECTIVE </th>
                  <th style="width: 100px" rowspan="2"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.OpcrStrategySub">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.strategy_no }}</td>
                  <td class="text-left">{{ sub.objective }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editStrategySubs($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeStrategySubs($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.OpcrStrategySub == ''">
                  <td class="text-center" colspan="4">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveStrategy(strategy)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-strategy-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> EDIT RECORD </h4>
      </div>
      <div class="modal-body">
        <form id="edit-strategy-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> KEY STRATEGY <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="strategy.strategy" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addStrategySubs()"><i class="fa fa-plus"></i>&nbsp; ADD </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;" rowspan="2"> # </th>
                  <th class="text-center" rowspan="2"> NO. </th>
                  <th class="text-center" rowspan="2"> STRATEGIC OBJECTIVE </th>
                  <th style="width: 100px" rowspan="2"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.OpcrStrategySub">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.strategy_no }}</td>
                  <td class="text-left">{{ sub.objective }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editStrategySubs($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeStrategySubs($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.OpcrStrategySub == ''">
                  <td class="text-center" colspan="4">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateStrategy(strategy, data)">SAVE</button>
      </div>
    </div>
  </div>
</div>

<!-- SUBS MODAL ADD -->
<div class="modal fade" id="add-strategy-subs-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD </h4>
      </div>
      <div class="modal-body">
        <form id="strategy-subs-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> NO. <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.strategy_no" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> STRATEGIC OBJECTIVE <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.objective" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveStrategySubs(subs)">SAVE</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="edit-strategy-subs-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD </h4>
      </div>
      <div class="modal-body">
        <form id="edit-strategy-subs-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> NO. <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.strategy_no" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> STRATEGIC OBJECTIVE <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.objective" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
      </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateStrategySubs(subs)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<!-- END SUBS MODAL ADD -->
