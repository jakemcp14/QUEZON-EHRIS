<?php if (hasAccess('comptencies assessment/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW ACCOMPLISHMENT REPORT INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 20%"> CONTROL NO. : </th>
            <td class="italic">{{ data.CompetenciesAssessment.control_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.CompetenciesAssessment.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.CompetenciesAssessment.emp_num }}</td>
          </tr>
          <tr>
            <th class="text-right"> OFFICE : </th>
            <td class="italic">{{ data.CompetenciesAssessment.office_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION : </th>
            <td class="italic">{{ data.CompetenciesAssessment.position_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE : </th>
            <td class="italic">{{ data.CompetenciesAssessment.date }}</td>
          </tr>
          <tr ng-show = "data.CompetenciesAssessment.approved_by_name != null">
            <th class="text-right"> APPROVED BY : </th>
            <td class="italic">{{ data.CompetenciesAssessment.approved_by_name }}</td>
          </tr>
          <tr ng-show = "data.CompetenciesAssessment.confirmed_by_name != null">
            <th class="text-right"> CONFIRMED BY : </th>
            <td class="italic">{{ data.CompetenciesAssessment.confirmed_by_name }}</td>
          </tr>
          <tr ng-show = "data.CompetenciesAssessment.disapproved_by_name != null">
            <th class="text-right"> DISAPPROVED BY : </th>
            <td class="italic">{{ data.CompetenciesAssessment.disapproved_by_name }}</td>
          </tr>
          <tr ng-show = "data.CompetenciesAssessment.disapproved_by_name != null">
            <th class="text-right"> REASON FOR DISAPPROVAL : </th>
            <td class="italic">{{ data.CompetenciesAssessment.disapproved_reason }}</td>
          </tr>
          <tr ng-show = "data.CompetenciesAssessment.cancelled_by_name != null">
            <th class="text-right"> CANCELLED BY : </th>
            <td class="italic">{{ data.CompetenciesAssessment.cancelled_by_name }}</td>
          </tr>
          <tr ng-show = "data.CompetenciesAssessment.cancelled_by_name != null">
            <th class="text-right"> REASON FOR CANCELLATION : </th>
            <td class="italic">{{ data.CompetenciesAssessment.cancelled_reason }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic">
              <span ng-if="data.CompetenciesAssessment.approve == 4"> CONFIRMED </span>
              <span ng-if="data.CompetenciesAssessment.approve == 3"> CANCELLED </span>
              <span ng-if="data.CompetenciesAssessment.approve == 2"> DISAPPROVED </span>
              <span ng-if="data.CompetenciesAssessment.approve == 1"> APPROVED </span>
              <span ng-if="data.CompetenciesAssessment.approve == 0"> PENDING </span>
            </td>
          </tr>
        </table>
      </div>  
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="info">
              <th class="text-center">DETAILS</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="text-left">A - I demonstrate the sample behavior consistently.</td>
            </tr>
            <tr>
              <td class="text-left">B - I demonstrate the sample behavior but not consistently.</td>
            </tr>
            <tr>
              <td class="text-left">C1 - I am not demonstrating the sample behavior. I need assistance to demonstrate it consistently.</td>
            </tr>
            <tr>
              <td class="text-left">C2 - I am not demonstrating the sample behavior. I need the opportunity to demonstrate it.</td>
            </tr>
          </tbody>
        </table>
      </div>
    
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th class="text-center"></th>
              <th class="text-center" style="width: 200px"> ASSESSMENT </th>
            </tr>
          </thead>
          <tbody ng-repeat="datas in data.CompetenciesAssessmentSub">
            <tr>
              <th class="text-left" colspan="2"> {{ datas.competency }} </th>
            </tr>
            <tr ng-repeat="sub in datas.CompetenciesAssessmentAnswer">
              <td class="text-left">{{ sub.description }}</td>
              <td class="text-center uppercase">{{ sub.assessment }}</td>
            </tr>
            <tr ng-if="data.CompetenciesAssessmentSub == ''">
              <td class="text-center" colspan="10">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('comptencies assessment/approve', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="approve(data.CompetenciesAssessment)" ng-disabled="data.CompetenciesAssessment.approve == 1 || data.CompetenciesAssessment.approve == 4 || data.CompetenciesAssessment.approve == 3" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('comptencies assessment/confirm', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="confirm(data.CompetenciesAssessment)" ng-disabled="data.CompetenciesAssessment.approve != 1" class="btn btn-success btn-sm btn-min" ><i class="fa fa-check"></i> CONFIRM </a>
          <?php endif ?>
          <?php if (hasAccess('comptencies assessment/disapprove', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="disapprove(data.CompetenciesAssessment)" ng-disabled="data.CompetenciesAssessment.approve == 2 || data.CompetenciesAssessment.approve == 4 || data.CompetenciesAssessment.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-close"></i> DISAPPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('comptencies assessment/edit', $currentUser)): ?>
          <a href="#/admin-competencies-assessment/edit/{{ data.CompetenciesAssessment.id }}" ng-disabled="data.CompetenciesAssessment.approve == 4 || data.CompetenciesAssessment.approve == 3" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('comptencies assessment/print work accomplishment', $currentUser)): ?>
          <!-- <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.CompetenciesAssessment.id )"><i class="fa fa-print"></i> PRINT</button> -->
          <?php endif ?>
          <?php if (hasAccess('comptencies assessment/cancel', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="cancel(data.CompetenciesAssessment)" ng-disabled = "data.CompetenciesAssessment.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-warning"></i> CANCEL </a> 
          <?php endif ?>
        </div> 
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<style>
  .table-wrapper{
    width:100%;
    height:500px;
    overflow-y:auto;
  }
</style>