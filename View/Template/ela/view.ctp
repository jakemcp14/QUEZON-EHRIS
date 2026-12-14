<?php if (hasAccess('ela/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW ELA INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.ElAgenda.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> LOCAL CHIEF EXECUTIVE : </th>
            <td class="italic">{{ data.ElAgenda.lce }}</td>
          </tr>
          <tr>
            <th class="text-right"> PERIOD : </th>
            <td class="italic">{{ data.ElAgenda.startDate }} - {{ data.ElAgenda.endDate }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.ElAgenda.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.ElAgenda.remarks }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <h3 class="table-top-title"> EXECUTIVE AND LEGISLATIVE AGENDA </h3>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th style="width: 15px;">#</th>
              <th class="text-center"> PRESENT ISSUE </th>
              <th class="text-center"> GOAL/OBJECTIVE </th>
              <th class="text-center"> PPA </th>
              <th class="text-center"> DATE </th>
              <th class="text-center"> SOURCE OF FUND </th>
              <th class="text-center"> COST </th>
              <th class="text-center"> INFRASTRUCTURE </th>
              <th class="text-center"> REMARKS </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.ElAgendaSub">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left uppercase">{{ sub.issue }}</td>
              <td class="text-left uppercase">{{ sub.goal }}</td>
              <td class="text-left uppercase">{{ sub.ppa }}</td>
              <td class="text-center">{{ sub.date }}</td>
              <td class="text-left uppercase">{{ sub.source }}</td>
              <td class="text-right">{{ sub.cost | number : 2 }}</td>
              <td class="text-left uppercase">{{ sub.infrastructure }}</td>
              <td class="text-left uppercase">{{ sub.remarks }}</td>
            </tr>
            <tr ng-if="data.ElAgendaSub == ''">
              <td class="text-center" colspan="9">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('ela/edit', $currentUser)): ?>
          <a href="#/ela/edit/{{ data.ElAgenda.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a> 
          <?php endif ?>
          <?php if (hasAccess('ela/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min" ng-click="remove(data.ElAgenda)"><i class="fa fa-trash"></i> DELETE </button>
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
