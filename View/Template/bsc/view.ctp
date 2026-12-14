<?php if (hasAccess('bsc/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW BSC INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.BalanceScorecard.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> LOCAL CHIEF EXECUTIVE : </th>
            <td class="italic">{{ data.BalanceScorecard.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> PERIOD : </th>
            <td class="italic">{{ data.BalanceScorecard.startDate }} - {{ data.BalanceScorecard.endDate }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.BalanceScorecard.remarks }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.BalanceScorecard.remarks }}</td>
          </tr>
        </table>
      </div> 
      <div class="col-md-12">
        <div class="clearfix"></div><hr>
        <h3 class="table-top-title"> FINANCIAL </h3>
        <div class="clearfix"></div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th style="width: 15px;">#</th>
                <th class="text-center"> OBJECTIVES </th>
                <th class="text-center"> MEASURES </th>
                <th class="text-center"> TARGETS </th>
                <th class="text-center"> INITIATIVES </th>
                <th class="text-center"> DATE </th>
                <th class="text-center"> NOTE </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.BalanceScorecardFinancial">
                <td style="width: 15px;"> {{ $index + 1 }} </td>
                <td class="text-left uppercase">{{ sub.objectives }}</td>
                <td class="text-left uppercase">{{ sub.measures }}</td>
                <td class="text-left uppercase">{{ sub.targets }}</td>
                <td class="text-left uppercase">{{ sub.initiatives }}</td>
                <td class="text-center">{{ sub.date }}</td>
                <td class="text-left uppercase">{{ sub.note }}</td>
              </tr>
              <tr ng-if="data.BalanceScorecardFinancial == ''">
                <td class="text-center" colspan="7">No data available.</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="clearfix"></div><hr>
        <h3 class="table-top-title"> INTERNAL BUSINESS </h3>
        <div class="clearfix"></div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th style="width: 15px;">#</th>
                <th class="text-center"> OBJECTIVES </th>
                <th class="text-center"> MEASURES </th>
                <th class="text-center"> TARGETS </th>
                <th class="text-center"> INITIATIVES </th>
                <th class="text-center"> DATE </th>
                <th class="text-center"> NOTE </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.BalanceScorecardInternal">
                <td style="width: 15px;"> {{ $index + 1 }} </td>
                <td class="text-left uppercase">{{ sub.objectives }}</td>
                <td class="text-left uppercase">{{ sub.measures }}</td>
                <td class="text-left uppercase">{{ sub.targets }}</td>
                <td class="text-left uppercase">{{ sub.initiatives }}</td>
                <td class="text-center">{{ sub.date }}</td>
                <td class="text-left uppercase">{{ sub.note }}</td>
              </tr>
              <tr ng-if="data.BalanceScorecardInternal == ''">
                <td class="text-center" colspan="7">No data available.</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="clearfix"></div><hr>
        <h3 class="table-top-title"> LEARNING & GROWTH </h3>
        <div class="clearfix"></div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th style="width: 15px;">#</th>
                <th class="text-center"> OBJECTIVES </th>
                <th class="text-center"> MEASURES </th>
                <th class="text-center"> TARGETS </th>
                <th class="text-center"> INITIATIVES </th>
                <th class="text-center"> DATE </th>
                <th class="text-center"> NOTE </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.BalanceScorecardLearning">
                <td style="width: 15px;"> {{ $index + 1 }} </td>
                <td class="text-left uppercase">{{ sub.objectives }}</td>
                <td class="text-left uppercase">{{ sub.measures }}</td>
                <td class="text-left uppercase">{{ sub.targets }}</td>
                <td class="text-left uppercase">{{ sub.initiatives }}</td>
                <td class="text-center">{{ sub.date }}</td>
                <td class="text-left uppercase">{{ sub.note }}</td>
              </tr>
              <tr ng-if="data.BalanceScorecardLearning == ''">
                <td class="text-center" colspan="7">No data available.</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="clearfix"></div><hr>
        <h3 class="table-top-title"> CUSTOMER </h3>
        <div class="clearfix"></div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th style="width: 15px;">#</th>
                <th class="text-center"> OBJECTIVES </th>
                <th class="text-center"> MEASURES </th>
                <th class="text-center"> TARGETS </th>
                <th class="text-center"> INITIATIVES </th>
                <th class="text-center"> DATE </th>
                <th class="text-center"> NOTE </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.BalanceScorecardCustomer">
                <td style="width: 15px;"> {{ $index + 1 }} </td>
                <td class="text-left uppercase">{{ sub.objectives }}</td>
                <td class="text-left uppercase">{{ sub.measures }}</td>
                <td class="text-left uppercase">{{ sub.targets }}</td>
                <td class="text-left uppercase">{{ sub.initiatives }}</td>
                <td class="text-center">{{ sub.date }}</td>
                <td class="text-left uppercase">{{ sub.note }}</td>
              </tr>
              <tr ng-if="data.BalanceScorecardCustomer == ''">
                <td class="text-center" colspan="7">No data available.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('bsc/edit', $currentUser)): ?>
          <a href="#/bsc/edit/{{ data.BalanceScorecard.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a> 
          <?php endif ?>
          <?php if (hasAccess('bsc/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min" ng-click="remove(data.BalanceScorecard)"><i class="fa fa-trash"></i> DELETE </button>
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
