<?php if (hasAccess('generation of odp/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW  OFFICE DEVELOPMENT PLAN INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.OrganizationPlan.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> PURPOSE : </th>
            <td class="italic">{{ data.OrganizationPlan.purpose }}</td>
          </tr>
          <tr>
            <th class="text-right"> MISSIION : </th>
            <td class="italic">{{ data.OrganizationPlan.mission }}</td>
          </tr>
          <tr>
            <th class="text-right"> VISSION : </th>
            <td class="italic">{{ data.OrganizationPlan.vission }}</td>
          </tr>
          <tr>
            <th class="text-right"> UNIQUE VALUE PREPOSITION : </th>
            <td class="italic">{{ data.OrganizationPlan.preposition }}</td>
          </tr>
          <tr>
            <th class="text-right"> ENVIRONMENTAL CONDITIONS : </th>
            <td class="italic">{{ data.OrganizationPlan.remarks }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.OrganizationPlan.date }}</td>
          </tr>
        </table>
      </div> 
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th style="width: 15px;">#</th>
              <th class="text-center"> STRATEGY </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.OrganizationPlanStrategy">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left">{{ sub.strategy }}</td>
            </tr>
            <tr ng-if="data.OrganizationPlanStrategy == ''">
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
              <th class="text-center"> DEVELOPMENT PRIORITIES </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.OrganizationPlanDevelopment">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left">{{ sub.development }}</td>
            </tr>
            <tr ng-if="data.OrganizationPlanDevelopment == ''">
              <td class="text-center" colspan="6">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('generation of odp/edit', $currentUser)): ?>
          <a href="#/generation-odp/edit/{{ data.OrganizationPlan.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?> 
          <?php if (hasAccess('generation of odp/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min" ng-click="remove(data.OrganizationPlan)"><i class="fa fa-trash"></i> DELETE </button>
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
