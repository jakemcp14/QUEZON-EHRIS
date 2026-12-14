<?php if (hasAccess('ptwar performance evaluation/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PERFORMANCE TARGET WORKSHEET AND APPRAISAL REPORT (PTWAR) Performance Evaluation INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> REFERENCE : </th>
            <td class="italic">{{ data.PtwarPerformanceEvaluation.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> PTWAR REFERENCE : </th>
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
            <td class="italic">{{ data.Employee.PlantillaOffice.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> PERIOD : </th>
            <td class="italic">{{ data.PtwarPerformanceEvaluation.period }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE FILLED : </th>
            <td class="italic">{{ data.PtwarPerformanceEvaluation.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.PtwarPerformanceEvaluation.remarks }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <h4 class="table-top-title"> PART I. PERFORMANCE FACTOR (60%) </h4>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th style="width: 15px;">#</th>
              <td class="text-center" style="width: 100px"> <b>WEIGHT</b><br>(%)<br><i>(A)</i> </td>
              <th class="text-center"> KEY RESULTS AREAS DUTIES & PERFORMANCE TARGETS </th>
              <th class="text-center"> ACTUAL ACCOMPLISHMENTS </th>
              <td class="text-center" style="width: 100px"> <b>RATING</b><br>(2,4,6,8,10)<br><i>(B)</i> </td>
              <td class="text-center" style="width: 100px"> <b>WEIGHTED<br>SCORE</b><br><i>(A/100*B)</i> </td>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.PtwarPerformanceEvaluationRecord">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-center">{{ sub.weight }} %</td>
              <td class="text-left">{{ sub.key_results }}</td>
              <td class="text-left">{{ sub.actual }}</td>
              <td class="text-center">{{ sub.rating }}</td>
              <td class="text-center">{{ sub.score }}</td>
            </tr>
            <tr ng-if="data.PtwarPerformanceEvaluationRecord != ''">
              <th class="text-center"></th>
              <th class="text-center"> 100% </th>
              <th class="text-right" colspan="2">Total Point Score (TPS)</th>
              <th class="text-center"> SUM(Weighted Score) </th>
              <th class="text-center"> {{ data.PtwarPerformanceEvaluation.tps | number : 2 }} </th>
            </tr>
            <tr ng-if="data.PtwarPerformanceEvaluationRecord != ''">
              <th class="text-right" colspan="4">Equivalent Point Score (EPS)</th>
              <th class="text-center"> TPS x 60%<br>SUM(Weighted Score) * 0.60<br>(C) </th>
              <th class="text-center"> {{ data.PtwarPerformanceEvaluation.eps | number : 2 }} </th>
            </tr>
            <tr ng-if="data.PtwarPerformanceEvaluationRecord == ''">
              <td class="text-center" colspan="6">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <h4 class="table-top-title"> PART II. CRITICAL FACTORS THAT AFFECT JOB PERFORMANCE (40%) </h4>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th style="width: 15px;">#</th>
              <th class="text-center"> FACTOR </th>
              <td class="text-center" style="width: 100px"> <b>RATING</b><br>(2,4,6,8,10)<br> </td>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.PtwarPerformanceEvaluationJob">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left"><b>{{ sub.value }}</b> - {{ sub.description }}<br><span style="color: red">{{ sub.description2 }}</span></td>
              <td class="text-center">{{ sub.rating }}</td>
            </tr>
            <tr ng-if="data.PtwarPerformanceEvaluationJob != ''">
              <th class="text-right" colspan="2"> Total Point Score<br>SUM(Rating)<br>(D)</th>
              <th class="text-center"> {{ data.PtwarPerformanceEvaluation.tps_job | number : 2 }} </th>
            </tr>
            <tr ng-if="data.PtwarPerformanceEvaluationJob != ''">
              <th class="text-right" colspan="2">Average Point Score<br>(D) / Count (Rating)<br>(E) </th>
              <th class="text-center"> {{ data.PtwarPerformanceEvaluation.aps | number : 2 }} </th>
            </tr>
            <tr ng-if="data.PtwarPerformanceEvaluationJob != ''">
              <th class="text-right" colspan="2"> Equivalent Point Score<br>(APS x 40%)<br>(E) * 0.40<br>(F)</th>
              <th class="text-center"> {{ data.PtwarPerformanceEvaluation.eps_job | number : 2 }} </th>
            </tr>
            <tr ng-if="data.PtwarPerformanceEvaluationJob == ''">
              <td class="text-center" colspan="3">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('ptwar performance evaluation/print view', $currentUser)): ?>
            <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.PtwarPerformanceEvaluation.id)"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?>
          <?php if (hasAccess('ptwar performance evaluation/edit', $currentUser)): ?>
            <a href="#/ptwar-performance-evaluation/edit/{{ data.PtwarPerformanceEvaluation.id }}" class="btn btn-primary btn-sm btn-min" ng-disabled="data.PtwarPerformanceEvaluation.disable == true"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?>
          <?php if (hasAccess('ptwar performance evaluation/delete', $currentUser)): ?> 
            <button class="btn btn-danger btn-sm btn-min" ng-click="remove(data.PtwarPerformanceEvaluation)" ng-disabled="data.PtwarPerformanceEvaluation.disable == true"><i class="fa fa-trash"></i> DELETE </button>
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
