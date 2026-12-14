<?php if (hasAccess('generation of opcr/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW  OPCR </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> REFERENCE : </th>
            <td class="italic">{{ data.Opcr.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> OFFICE : </th>
            <td class="italic">{{ data.Opcr.office_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> OFFICE HEAD : </th>
            <td class="italic">{{ data.Opcr.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION : </th>
            <td class="italic">{{ data.Employee.PlantillaPosition.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> PERIOD FROM : </th>
            <td class="italic">{{ data.Opcr.date_from }}</td>
          </tr>
          <tr>
            <th class="text-right"> PERIOD TO : </th>
            <td class="italic">{{ data.Opcr.date_to }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.Opcr.remarks }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.Opcr.date }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th style="width: 15px;" rowspan="2"> # </th>
              <th class="text-center" rowspan="2"> ORGANIZATIONAL OUTCOME/PAP </th>
              <th class="text-center" rowspan="2"> SUCCESS INDICATORS (TARGETS + MEASURES) </th>
              <th class="text-center" rowspan="2"> ALLOTED BUDGET </th>
              <th class="text-center" rowspan="2"> DIVISION/INDIVIDUAL </th>
              <th class="text-center" rowspan="2"> ACTUAL ACCOMPLISHMENTS </th>
              <th class="text-center" colspan="4"> RATING </th>
              <th class="text-center" rowspan="2"> REMARKS </th>
            </tr>
            <tr class="bg-info">
              <th class="text-center"> Q </th>
              <th class="text-center"> E </th>
              <th class="text-center"> T </th>
              <th class="text-center"> A </th>
            </tr>
            <tr class="bg-info">
              <th class="text-center"></th>
              <th class="text-left" colspan="11"> ORGANIZATIONAL OUTCOME: Collection, access and preservation of library resources increased </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.OpcrRecord">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left">{{ sub.mfo }}</td>
              <td>
                <div ng-repeat="subs in sub.OpcrRecordSub">{{ subs.target }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.OpcrRecordSub">{{ subs.alloted_budget | number : 2 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.OpcrRecordSub">{{ subs.division }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.OpcrRecordSub">{{ subs.actual_accomplishment }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.OpcrRecordSub">{{ subs.q2 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.OpcrRecordSub">{{ subs.e2 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.OpcrRecordSub">{{ subs.t3 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.OpcrRecordSub">{{ subs.a2 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.OpcrRecordSub">{{ subs.remarks }}</div>
              </td>
            </tr>
            <tr ng-if="data.OpcrRecord == ''">
              <td class="text-center" colspan="11">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th style="width: 15px;" rowspan="2"> # </th>
              <th class="text-center" rowspan="2"> ORGANIZATIONAL OUTCOME/PAP </th>
              <th class="text-center" rowspan="2"> SUCCESS INDICATORS (TARGETS + MEASURES) </th>
              <th class="text-center" rowspan="2"> ALLOTED BUDGET </th>
              <th class="text-center" rowspan="2"> DIVISION/INDIVIDUALS ACCOUNTABLES </th>
              <th class="text-center" rowspan="2"> ACTUAL ACCOMPLISHMENTS </th>
              <th class="text-center" colspan="4"> RATING </th>
              <th class="text-center" rowspan="2"> REMARKS </th>
            </tr>
            <tr class="bg-info">
              <th class="text-center"> Q </th>
              <th class="text-center"> E </th>
              <th class="text-center"> T </th>
              <th class="text-center"> A </th>
            </tr>
            <tr class="bg-info">
              <th class="text-center"></th>
              <th class="text-left" colspan="11"> GENERAL ADMINISTRATIVE AND SUPPORT SERVICES </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.OpcrSupport">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left">{{ sub.mfo }}</td>
              <td>
                <div ng-repeat="subs in sub.OpcrSupportSub">{{ subs.target }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.OpcrSupportSub">{{ subs.alloted_budget | number : 2 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.OpcrSupportSub">{{ subs.division }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.OpcrSupportSub">{{ subs.actual_accomplishment }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.OpcrSupportSub">{{ subs.q2 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.OpcrSupportSub">{{ subs.e2 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.OpcrSupportSub">{{ subs.t3 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.OpcrSupportSub">{{ subs.a2 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.OpcrSupportSub">{{ subs.remarks }}</div>
              </td>
            </tr>
            <tr ng-if="data.OpcrSupport == ''">
              <td class="text-center" colspan="11">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th style="width: 15px;" rowspan="2"> # </th>
              <th class="text-center" rowspan="2"> KEY STRATEGY </th>
              <th class="text-center" rowspan="2"> NO. </th>
              <th class="text-center" rowspan="2"> STRATEGIC OBJECTIVE </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.OpcrStrategy">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left">{{ sub.strategy }}</td>
              <td>
                <div ng-repeat="subs in sub.OpcrStrategySub">{{ subs.strategy_no }}</div>
              </td>
              <td class="text-left">
                <div ng-repeat="subs in sub.OpcrStrategySub">{{ subs.objective }}</div>
              </td>
            </tr>
            <tr ng-if="data.OpcrStrategy == ''">
              <td class="text-center" colspan="4">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('generation of opcr/print opcr', $currentUser)): ?>
            <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.Opcr.id)"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?>
          <?php if (hasAccess('generation of opcr/edit', $currentUser)): ?>
          <a href="#/opcr/edit/{{ data.Opcr.id }}" class="btn btn-primary btn-sm  btn-min"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?> 
          <?php if (hasAccess('generation of opcr/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-sm  btn-min" ng-click="remove(data.Opcr)"><i class="fa fa-trash"></i> DELETE </button>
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
