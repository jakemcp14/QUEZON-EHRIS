<?php if (hasAccess('performance monitoring/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> PERFORMANCE MONITORING AND COACHING REPORT </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> REFERENCE : </th>
            <td class="italic">{{ data.PerformanceMonitoring.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="italic">{{ data.Employee.employeeNumber }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="italic">{{ data.Employee.full_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> L&D EVALUATIONS : </th>
            <td class="italic">{{ data.PerformanceMonitoring.ldr_evaluation }}</td>
          </tr>
          <tr>
            <th class="text-right"> NUMBER OF PARTICIPATING STAFF : </th>
            <td class="italic">{{ data.PerformanceMonitoring.no_participating_staff }}</td>
          </tr>
          <tr>
            <th class="text-right"> QUARTER : </th>
            <td class="italic">{{ data.PerformanceMonitoring.quarter }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.PerformanceMonitoring.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.PerformanceMonitoring.remarks }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>

      <div class="col-md-12">
        <table class="table table-bordered center">
          <tr>
            <th colspan="6"> Coaching Approach and Methodology </th>
          </tr>
          <tr>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.method_meeting"></td>
            <td style="width: 30%" class="text-left"> Meeting (Group) </td>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.method_workshop"></td>
            <td style="width: 30%" class="text-left"> Workshop </td>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-change="method_others_change()" ng-model="data.PerformanceMonitoring.method_others"></td>
            <td style="width: 34%" class="text-left"> Others </td>
          </tr>
          <tr>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.method_one_on_one"></td>
            <td style="width: 30%" class="text-left"> One-on-One </td>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.method_case"></td>
            <td style="width: 30%" class="text-left"> Case Scenario </td>
            <td style="width: 30%" class="text-left" colspan="2" rowspan="2">{{ data.PerformanceMonitoring.method_others_specify }}</td>
          </tr>
          <tr>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.method_lecture"></td>
            <td style="width: 30%" class="text-left"> Lecture </td>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.method_demonstration"></td>
            <td style="width: 30%" class="text-left"> Demonstration (onsite & offsite) </td>
          </tr>
        </table>
      </div>
      <div class="clearfix"></div><hr>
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
            <tr ng-if="data.PerformanceMonitoringSub == ''">
              <td class="text-center" colspan="6">No data available.</td>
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
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-change="recommend_behavior_change()" ng-model="data.PerformanceMonitoring.recommend_behavior"></td>
            <td style="width: 30%" class="text-left"> Behavior (please specify) </td>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.recommend_couching"></td>
            <td style="width: 30%" class="text-left"> Coaching </td>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.recommend_promotion"></td>
            <td style="width: 31%" class="text-left"> For Promotion </td>
          </tr>
          <tr>
            <td class="text-left" colspan="2">{{ data.PerformanceMonitoring.recommend_behavior_specify }}</td>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.recommend_job"></td>
            <td style="width: 30%" class="text-left"> Job Rotation </td>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.recommend_step"></td>
            <td style="width: 31%" class="text-left"> Step Increment </td>
          </tr>
          <tr>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-change="recommend_technical_change()" ng-model="data.PerformanceMonitoring.recommend_technical"></td>
            <td style="width: 30%" class="text-left"> Technical (please specify) </td>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.recommend_reassign"></td>
            <td style="width: 30%" class="text-left"> Reassignment </td>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.recommend_incentive"></td>
            <td style="width: 31%" class="text-left"> Incentive </td>
          </tr>
          <tr>
            <td class="text-left" colspan="2">{{ data.PerformanceMonitoring.recommend_technical_specify }}</td>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.recommend_training"></td>
            <td style="width: 30%" class="text-left"> Training </td>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.recommend_cto"></td>
            <td style="width: 31%" class="text-left"> CTO </td>
          </tr>
          <tr>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-change="recommend_professional_change()" ng-model="data.PerformanceMonitoring.recommend_professional"></td>
            <td style="width: 30%" class="text-left"> Professional (please specify) </td>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-model="data.PerformanceMonitoring.recommend_designation"></td>
            <td style="width: 30%" class="text-left"> Designation </td>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-change="recommend_area_others_change()" ng-model="data.PerformanceMonitoring.recommend_area_others"></td>
            <td style="width: 31%" class="text-left"> Others (Please specify) </td>
          </tr>
          <tr>
            <td class="text-left" colspan="2">{{ data.PerformanceMonitoring.recommend_professional_specify }}</td>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-change="recommend_others_change()" ng-model="data.PerformanceMonitoring.recommend_others"></td>
            <td style="width: 30%" class="text-left"> Others (Please specify) </td>
            <td class="text-left" colspan="2">{{ data.PerformanceMonitoring.recommend_area_others_specify }}</td>
          </tr>
          <tr>
            <td style="width: 3%"><input icheck type="checkbox" disabled="" class="iCheck ng-pristine ng-valid" ng-change="recommend_imp_others_change()" ng-model="data.PerformanceMonitoring.recommend_imp_others"></td>
            <td style="width: 30%" class="text-left"> Others (please specify) </td>
            <td class="text-left" colspan="2">{{ data.PerformanceMonitoring.recommend_others_specify }}</td>
          </tr>
          <tr>
            <td class="text-left" colspan="2">{{ data.PerformanceMonitoring.recommend_imp_others_specify }}</td>
            <td colspan="4"></td>
          </tr>
        </table>
      </div>

      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('performance monitoring/approve', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="tmpApprove(data.PerformanceMonitoring)" ng-disabled="data.PerformanceMonitoring.status == 1 || data.PerformanceMonitoring.status == 2" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('performance monitoring/confirm', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="tmpConfirm(data.PerformanceMonitoring)" ng-disabled="data.PerformanceMonitoring.status != 1" class="btn btn-success btn-sm btn-min" ><i class="fa fa-check"></i> CONFIRM </a>
          <?php endif ?>
          <?php if (hasAccess('performance monitoring/edit', $currentUser)): ?>
            <a href="#/performance-monitoring/edit/{{ data.PerformanceMonitoring.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?>
          <?php if (hasAccess('performance monitoring/print', $currentUser)): ?>
          <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.PerformanceMonitoring.id )"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?>
          <?php if (hasAccess('performance monitoring/delete', $currentUser)): ?>
            <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.PerformanceMonitoring)"><i class="fa fa-trash"></i> DELETE </button>
          <?php endif ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>


<div class="modal fade" id="approve-modal">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"><i class=" fa fa-plus"></i></h4>
      </div>
      <div class="modal-body">
        <form id="approve-form">  
          <div class="row">  
            <div class="col-md-12">
              <div class="form-group">
                <label> DATE <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" autocomplete="off" ng-model="record.date" data-validation-engine="validate[required]">
              </div>
            </div>
          </div>
        </form>
      </div>
        <div class="modal-footer">
          <div class="btn-group btn-group-sm pull-right btn-min">
            <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
            <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="approve(record)"> SAVE</button>
          </div> 
        </div>
    </div>
  </div>
</div> 


<div class="modal fade" id="confirm-modal">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"><i class=" fa fa-plus"></i></h4>
      </div>
      <div class="modal-body">
        <form id="confirm-form">  
          <div class="row">  
            <div class="col-md-12">
              <div class="form-group">
                <label> DATE <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" autocomplete="off" ng-model="record.date" data-validation-engine="validate[required]">
              </div>
            </div>
          </div>
        </form>
      </div>
        <div class="modal-footer">
          <div class="btn-group btn-group-sm pull-right btn-min">
            <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
            <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="confirm(record)"> SAVE</button>
          </div> 
        </div>
    </div>
  </div>
</div> 