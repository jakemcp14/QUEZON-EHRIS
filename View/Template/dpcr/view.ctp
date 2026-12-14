<?php if (hasAccess('generation of dpcr/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW  DPCR </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> REFERENCE : </th>
            <td class="italic">{{ data.Dpcr.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> DIVISION : </th>
            <td class="italic">{{ data.Dpcr.office_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DIVISION HEAD : </th>
            <td class="italic">{{ data.Dpcr.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION : </th>
            <td class="italic">{{ data.Employee.PlantillaPosition.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> PERIOD FROM : </th>
            <td class="italic">{{ data.Dpcr.date_from }}</td>
          </tr>
          <tr>
            <th class="text-right"> PERIOD TO : </th>
            <td class="italic">{{ data.Dpcr.date_to }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.Dpcr.remarks }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.Dpcr.date }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th style="width: 15px;" rowspan="2"> # </th>
              <th class="text-center" rowspan="2"> STRATEGIC<br>OBJECTIVE </th>
              <th class="text-center" rowspan="2"> OUTCOME/PAP </th>
              <th class="text-center" rowspan="2"> SUCCESS INDICATORS<br>(TARGETS + MEASURES) </th>
              <th class="text-center" rowspan="2"> ACTUAL<br>ACCOMPLISHMENTS </th>
              <th class="text-center" colspan="4"> RATING </th>
              <th class="text-center" rowspan="2"> REMARKS </th>
            </tr>
            <tr class="bg-info">
              <th class="text-center"> QUALITY </th>
              <th class="text-center"> EFFICIENCY </th>
              <th class="text-center"> TIMELINESS </th>
              <th class="text-center"> AVERAGE </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.DpcrStrategy">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left">{{ sub.strategy }}</td>
              <td>
                <div ng-repeat="subs in sub.DpcrStrategySub">{{ subs.mfo }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.DpcrStrategySub">{{ subs.target }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.DpcrStrategySub">{{ subs.actual_accomplishment }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.DpcrStrategySub">{{ subs.q2 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.DpcrStrategySub">{{ subs.e2 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.DpcrStrategySub">{{ subs.t3 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.DpcrStrategySub">{{ subs.a2 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.DpcrStrategySub">{{ subs.remarks }}</div>
              </td>
            </tr>
            <tr ng-if="data.DpcrStrategy == ''">
              <td class="text-center" colspan="10">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('generation of dpcr/print dpcr', $currentUser)): ?>
            <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.Dpcr.id)"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?>
          <?php if (hasAccess('generation of dpcr/edit', $currentUser)): ?>
          <a href="#/dpcr/edit/{{ data.Dpcr.id }}" class="btn btn-primary btn-sm  btn-min"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?> 
          <?php if (hasAccess('generation of dpcr/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-sm  btn-min" ng-click="remove(data.Dpcr)"><i class="fa fa-trash"></i> DELETE </button>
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
