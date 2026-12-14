<?php if (hasAccess('dpcr/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT DPCR </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> REFERENCE </label>
              <input disabled type="text" class="form-control" ng-model="data.Dpcr.code">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DIVISION <i class="required">*</i></label>
                <select class="form-control" ng-model="data.Dpcr.office_id" ng-options="opt.id as opt.value for opt in office" ng-change="getOffice(data.Dpcr.office_id)" data-validation-engine="validate[required]">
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
                  <td style="{{ data.Dpcr.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.Dpcr.employee_name }}</td>
                  <td style="{{ data.Dpcr.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.Dpcr.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.Dpcr.employee_name = null; data.Dpcr.employee_id = null;" ng-init="data.Dpcr.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> PERIOD FROM <i class="required">*</i></label>
              <input  type="text" class="form-control datepicker" ng-model="data.Dpcr.date_from" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> PERIOD TO <i class="required">*</i></label>
              <input  type="text" class="form-control datepicker" ng-model="data.Dpcr.date_to" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addStrategy()"><i class="fa fa-plus"></i>&nbsp; ADD STRATEGIC OBJECTIVE </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;" rowspan="2"> # </th>
                  <th class="text-center" rowspan="2"> STRATEGIC<br>OBJECTIVE </th>
                  <th class="text-center" rowspan="2"> OUTCOME/PAP </th>
                  <th class="text-center" rowspan="2"> SUCCESS INDICATORS<br>(TARGETS + MEASURES) </th>
                  <th class="text-center" rowspan="2"> ACTUAL<br>ACCOMPLISHMENTS </th>
                  <th class="text-center" colspan="4"> RATING </th>
                  <th class="text-center" rowspan="2"> REMARKS </th>
                  <th style="width: 100px" rowspan="2"></th>
                </tr>
                <tr class="bg-info">
                  <th class="text-center"> QUALITY </th>
                  <th class="text-center"> EFFICIENCY </th>
                  <th class="text-center"> TIMELINESS </th>
                  <th class="text-center"> AVERAGE </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.DpcrStrategy">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.strategy }}</td>
                  <td>
                    <div ng-repeat="subs in sub.DpcrStrategySub">{{ subs.mfo }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.DpcrStrategySub">{{ subs.target }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.DpcrStrategySub">{{ subs.actual_accomplishment }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.DpcrStrategySub">{{ subs.q2 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.DpcrStrategySub">{{ subs.e2 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.DpcrStrategySub">{{ subs.t3 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.DpcrStrategySub">{{ subs.a2 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.DpcrStrategySub">{{ subs.remarks }}</div>
                  </td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editStrategy($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeStrategy($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.DpcrStrategy == ''">
                  <td class="text-center" colspan="11">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="clearfix"></div><hr>
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.Dpcr.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-8">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.Dpcr.remarks" data-validation-engine="validate[required]"></textarea>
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
              <label> STRATEGIC OBJECTIVE <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="strategy.strategy" data-validation-engine="validate[required]"></textarea>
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
                  <th class="text-center" rowspan="2"> OUTCOME/PAP </th>
                  <th class="text-center" rowspan="2"> SUCCESS INDICATORS<br>(TARGETS + MEASURES) </th>
                  <th class="text-center" rowspan="2"> ACTUAL<br>ACCOMPLISHMENTS </th>
                  <th class="text-center" colspan="4"> RATING </th>
                  <th class="text-center" rowspan="2"> REMARKS </th>
                  <th s rowspan="2"></th>
                </tr>
                <tr class="bg-info">
                  <th class="text-center"> QUALITY </th>
                  <th class="text-center"> EFFICIENCY </th>
                  <th class="text-center"> TIMELINESS </th>
                  <th class="text-center"> AVERAGE </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.DpcrStrategySub">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.mfo }}</td>
                  <td class="text-left">{{ sub.target }}</td>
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
                <tr ng-if="data.DpcrStrategySub == ''">
                  <td class="text-center" colspan="11">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveRecord(strategy)">SAVE</button>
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
              <label> ORGANIZATIONAL OUTCOME/PAP <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="strategy.strategy" data-validation-engine="validate[required]"></textarea>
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
                  <th class="text-center" rowspan="2"> OUTCOME/PAP </th>
                  <th class="text-center" rowspan="2"> SUCCESS INDICATORS<br>(TARGETS + MEASURES) </th>
                  <th class="text-center" rowspan="2"> ACTUAL<br>ACCOMPLISHMENTS </th>
                  <th class="text-center" colspan="4"> RATING </th>
                  <th class="text-center" rowspan="2"> REMARKS </th>
                  <th s rowspan="2"></th>
                </tr>
                <tr class="bg-info">
                  <th class="text-center"> QUALITY </th>
                  <th class="text-center"> EFFICIENCY </th>
                  <th class="text-center"> TIMELINESS </th>
                  <th class="text-center"> AVERAGE </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.DpcrStrategySub">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.mfo }}</td>
                  <td class="text-left">{{ sub.target }}</td>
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
                <tr ng-if="data.DpcrStrategySub == ''">
                  <td class="text-center" colspan="11">No data available.</td>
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
              <label> OUTCOME/PAP <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.mfo" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUCCESS INDICATOR (TARGET + MEASURES) <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.target" data-validation-engine="validate[required]"></textarea>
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
              <label> QUALITY <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="subs.q2" ng-keyup = "Compute()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> EFFICIENCY <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="subs.e2" ng-keyup = "Compute()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> TIMELINESS <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="subs.t3" ng-keyup = "Compute()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> AVERAGE <i class="required">*</i></label>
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
              <label> OUTCOME/PAP <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.mfo" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUCCESS INDICATOR (TARGET + MEASURES) <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.target" data-validation-engine="validate[required]"></textarea>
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
              <label> QUALITY <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="subs.q2" ng-keyup = "Compute()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> EFFICIENCY <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="subs.e2" ng-keyup = "Compute()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> TIMELINESS <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="subs.t3" ng-keyup = "Compute()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> AVERAGE <i class="required">*</i></label>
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
