<?php if (hasAccess('calendar of activities/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW ACTIVITY INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.CalendarActivity.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> LOCAL CHIEF EXECUTIVE : </th>
            <td class="italic">{{ data.CalendarActivity.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> PERIOD : </th>
            <td class="italic">{{ data.CalendarActivity.startDate }} - {{ data.CalendarActivity.endDate }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.CalendarActivity.remarks }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.CalendarActivity.remarks }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <h3 class="table-top-title"> ACTIVITY </h3>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th style="width: 15px;">#</th>
                <th class="text-center"> ACTIVITY </th>
                <th class="text-center"> DATE </th>
                <th class="text-center"> NOTE </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.CalendarActivitySub">
                <td style="width: 15px;"> {{ $index + 1 }} </td>
                <td class="text-left uppercase">{{ sub.plan }}</td>
                <td class="text-center">{{ sub.date }}</td>
                <td class="text-left uppercase">{{ sub.note }}</td>
              </tr>
              <tr ng-if="data.CalendarActivitySub == ''">
                <td class="text-center" colspan="4">No data available.</td>
              </tr>
            </tbody>
          </table>
        </div>
        
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('calendar of activities/edit', $currentUser)): ?>
          <a href="#/activities/edit/{{ data.CalendarActivity.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a> 
          <?php endif ?>
          <?php if (hasAccess('calendar of activities/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min" ng-click="remove(data.CalendarActivity)"><i class="fa fa-trash"></i> DELETE </button>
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
