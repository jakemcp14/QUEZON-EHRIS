<?php if (hasAccess('employee bonus/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW EMPLOYEE BONUSES INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.Bonus.code }}</td>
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
            <td class="italic">{{ data.Bonus.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.Bonus.remarks }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <h3 class="table-top-title"> BONUS </h3>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th style="width: 15px;">#</th>
                <th style="text-center"> BONUS TYPE </th>
                <th class="text-center"> BONUS </th>
                <th class="text-center"> AMOUNT </th>
                <th class="text-center"> HEALTH CARD PROVIDER </th>
                <th class="text-center"> DESCRIPTION </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.BonusSub">
                <td style="text-center;"> {{ $index + 1 }} </td>
                <td style="text-left">{{ sub.bonus_type }}</td>
                <td class="text-left uppercase">{{ sub.type }}</td>
                <td class="text-right">{{ sub.amount | number : 2 }}</td>
                <td class="text-right">{{ sub.card_provider | number : 2 }}</td>
                <td class="text-left uppercase">{{ sub.note }}</td>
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
          <?php if (hasAccess('employee bonus/edit', $currentUser)): ?>
            <a href="#/bonuses/edit/{{ data.Bonus.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT </a>
           <?php endif ?>
           <?php if (hasAccess('employee bonus/delete', $currentUser)): ?>
            <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.Bonus)"><i class="fa fa-trash"></i> DELETE </button>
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
