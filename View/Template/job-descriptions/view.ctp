<?php if (hasAccess('nacc job description/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW JOB DESCRIPTION INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CONTROL NO. : </th>
            <td class="italic">{{ data.JobDescription.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.JobDescription.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> JOB TITLE : </th>
            <td class="italic">{{ data.PlantillaPosition.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> GROUP/DEPARTMENT/DIVISION : </th>
            <td class="italic">{{ data.PlantillaOffice.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> REPORTS TO : </th>
            <td class="italic">{{ data.JobDescription.reports_to }}</td>
          </tr>
          <tr>
            <th class="text-right"> DIRECT REPORTS/SUBORDINATES : </th>
            <td class="italic">{{ data.JobDescription.direct_reports }}</td>
          </tr>
          <tr>
            <th class="text-right"> JOB SUMMARY : </th>
            <td class="italic">{{ data.JobDescription.remarks }}</td>
          </tr>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th style="width: 15px;">#</th>
              <th class="text-center"> JOB DESCRIPTION </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.JobDescriptionSub">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left uppercase">{{ sub.job_description }}</td>
            </tr>
            <tr ng-if="data.JobDescriptionSub == ''">
              <td class="text-center" colspan="2">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <img src="{{ data.JobDescription.imageSrc }}" height="500" width="500" ng-src="{{ data.JobDescription.imageSrc }}"  class="img-responsive img-thumbnail">
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('nacc job description/edit', $currentUser)): ?>
            <a href="#/job-descriptions/edit/{{ data.JobDescription.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?>
          <?php if (hasAccess('nacc job description/delete', $currentUser)): ?>
            <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.JobDescription)"><i class="fa fa-trash"></i> DELETE </button>
          <?php endif ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>