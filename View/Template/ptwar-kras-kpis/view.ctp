<?php if (hasAccess('ptwar kras and kpis/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PERFORMANCE TARGET WORKSHEET AND APPRAISAL REPORT (PTWAR) KRAs AND KPIs INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> REFERENCE : </th>
            <td class="italic">{{ data.PtwarKrasKpi.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="italic">{{ data.Employee.proper_name1 }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION : </th>
            <td class="italic">{{ data.Employee.PlantillaPosition.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DEPARTMENT/UNIT : </th>
            <td class="italic">{{ data.PlantillaOffice.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> PERIOD : </th>
            <td class="italic">{{ data.PtwarKrasKpi.period }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE FILLED : </th>
            <td class="italic">{{ data.PtwarKrasKpi.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.PtwarKrasKpi.remarks }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th style="width: 15px;">#</th>
              <td class="text-center" style="width: 100px"> <b>WEIGHT</b><br>(%)</td>
              <td class="text-center"> <b>KEY RESULTS AREAS DUTIES & PERFORMANCE TARGETS</b><br>Key Responsibility Areas (KRAs) and Key Performance Indicators (KPIs)</td>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.PtwarKrasKpiRecord">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-center">{{ sub.weight }} %</td>
              <td class="text-left">{{ sub.key_results }}</td>
            </tr>
            <tr ng-if="data.PtwarKrasKpiRecord == ''">
              <td class="text-center" colspan="3">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('ptwar kras and kpis/print view', $currentUser)): ?>
            <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.PtwarKrasKpi.id)"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?>
          <?php if (hasAccess('ptwar kras and kpis/edit', $currentUser)): ?>
          <a href="#/ptwar-kras-kpis/edit/{{ data.PtwarKrasKpi.id }}" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?> 
          <?php if (hasAccess('ptwar kras and kpis/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-sm btn-min" ng-click="remove(data.PtwarKrasKpi)"><i class="fa fa-trash"></i> DELETE </button>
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
