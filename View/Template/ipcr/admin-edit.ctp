<?php if (hasAccess('ipcr/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT IPCR </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> REFERENCE </label>
              <input disabled type="text" class="form-control" ng-model="data.Ipcr.code">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> OFFICE <i class="required">*</i></label>
                <select class="form-control" ng-model="data.Ipcr.office_id" ng-options="opt.id as opt.value for opt in office" ng-change="getOffice(data.Ipcr.office_id)" data-validation-engine="validate[required]">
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
                  <td style="{{ data.Ipcr.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.Ipcr.employee_name }}</td>
                  <td style="{{ data.Ipcr.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.Ipcr.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.Ipcr.employee_name = null; data.Ipcr.employee_id = null;" ng-init="data.Ipcr.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> PERIOD FROM <i class="required">*</i></label>
              <input  type="text" class="form-control datepicker" ng-model="data.Ipcr.date_from" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> PERIOD TO <i class="required">*</i></label>
              <input  type="text" class="form-control datepicker" ng-model="data.Ipcr.date_to" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6" style="margin-bottom: 5px">
            <?php if (hasAccess('ipcr/add core function', $currentUser)): ?>
            <button class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp; ADD CORE FUNCTIONS </button>
            <?php endif ?>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;" rowspan="2"> # </th>
                  <th class="text-center" rowspan="2"> STRATEGIC<br>OBJECTIVE </th>
                  <th class="text-center" rowspan="2"> OUTPUTS/PAP </th>
                  <th class="text-center" rowspan="2"> SUCCESS INDICATOR<br>(Target + Measures) </th>
                  <th class="text-center" rowspan="2"> ACTUAL ACCOMPLISHMENTS </th>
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
                <tr ng-repeat="sub in data.IpcrRecord">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.strategy }}</td>
                  <td>
                    <div ng-repeat="subs in sub.IpcrRecordSub">{{ subs.mfo }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.IpcrRecordSub">{{ subs.target }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.IpcrRecordSub">{{ subs.actual_accomplishment }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.IpcrRecordSub">{{ subs.q2 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.IpcrRecordSub">{{ subs.e2 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.IpcrRecordSub">{{ subs.t3 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.IpcrRecordSub">{{ subs.a2 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.IpcrRecordSub">{{ subs.remarks }}</div>
                  </td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <?php if (hasAccess('ipcr/edit core function', $currentUser)): ?>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index, sub)"><i class="fa fa-edit"></i></a>
                    <?php endif ?>
                    <?php if (hasAccess('ipcr/delete core function', $currentUser)): ?>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                    <?php endif ?>
                  </td>
                </tr>
                <tr ng-if="data.IpcrRecord == ''">
                  <td class="text-center" colspan="11">No data available.</td>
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
                  <th class="text-center" rowspan="2"> STRATEGIC<br>OBJECTIVE </th>
                  <th class="text-center" rowspan="2"> OUTPUTS/PAP </th>
                  <th class="text-center" rowspan="2"> SUCCESS INDICATOR<br>(Target + Measures) </th>
                  <th class="text-center" rowspan="2"> ACTUAL ACCOMPLISHMENTS </th>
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
                <tr ng-repeat="sub in data.IpcrSupport">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.strategy }}</td>
                  <td>
                    <div ng-repeat="subs in sub.IpcrSupportSub">{{ subs.mfo }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.IpcrSupportSub">{{ subs.target }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.IpcrSupportSub">{{ subs.actual_accomplishment }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.IpcrSupportSub">{{ subs.q2 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.IpcrSupportSub">{{ subs.e2 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.IpcrSupportSub">{{ subs.t3 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.IpcrSupportSub">{{ subs.a2 }}</div>
                  </td>
                  <td>
                    <div ng-repeat="subs in sub.IpcrSupportSub">{{ subs.remarks }}</div>
                  </td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editSupport($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeSupport($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.IpcrSupport == ''">
                  <td class="text-center" colspan="11">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.Ipcr.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-8">
            <div class="form-group">
              <label> COMMENTS AND RECOMMENDATION <i class="required">*</i></label>
              <!-- <textarea type="text" class="form-control" ng-model="data.Ipcr.remarks" data-validation-engine="validate[required]"></textarea> -->
              <select class="form-control" ng-model="data.Ipcr.competency_id" ng-options="opt.id as opt.competency for opt in competencies" ng-change="getCompetency(data.Ipcr.competency_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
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
              <label> STRATEGIC OBJECTIVE <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="record.strategy" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <?php if (hasAccess('ipcr/add output', $currentUser)): ?>
            <button class="btn btn-sm btn-primary" ng-click="addSubs()"><i class="fa fa-plus"></i>&nbsp; ADD </button>
            <?php endif ?>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;" rowspan="2"> # </th>
                  <th class="text-center" rowspan="2"> OUTPUTS/PAP </th>
                  <th class="text-center" rowspan="2"> SUCCESS INDICATOR<br>(Target + Measures) </th>
                  <th class="text-center" rowspan="2"> ACTUAL ACCOMPLISHMENTS </th>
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
                <tr ng-repeat="sub in data.IpcrRecordSub">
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
                <tr ng-if="data.IpcrRecordSub == ''">
                  <td class="text-center" colspan="10">No data available.</td>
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
              <label> STRATEGIC OBJECTIVE <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="record.strategy" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <?php if (hasAccess('ipcr/add output', $currentUser)): ?>
            <button class="btn btn-sm btn-primary" ng-click="addSubs()"><i class="fa fa-plus"></i>&nbsp; ADD </button>
            <?php endif ?>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;" rowspan="2"> # </th>
                  <th class="text-center" rowspan="2"> OUTPUTS/PAP </th>
                  <th class="text-center" rowspan="2"> SUCCESS INDICATOR<br>(Target + Measures) </th>
                  <th class="text-center" rowspan="2"> ACTUAL ACCOMPLISHMENTS </th>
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
                <tr ng-repeat="sub in data.IpcrRecordSub">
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
                <tr ng-if="data.IpcrRecordSub == ''">
                  <td class="text-center" colspan="10">No data available.</td>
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
              <label> OUTPUTS/PAP <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.mfo" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUCCESS INDICATOR TARGET + MEASURES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.target" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <!-- <div class="col-md-12">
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
          </div> -->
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
        <h4 class="modal-title"> EDIT </h4>
      </div>
      <div class="modal-body">
        <form id="edit-subs-form">
          <?php if (hasAccess('ipcr/edit output', $currentUser)): ?>
          <div class="col-md-12">
            <div class="form-group">
              <label> OUTPUTS/PAP <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.mfo" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUCCESS INDICATOR TARGET + MEASURES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="subs.target" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <?php endif ?>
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


<!-- SUPPORT FUNCTIONS -->
<div class="modal fade" id="add-support-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD RECORD </h4>
      </div>
      <div class="modal-body">
        <form id="support-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> STRATEGIC OBJECTIVE <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="support.strategy" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addSupportSubs()"><i class="fa fa-plus"></i>&nbsp; ADD </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;" rowspan="2"> # </th>
                  <th class="text-center" rowspan="2"> OUTPUTS/PAP </th>
                  <th class="text-center" rowspan="2"> SUCCESS INDICATOR<br>(Target + Measures) </th>
                  <th class="text-center" rowspan="2"> ACTUAL ACCOMPLISHMENTS </th>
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
                <tr ng-repeat="sub in data.IpcrSupportSub">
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
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editSupportSubs($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeSupportSubs($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.IpcrSupportSub == ''">
                  <td class="text-center" colspan="10">No data available.</td>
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
              <label> STRATEGIC OBJECTIVE <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="support.strategy" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addSupportSubs()"><i class="fa fa-plus"></i>&nbsp; ADD </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;" rowspan="2"> # </th>
                  <th class="text-center" rowspan="2"> OUTPUTS/PAP </th>
                  <th class="text-center" rowspan="2"> SUCCESS INDICATOR<br>(Target + Measures) </th>
                  <th class="text-center" rowspan="2"> ACTUAL ACCOMPLISHMENTS </th>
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
                <tr ng-repeat="sub in data.IpcrSupportSub">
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
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editSupportSubs($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeSupportSubs($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.IpcrSupportSub == ''">
                  <td class="text-center" colspan="10">No data available.</td>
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
              <label> OUTPUTS/PAP <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="supportSubs.mfo" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUCCESS INDICATOR TARGET + MEASURES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="supportSubs.target" data-validation-engine="validate[required]"></textarea>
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
              <label> QUALITY <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="supportSubs.q2" ng-keyup = "ComputeSupport()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> EFFICIENCY <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="supportSubs.e2" ng-keyup = "ComputeSupport()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> TIMELINESS <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="supportSubs.t3" ng-keyup = "ComputeSupport()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> AVERAGE <i class="required">*</i></label>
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
              <label> OUTPUTS/PAP <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="supportSubs.mfo" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUCCESS INDICATOR TARGET + MEASURES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="supportSubs.target" data-validation-engine="validate[required]"></textarea>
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
              <label> QUALITY <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="supportSubs.q2" ng-keyup = "ComputeSupport()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> EFFICIENCY <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="supportSubs.e2" ng-keyup = "ComputeSupport()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> TIMELINESS <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="supportSubs.t3" ng-keyup = "ComputeSupport()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> AVERAGE <i class="required">*</i></label>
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
