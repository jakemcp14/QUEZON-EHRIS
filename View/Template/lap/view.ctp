<?php if (hasAccess('lap/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW LAP INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.Lap.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="italic">{{ data.Lap.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="italic">{{ data.Lap.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.Lap.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.Lap.remarks }}</td>
          </tr>
        </table>
      </div> 
      <div class="col-md-12">
        <div class="clearfix"></div><hr>
        <h3 class="table-top-title"> RECORDS MANAGEMENT </h3>
        <div class="clearfix"></div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th style="width: 15px;">#</th>
                <th class="text-center"> LEARNING GOALS </th>
                <th class="text-center"> CURRENT STATUS </th>
                <th class="text-center"> LEARNING STRATEGIES </th>
                <th class="text-center"> REQUIRED RESOURCES </th>
                <th class="text-center"> KEY PERFORMANCE </th>
                <th class="text-center"> NOTE </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.LapSub">
                <td style="width: 15px;"> {{ $index + 1 }} </td>
                <td class="text-left uppercase">{{ sub.goals }}</td>
                <td class="text-left uppercase">{{ sub.status }}</td>
                <td class="text-left uppercase">{{ sub.strategy }}</td>
                <td class="text-left uppercase">{{ sub.resources }}</td>
                <td class="text-left uppercase">{{ sub.performance }}</td>
                <td class="text-left uppercase">{{ sub.note }}</td>
              </tr>
              <tr ng-if="data.LapSub == ''">
                <td class="text-center" colspan="7">No data available.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('lap/edit', $currentUser)): ?>
          <a href="#/lap/edit/{{ data.Lap.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a> 
          <?php endif ?>
          <?php if (hasAccess('lap/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min" ng-click="remove(data.Lap)"><i class="fa fa-trash"></i> DELETE </button>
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
