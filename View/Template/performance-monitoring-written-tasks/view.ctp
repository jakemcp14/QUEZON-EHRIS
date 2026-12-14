<?php if (hasAccess('performance monitoring written tasks/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PERFORMANCE MONITORING OF TARGETS (WRITTEN TASKS) </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12" style="width:100%; overflow-y:auto;">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> DATE : </th>
            <td class="italic">{{ data.PerformanceMonitoringWrittenTask.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> SUCCESS INDICATORS : </th>
            <td class="italic">{{ data.PerformanceMonitoringWrittenTask.success_indicator }}</td>
          </tr>
          <tr>
            <th class="text-right"> REQUIRED OUTPUT : </th>
            <td class="italic">{{ data.PerformanceMonitoringWrittenTask.required_output }}</td>
          </tr>
          <tr>
            <th class="text-right">  DATE ASSIGNED  : </th>
            <td class="italic">{{ data.PerformanceMonitoringWrittenTask.date_assigned }}</td>
          </tr>
          <tr>
            <th class="text-right">  DATE SUBMITTED  : </th>
            <td class="italic">{{ data.PerformanceMonitoringWrittenTask.date_submitted }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr> 
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('performance monitoring written tasks/edit', $currentUser)): ?>
          <a href="#/performance-monitoring-written-tasks/edit/{{ data.PerformanceMonitoringWrittenTask.id }}" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?>
          <?php if (hasAccess('performance monitoring written tasks/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-sm btn-min" ng-click="remove(data.PerformanceMonitoringWrittenTask)"><i class="fa fa-trash"></i> DELETE </button>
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
