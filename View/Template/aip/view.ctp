<?php if (hasAccess('aip/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW AIP INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.AnnualInvestment.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> LOCAL CHIEF EXECUTIVE : </th>
            <td class="italic">{{ data.AnnualInvestment.lce }}</td>
          </tr>
          <tr>
            <th class="text-right"> PERIOD : </th>
            <td class="italic">{{ data.AnnualInvestment.startDate }} - {{ data.AnnualInvestment.endDate }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.AnnualInvestment.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.AnnualInvestment.remarks }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <h3 class="table-top-title"> ANNUAL INVESTMENT PLAN </h3>
        <div class="clearfix"></div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th style="width: 15px;">#</th>
                <th class="text-center"> AIP REFERENCE CODE </th>
                <th class="text-center"> PROGRAM/PROJECT/ACTIVITY DESCRIPTION </th>
                <th class="text-center"> IMPLEMENTING OFFICE/UNIT </th>
                <th class="text-center"> START DATE </th>
                <th class="text-center"> COMPLETION DATE </th>
                <th class="text-center"> EXPECTED OUTPUT </th>
                <th class="text-center"> FUNDING SOURCE </th>
                <th class="text-center"> PERSONAL SERVICES </th>
                <th class="text-center"> MOOE </th>
                <th class="text-center"> CAPITAL OUTLAY </th>
                <th class="text-center"> TOTAL </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.AnnualInvestmentSub">
                <td style="width: 15px;"> {{ $index + 1 }} </td>
                <td class="text-left uppercase">{{ sub.code }}</td>
                <td class="text-left uppercase">{{ sub.program }}</td>
                <td class="text-left uppercase">{{ sub.office }}</td>
                <td class="text-center">{{ sub.startDate }}</td>
                <td class="text-center">{{ sub.endDate }}</td>
                <td class="text-left uppercase">{{ sub.output }}</td>
                <td class="text-left uppercase">{{ sub.source }}</td>
                <td class="text-right">{{ sub.ps | number : 2 }}</td>
                <td class="text-right">{{ sub.mooe | number : 2 }}</td>
                <td class="text-right">{{ sub.co | number : 2 }}</td>
                <td class="text-right">{{ sub.total | number : 2 }}</td>
              </tr>
              <tr ng-if="data.AnnualInvestmentSub == ''">
                <td class="text-center" colspan="12">No data available.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('aip/edit', $currentUser)): ?>
          <a href="#/aip/edit/{{ data.AnnualInvestment.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?> 
          <?php if (hasAccess('aip/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min" ng-click="remove(data.AnnualInvestment)"><i class="fa fa-trash"></i> DELETE </button>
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
