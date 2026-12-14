<?php if (hasAccess('employee allowances/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW OFFICE PERFORMANCE INDICATOR INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> MAJOR FINAL OUTPUT  : </th>
            <td class="italic">{{ data.OfficePerformance.mfo }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <h3 class="table-top-title"> PERFORMANCE </h3>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th style="width: 15px;">#</th>
                <th class="text-center"> PERFORMANCE MEASURES </th>
                <th class="text-center"> SUCCESS INDICATORS </th>
                <th class="text-center"> DIVISION/SECTION ACCOUNTABLE </th>
                <th class="text-center"> OUTCOME/OUTPUT INDICATORS </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.OfficePerformanceSub">
                <td style="width: 15px;"> {{ $index + 1 }} </td>
                <td class="text-center">{{ sub.performance_measure }}</td>
                <td class="text-left">{{ sub.success_indicators }}</td>
                <td class="text-right">{{ sub.division }}</td>
                <td class="text-left">{{ sub.outcome }}</td>
              </tr>
              <tr ng-if="data.OfficePerformanceSub == ''">
                <td class="text-center" colspan="5">No data available.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('employee allowances/edit', $currentUser)): ?>
            <a href="#/office-performance-indicator/edit/{{ data.OfficePerformance.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
           <?php endif ?>
           <?php if (hasAccess('employee allowances/delete', $currentUser)): ?>
            <button class="btn btn-danger btn-min" ng-click="remove(data.OfficePerformance)"><i class="fa fa-trash"></i> DELETE </button>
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