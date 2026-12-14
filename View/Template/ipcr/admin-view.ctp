<?php if (hasAccess('generation of ipcr/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW IPCR </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> REFERENCE : </th>
            <td class="italic">{{ data.Ipcr.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> OFFICE : </th>
            <td class="italic">{{ data.Ipcr.office_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> OFFICE HEAD : </th>
            <td class="italic">{{ data.Ipcr.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION : </th>
            <td class="italic">{{ data.Employee.PlantillaPosition.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> PERIOD FROM : </th>
            <td class="italic">{{ data.Ipcr.date_from }}</td>
          </tr>
          <tr>
            <th class="text-right"> PERIOD TO : </th>
            <td class="italic">{{ data.Ipcr.date_to }}</td>
          </tr>
          <tr>
            <th class="text-right"> COMMENTS AND RECOMMENDATION : </th>
            <td class="italic">{{ data.Ipcr.competency_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.Ipcr.date }}</td>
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
              <th class="text-center" rowspan="2"> OUTPUTS/PAP </th>
              <th class="text-center" rowspan="2"> SUCCESS INDICATOR<br>(Target + Measures) </th>
              <th class="text-center" rowspan="2"> ACTUAL ACCOMPLISHMENTS </th>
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
            <tr ng-repeat="sub in data.IpcrRecord">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left">{{ sub.strategy }}</td>
              <td>
                <div ng-repeat="subs in sub.IpcrRecordSub">{{ subs.mfo }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.IpcrRecordSub">{{ subs.target }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.IpcrRecordSub">{{ subs.actual_accomplishment }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.IpcrRecordSub">{{ subs.q2 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.IpcrRecordSub">{{ subs.e2 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.IpcrRecordSub">{{ subs.t3 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.IpcrRecordSub">{{ subs.a2 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.IpcrRecordSub">{{ subs.remarks }}</div>
              </td>
            </tr>
            <tr ng-if="data.IpcrRecord == ''">
              <td class="text-center" colspan="10">No data available.</td>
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
              <th class="text-center" rowspan="2"> STRATEGIC<br>OBJECTIVE </th>
              <th class="text-center" rowspan="2"> OUTPUTS/PAP </th>
              <th class="text-center" rowspan="2"> SUCCESS INDICATOR<br>(Target + Measures) </th>
              <th class="text-center" rowspan="2"> ACTUAL ACCOMPLISHMENTS </th>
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
            <tr ng-repeat="sub in data.IpcrSupport">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left">{{ sub.strategy }}</td>
              <td>
                <div ng-repeat="subs in sub.IpcrSupportSub">{{ subs.mfo }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.IpcrSupportSub">{{ subs.target }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.IpcrSupportSub">{{ subs.actual_accomplishment }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.IpcrSupportSub">{{ subs.q2 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.IpcrSupportSub">{{ subs.e2 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.IpcrSupportSub">{{ subs.t3 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.IpcrSupportSub">{{ subs.a2 }}</div>
              </td>
              <td>
                <div ng-repeat="subs in sub.IpcrSupportSub">{{ subs.remarks }}</div>
              </td>
            </tr>
            <tr ng-if="data.IpcrSupport == ''">
              <td class="text-center" colspan="10">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('generation of ipcr/print ipcr', $currentUser)): ?>
            <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.Ipcr.id)"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?>
          <?php if (hasAccess('generation of ipcr/edit', $currentUser)): ?>
            <a href="#/admin-ipcr/edit/{{ data.Ipcr.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?>
          <?php if (hasAccess('generation of ipcr/delete', $currentUser)): ?> 
            <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.Ipcr)"><i class="fa fa-trash"></i> DELETE </button>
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
