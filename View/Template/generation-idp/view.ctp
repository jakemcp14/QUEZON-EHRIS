<?php if (hasAccess('generation of idp/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW INDIVIDUAL DEVELOPMENT PLAN (IDP)</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.IndividualPlan.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE : </th>
            <td class="italic">{{ data.IndividualPlan.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION : </th>
            <td class="italic">{{ data.IndividualPlan.position_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> CONTACT NUMBER : </th>
            <td class="italic">{{ data.IndividualPlan.contact_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMAIL ADDRESS : </th>
            <td class="italic">{{ data.IndividualPlan.email }}</td>
          </tr>
          <tr>
            <th class="text-right"> SUPERVISOR FULL NAME : </th>
            <td class="italic">{{ data.IndividualPlan.sup_full_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION : </th>
            <td class="italic">{{ data.IndividualPlan.sup_position_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> CONTACT NUMBER : </th>
            <td class="italic">{{ data.IndividualPlan.sup_contact_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMAIL ADDRESS : </th>
            <td class="italic">{{ data.IndividualPlan.sup_email }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.IndividualPlan.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMAIL ADDRESS : </th>
            <td class="italic">{{ data.IndividualPlan.remarks }}</td>
          </tr>
        </table>
      </div> 
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th style="width: 15px;">#</th>
              <th class="text-center"> GOALS (Current Position) </th>
              <th class="text-center"> GOALS (Career Goals - short term)</th>
              <th class="text-center"> GOALS (Career Goals - long term)</th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.IndividualPlanGoal">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left">{{ sub.goal_current }}</td>
              <td class="text-left">{{ sub.goal_short }}</td>
              <td class="text-left">{{ sub.goal_long }}</td>
            </tr>
            <tr ng-if="data.IndividualPlanGoal == ''">
              <td class="text-center" colspan="4">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th style="width: 15px;">#</th>
              <th class="text-center"> OBJECTIVES </th>
              <th class="text-center"> ACTIVITIES </th>
              <th class="text-center"> PROPOSED DATES </th>
              <th class="text-center"> ESTIMATED COSTS </th>
              <th class="text-center"> DATE COMPLETED </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.IndividualPlanObjective">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left">{{ sub.objective }}</td>
              <td class="text-left">{{ sub.activity }}</td>
              <td class="text-center">{{ sub.proposed_date }}</td>
              <td class="text-right">{{ sub.estimated_cost | number : 2 }}</td>
              <td class="text-center">{{ sub.date_completed }}</td>
            </tr>
            <tr ng-if="data.IndividualPlanObjective == ''">
              <td class="text-center" colspan="6">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('generation of idp/edit', $currentUser)): ?>
          <a href="#/generation-idp/edit/{{ data.IndividualPlan.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?>
          <?php if (hasAccess('generation of idp/delete', $currentUser)): ?> 
          <button class="btn btn-danger btn-min" ng-click="remove(data.IndividualPlan)"><i class="fa fa-trash"></i> DELETE </button>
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
