<?php if (hasAccess('employee deductions/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PERSONAL DEDUCTION INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> EMPLOYEE NUMBER : </th>
            <td class="italic">{{ data.PersonalDeduction.employee_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="italic">{{ data.PersonalDeduction.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.PersonalDeduction.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.PersonalDeduction.description }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <table class="table table-bordered center">
          <tr>
            <th> PAYROLL DEDUCTION </th>
            <th style="width: 15%" colspan="2"> MONTHLY DEDUCTION </th>
            <th style="width: 10%"> YES </th>
            <th style="width: 10%"> NO </th>
          </tr>
          <tr>
            <th class="text-left"> BIR </th>
            <td class="text-right" colspan="2">{{ data.PersonalDeduction.bir_bracket | number : 2 }}</td>
            <td class="text-center"><span class="label label-primary pull-center uppercase" ng-if="data.PersonalDeduction.bir_yes">YES</span></td>
            <td class="text-center"><span class="label label-danger pull-center uppercase" ng-if="data.PersonalDeduction.bir_no">NO</span></td>
          </tr>
          <tr>
            <th class="text-left"> PAGIBIG </th>
            <td class="text-right" colspan="2">{{ data.PersonalDeduction.pagibig_bracket | number : 2 }}</td>
            <td class="text-center"><span class="label label-primary pull-center uppercase" ng-if="data.PersonalDeduction.pagibig_yes">YES</span></td>
            <td class="text-center"><span class="label label-danger pull-center uppercase" ng-if="data.PersonalDeduction.pagibig_no">NO</span></td>
          </tr>
          <tr>
            <th class="text-left"> PHILHEALTH </th>
            <td class="text-right" colspan="2">{{ data.PersonalDeduction.philhealth_bracket | number : 2 }}</td>
            <td class="text-center"><span class="label label-primary pull-center uppercase" ng-if="data.PersonalDeduction.philhealth_yes">YES</span></td>
            <td class="text-center"><span class="label label-danger pull-center uppercase" ng-if="data.PersonalDeduction.philhealth_no">NO</span></td>
          </tr>
          <tr>
            <th class="text-left"> GSIS </th>
            <td class="text-right" colspan="2">{{ data.PersonalDeduction.gsis_bracket | number : 2 }}</td>
            <td class="text-center"><span class="label label-primary pull-center uppercase" ng-if="data.PersonalDeduction.gsis_yes">YES</span></td>
            <td class="text-center"><span class="label label-danger pull-center uppercase" ng-if="data.PersonalDeduction.gsis_no">NO</span></td>
          </tr>
          <tr>
            <th class="text-left"> SSS </th>
            <td class="text-right" colspan="2">{{ data.PersonalDeduction.sss_bracket | number : 2 }}</td>
            <td class="text-center"><span class="label label-primary pull-center uppercase" ng-if="data.PersonalDeduction.sss_yes">YES</span></td>
            <td class="text-center"><span class="label label-danger pull-center uppercase" ng-if="data.PersonalDeduction.sss_no">NO</span></td>
          </tr>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <h3 class="table-top-title"> DEDUCTIONS </h3>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th style="width: 15px;">#</th>
                <th class="text-center"> EFFECTIVE DATE </th>
                <th class="text-center"> DEDUCTION TYPE </th>
                <th class="text-center"> AMOUNT </th>
                <th class="text-center"> NOTE </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.PersonalDeductionSub">
                <td style="width: 15px;"> {{ $index + 1 }} </td>
                <td class="text-center uppercase">{{ sub.date }}</td>
                <td class="text-left uppercase">{{ sub.type }} {{ sub.other }}</td>
                <td class="text-right">{{ sub.amount | number : 2 }}</td>
                <td class="text-left uppercase">{{ sub.note }}</td>
              </tr>
              <tr ng-if="data.PersonalDeductionSub == ''">
                <td class="text-center" colspan="5">No data available.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('employee deductions/edit', $currentUser)): ?>
            <a href="#/personal-deductions/edit/{{ data.PersonalDeduction.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
           <?php endif ?>
          <?php if (hasAccess('employee deductions/delete', $currentUser)): ?> 
            <button class="btn btn-danger btn-min" ng-click="remove(data.PersonalDeduction)"><i class="fa fa-trash"></i> DELETE </button>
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
