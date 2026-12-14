<?php if (hasAccess('employee incentives/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW EMPLOYEE INCENTIVES INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.EmployeeIncentive.code }}</td>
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
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.EmployeeIncentive.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.EmployeeIncentive.remarks }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <h3 class="table-top-title"> EMPLOYEE INCENTIVE </h3>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th style="width: 15px;">#</th>
                <th class="text-center"> EMPLOYEE INCENTIVE </th>
                <th class="text-center"> AMOUNT </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.EmployeeIncentiveSub">
                <td style="width: 15px;"> {{ $index + 1 }} </td>
                <td class="text-left uppercase">{{ sub.incentive }}</td>
                <td class="text-right">{{ sub.amount | number : 2 }}</td>
              </tr>
              <tr ng-if="data.BonusSub == ''">
                <td class="text-center" colspan="5">No data available.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('employee incentives/edit', $currentUser)): ?>
            <a href="#/employee-incentive/edit/{{ data.EmployeeIncentive.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT </a>
           <?php endif ?>
           <?php if (hasAccess('employee incentives/delete', $currentUser)): ?>
            <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.EmployeeIncentive)"><i class="fa fa-trash"></i> DELETE </button>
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
