<?php if (hasAccess('spms calendar/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW STRATEGIC PERFORMANCE MANAGEMENT SYSTEM (SPMS) CALENDAR </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> ACTIVITY : </th>
            <td class="italic">{{ data.SpmsCalendar.activity }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE CREATED : </th>
            <td class="italic">{{ data.SpmsCalendar.date }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th class="w30px" rowspan="2" >#</th>
              <th class="text-center" style="width: 20%" rowspan="2"> ACTIVITY </th>
              <th class="text-center" rowspan="2"> PERSON/UNIT<br>RESPONSIBLE </th>
              <th class="text-center" rowspan="2"> SUBMIT TO </th>
              <th class="text-center" colspan="3"> {{ last_year }} </th>
              <th class="text-center" colspan="12"> {{ current_year }} SCHEDULE </th>
            </tr>
            <tr>
              <th>OCT.</th>
              <th>NOV.</th>
              <th>DEC.</th>
              <th>JAN.</th>
              <th>FEB.</th>
              <th>MAR.</th>
              <th>APR.</th>
              <th>MAY.</th>
              <th>JUN.</th>
              <th>JUL.</th>
              <th>AUG.</th>
              <th>SEP.</th>
              <th>OCT.</th>
              <th>NOV.</th>
              <th>DEC.</th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.SpmsCalendarSub" ng-if = "sub.type == 'N/A'">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left">{{ sub.activity }}</td>
              <td class="text-left">{{ sub.responsible }}</td>
              <td class="text-left">{{ sub.submit_to }}</td>
              <td class="text-center">{{ sub.ly_oct }}</td>
              <td class="text-center">{{ sub.ly_nov }}</td>
              <td class="text-center">{{ sub.ly_dec }}</td>
              <td class="text-center">{{ sub.cy_jan }}</td>
              <td class="text-center">{{ sub.cy_feb }}</td>
              <td class="text-center">{{ sub.cy_mar }}</td>
              <td class="text-center">{{ sub.cy_apr }}</td>
              <td class="text-center">{{ sub.cy_may }}</td>
              <td class="text-center">{{ sub.cy_jun }}</td>
              <td class="text-center">{{ sub.cy_jul }}</td>
              <td class="text-center">{{ sub.cy_aug }}</td>
              <td class="text-center">{{ sub.cy_sep }}</td>
              <td class="text-center">{{ sub.cy_oct }}</td>
              <td class="text-center">{{ sub.cy_nov }}</td>
              <td class="text-center">{{ sub.cy_dec }}</td>
            </tr>
            <tr>
              <th class="text-center" colspan="19">1st Semester (January - June)</th>
            </tr>
            <tr ng-repeat="sub in data.SpmsCalendarSub" ng-if = "sub.type == '1st Semester (January - June)'">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left">{{ sub.activity }}</td>
              <td class="text-left">{{ sub.responsible }}</td>
              <td class="text-left">{{ sub.submit_to }}</td>
              <td class="text-center">{{ sub.ly_oct }}</td>
              <td class="text-center">{{ sub.ly_nov }}</td>
              <td class="text-center">{{ sub.ly_dec }}</td>
              <td class="text-center">{{ sub.cy_jan }}</td>
              <td class="text-center">{{ sub.cy_feb }}</td>
              <td class="text-center">{{ sub.cy_mar }}</td>
              <td class="text-center">{{ sub.cy_apr }}</td>
              <td class="text-center">{{ sub.cy_may }}</td>
              <td class="text-center">{{ sub.cy_jun }}</td>
              <td class="text-center">{{ sub.cy_jul }}</td>
              <td class="text-center">{{ sub.cy_aug }}</td>
              <td class="text-center">{{ sub.cy_sep }}</td>
              <td class="text-center">{{ sub.cy_oct }}</td>
              <td class="text-center">{{ sub.cy_nov }}</td>
              <td class="text-center">{{ sub.cy_dec }}</td>
            </tr>
            <tr>
              <th class="text-center" colspan="19">2nd Semester (July - December)</th>
            </tr>
            <tr ng-repeat="sub in data.SpmsCalendarSub" ng-if = "sub.type == '2nd Semester (July - December)'">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left">{{ sub.activity }}</td>
              <td class="text-left">{{ sub.responsible }}</td>
              <td class="text-left">{{ sub.submit_to }}</td>
              <td class="text-center">{{ sub.ly_oct }}</td>
              <td class="text-center">{{ sub.ly_nov }}</td>
              <td class="text-center">{{ sub.ly_dec }}</td>
              <td class="text-center">{{ sub.cy_jan }}</td>
              <td class="text-center">{{ sub.cy_feb }}</td>
              <td class="text-center">{{ sub.cy_mar }}</td>
              <td class="text-center">{{ sub.cy_apr }}</td>
              <td class="text-center">{{ sub.cy_may }}</td>
              <td class="text-center">{{ sub.cy_jun }}</td>
              <td class="text-center">{{ sub.cy_jul }}</td>
              <td class="text-center">{{ sub.cy_aug }}</td>
              <td class="text-center">{{ sub.cy_sep }}</td>
              <td class="text-center">{{ sub.cy_oct }}</td>
              <td class="text-center">{{ sub.cy_nov }}</td>
              <td class="text-center">{{ sub.cy_dec }}</td>
            </tr>
            <tr ng-if="data.SpmsCalendarSub == ''">
              <td class="text-center" colspan="19">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('spms calendar/edit', $currentUser)): ?>
            <a href="#/allowances/edit/{{ data.SpmsCalendar.id }}" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT </a>
           <?php endif ?>
           <?php if (hasAccess('spms calendar/delete', $currentUser)): ?>
            <button class="btn btn-danger btn-sm btn-min" ng-click="remove(data.SpmsCalendar)"><i class="fa fa-trash"></i> DELETE </button>
          <?php endif ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
