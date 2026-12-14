<?php if (hasAccess('build-opcr/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW  OFFICE PERFORMANCE & COMMITMENT REVIEW (OPCR) </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.BuildOpcr.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> HEAD AGENCY : </th>
            <td class="italic">{{ data.BuildOpcr.head_agency }}</td>
          </tr>
          <tr>
            <th class="text-right"> DEPARTMENT HEAD : </th>
            <td class="italic">{{ data.BuildOpcr.dept_head }}</td>
          </tr>
          <tr>
            <th class="text-right"> PMT : </th>
            <td class="italic">{{ data.BuildOpcr.pmt }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE PERIOD FROM : </th>
            <td class="italic">{{ data.BuildOpcr.date_from }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE PERIOD TO : </th>
            <td class="italic">{{ data.BuildOpcr.date_to }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.BuildOpcr.remarks }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.BuildOpcr.date }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th style="width: 15px;">#</th>
              <th class="text-center"> STRATEGIC PRIORITIES </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.BuildOpcrStrategy">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left">{{ sub.strategy }}</td>
            </tr>
            <tr ng-if="data.BuildOpcrStrategy == ''">
              <td class="text-center" colspan="2">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th style="width: 15px;">#</th>
              <th class="text-center"> MAJOR FINAL OUTPUT (MFO) </th>
              <th class="text-center"> SUCCESS INDICATORS (TARGETS + MEASURES) </th>
              <th class="text-center"> ALLOTED BUDGET </th>
              <th class="text-center"> DIVISION/INDIVIDUALS ACCOUNTABLES </th>
            </tr>
            <tr class="bg-info">
              <th class="text-center"></th>
              <th class="text-left"> CORE FUNCTIONS </th>
              <th class="text-center" colspan="3" ></th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.BuildOpcrRecord">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left uppercase">{{ sub.mfo }}</td>
              <td class="text-left uppercase">{{ sub.target }}</td>
              <td class="text-left uppercase">{{ sub.alloted_budget }}</td>
              <td class="text-left uppercase">{{ sub.division }}</td>
            </tr>
            <tr ng-if="data.BuildOpcrRecord == ''">
              <td class="text-center" colspan="5">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th style="width: 15px;">#</th>
              <th class="text-center"> MAJOR FINAL OUTPUT (MFO) </th>
              <th class="text-center"> SUCCESS INDICATORS (TARGETS + MEASURES) </th>
              <th class="text-center"> ALLOTED BUDGET </th>
              <th class="text-center"> DIVISION/INDIVIDUALS ACCOUNTABLES </th>
            </tr>
            <tr class="bg-info">
              <th class="text-center"></th>
              <th class="text-left"> SUPPORT FUNCTIONS </th>
              <th class="text-center" colspan="3" ></th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.BuildOpcrSupport">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left uppercase">{{ sub.mfo }}</td>
              <td class="text-left uppercase">{{ sub.target }}</td>
              <td class="text-left uppercase">{{ sub.alloted_budget }}</td>
              <td class="text-left uppercase">{{ sub.division }}</td>
            </tr>
            <tr ng-if="data.BuildOpcrSupport == ''">
              <td class="text-center" colspan="5">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('build-opcr/print opcr', $currentUser)): ?>
            <button type="button" class="btn btn-info btn-sm btn-min btn-sm" ng-click="print(data.BuildOpcr.id)"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?>
          <?php if (hasAccess('build-opcr/edit', $currentUser)): ?>
          <a href="#/build-opcr/edit/{{ data.BuildOpcr.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?> 
          <?php if (hasAccess('build-opcr/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.BuildOpcr)"><i class="fa fa-trash"></i> DELETE </button>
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
