<?php if (hasAccess('performance monitoring/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ADD PERFORMANCE MONITORING AND COACHING </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> REFERENCE </label>
              <input disabled type="text" class="form-control" ng-model="data.PerformanceMonitoring.reference">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> OFFICE/DIVISION <i class="required">*</i></label>
                <select class="form-control" ng-model="data.PerformanceMonitoring.office_id" ng-options="opt.id as opt.value for opt in office" data-validation-engine="validate[required]">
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
              <label> EMPLOYEE <i class="required">*</i></label>
              <table class="table table-bordered">
                <tr>
                  <td style="{{ data.PerformanceMonitoring.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.PerformanceMonitoring.employee_name }}</td>
                  <td style="{{ data.PerformanceMonitoring.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.PerformanceMonitoring.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.PerformanceMonitoring.employee_name = null; data.PerformanceMonitoring.employee_id = null;" ng-init="data.PerformanceMonitoring.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="data.PerformanceMonitoring.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> NUMBER OF PARTICIPATING STAFF <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.PerformanceMonitoring.no_participating_staff" data-validation-engine="validate[required]">
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="form-group">
              <label> QUARTER <i class="required">*</i></label>
              <select class="form-control" ng-model="data.PerformanceMonitoring.quarter" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="First">First</option>
                <option value="Second">Second</option>
                <option value="Third">Third</option>
                <option value="Fourth">Fourth</option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> L&D EVALUATIONS <i class="required">*</i></label>
                <select class="form-control" ng-model="data.PerformanceMonitoring.ldr_evaluation_id" ng-options="opt.id as opt.value for opt in ldr_evaluations" ng-change="getLdr(data.PerformanceMonitoring.ldr_evaluation_id)" data-validation-engine="validate[required]">
                <option value=""></option>
                </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="data.PerformanceMonitoring.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <table class="table table-bordered center">
              <tr>
                <th colspan="6"> Coaching Approach and Methodology </th>
              </tr>
              <tr>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.method_meeting"></td>
                <td style="width: 30%" class="text-left"> Meeting (Group) </td>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.method_workshop"></td>
                <td style="width: 30%" class="text-left"> Workshop </td>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-change="method_others_change()" ng-model="data.PerformanceMonitoring.method_others"></td>
                <td style="width: 34%" class="text-left"> Others </td>
              </tr>
              <tr>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.method_one_on_one"></td>
                <td style="width: 30%" class="text-left"> One-on-One </td>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.method_case"></td>
                <td style="width: 30%" class="text-left"> Case Scenario </td>
                <td style="width: 30%" class="text-left" colspan="2" rowspan="2">
                  <input type="text" class="form-control" ng-disabled ="!data.PerformanceMonitoring.method_others" autocomplete="off" ng-model="data.PerformanceMonitoring.method_others_specify">
                </td>
              </tr>
              <tr>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.method_lecture"></td>
                <td style="width: 30%" class="text-left"> Lecture </td>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.method_demonstration"></td>
                <td style="width: 30%" class="text-left"> Demonstration (onsite & offsite) </td>
              </tr>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <h3 class="table-top-title"> PROGRESS TO DATE </h3>
          <div class="clearfix"></div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp;ADD RECORD</button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> DATE </th>
                  <th class="text-center"> CRITICAL INCIDENCE<br>DESCRIPTION </th>
                  <th class="text-center"> OUTPUT </th>
                  <th class="text-center"> IMPACT ON JOB/<br>ACTION PLAN </th>
                  <th class="text-center"> SIGNATURE<br>(RATER/RATEE) </th>
                  <th style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.PerformanceMonitoringSub">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-center">{{ sub.date }}</td>
                  <td class="text-left uppercase">{{ sub.incidence }}</td>
                  <td class="text-left uppercase">{{ sub.output }}</td>
                  <td class="text-left uppercase">{{ sub.impact }}</td>
                  <td></td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.PerformanceMonitoringSub == ''">
                  <td class="text-center" colspan="7">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <table class="table table-bordered center">
              <tr>
                <th colspan="6"> RECOMMENDATIONS </th>
              </tr>
              <tr>
                <th colspan="2" class="text-center"> Areas for Improvement </th>
                <th colspan="2" style="width: 30%" class="text-center"> Type of Intervention </th>
                <th colspan="2" style="width: 34%" class="text-center"> Area for Recognition </th>
              </tr>
              <tr>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-change="recommend_behavior_change()" ng-model="data.PerformanceMonitoring.recommend_behavior"></td>
                <td style="width: 30%" class="text-left"> Behavior (please specify) </td>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.recommend_couching"></td>
                <td style="width: 30%" class="text-left"> Coaching </td>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.recommend_promotion"></td>
                <td style="width: 31%" class="text-left"> For Promotion </td>
              </tr>
              <tr>
                <td class="text-left" colspan="2">
                  <input type="text" class="form-control" ng-disabled ="!data.PerformanceMonitoring.recommend_behavior" autocomplete="off" ng-model="data.PerformanceMonitoring.recommend_behavior_specify">
                </td>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.recommend_job"></td>
                <td style="width: 30%" class="text-left"> Job Rotation </td>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.recommend_step"></td>
                <td style="width: 31%" class="text-left"> Step Increment </td>
              </tr>
              <tr>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-change="recommend_technical_change()" ng-model="data.PerformanceMonitoring.recommend_technical"></td>
                <td style="width: 30%" class="text-left"> Technical (please specify) </td>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.recommend_reassign"></td>
                <td style="width: 30%" class="text-left"> Reassignment </td>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.recommend_incentive"></td>
                <td style="width: 31%" class="text-left"> Incentive </td>
              </tr>
              <tr>
                <td class="text-left" colspan="2">
                  <input type="text" class="form-control" ng-disabled ="!data.PerformanceMonitoring.recommend_technical" autocomplete="off" ng-model="data.PerformanceMonitoring.recommend_technical_specify">
                </td>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.recommend_training"></td>
                <td style="width: 30%" class="text-left"> Training </td>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.recommend_cto"></td>
                <td style="width: 31%" class="text-left"> CTO </td>
              </tr>
              <tr>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-change="recommend_professional_change()" ng-model="data.PerformanceMonitoring.recommend_professional"></td>
                <td style="width: 30%" class="text-left"> Professional (please specify) </td>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.recommend_designation"></td>
                <td style="width: 30%" class="text-left"> Designation </td>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-change="recommend_area_others_change()" ng-model="data.PerformanceMonitoring.recommend_area_others"></td>
                <td style="width: 31%" class="text-left"> Others (Please specify) </td>
              </tr>
              <tr>
                <td class="text-left" colspan="2">
                  <input type="text" class="form-control" ng-disabled ="!data.PerformanceMonitoring.recommend_professional" autocomplete="off" ng-model="data.PerformanceMonitoring.recommend_professional_specify">
                </td>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-change="recommend_others_change()" ng-model="data.PerformanceMonitoring.recommend_others"></td>
                <td style="width: 30%" class="text-left"> Others (Please specify) </td>
                <td class="text-left" colspan="2">
                  <input type="text" class="form-control" ng-disabled ="!data.PerformanceMonitoring.recommend_area_others" autocomplete="off" ng-model="data.PerformanceMonitoring.recommend_area_others_specify">
                </td>
              </tr>
              <tr>
                <td style="width: 3%"><input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-change="recommend_imp_others_change()" ng-model="data.PerformanceMonitoring.recommend_imp_others"></td>
                <td style="width: 30%" class="text-left"> Others {please specify) </td>
                <td class="text-left" colspan="2">
                  <input type="text" class="form-control" ng-disabled ="!data.PerformanceMonitoring.recommend_others" autocomplete="off" ng-model="data.PerformanceMonitoring.recommend_others_specify">
                </td>
              </tr>
              <tr>
                <td class="text-left" colspan="2">
                  <input type="text" class="form-control" ng-disabled ="!data.PerformanceMonitoring.recommend_imp_others" autocomplete="off" ng-model="data.PerformanceMonitoring.recommend_imp_others_specify">
                </td>
                <td colspan="4"></td>
              </tr>
            </table>
          </div>

        </div>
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
<?php echo $this->element('modals/employee/searched-employee-modal') ?>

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
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="record.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> CRITICAL INCIDENCE DESCRIPTION <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.incidence" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> OUTPUT <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.output" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> IMPACT ON JOB/ACTION PLAN <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.impact" data-validation-engine="validate[required]"></textarea>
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
        <h4 class="modal-title uppercase"> UPDATE ALLOWANCE </h4>
      </div>
      <div class="modal-body">
        <form id="edit_record_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="record.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> CRITICAL INCIDENCE DESCRIPTION <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.incidence" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> OUTPUT <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.output" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> IMPACT ON JOB/ACTION PLAN <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.impact" data-validation-engine="validate[required]"></textarea>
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