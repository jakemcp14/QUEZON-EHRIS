<?php if (hasAccess('salary/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW FIRST/LAST SALARY INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.Salary.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="italic">{{ data.Employee.employeeNumber }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="italic">{{ data.Employee.full_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> SALARY TYPE : </th>
            <td class="italic">{{ data.Salary.salary_type }}</td>
          </tr>
          <tr>
            <th class="text-right"> EFFECTIVITY DATE FROM : </th>
            <td class="italic">{{ data.Salary.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> EFFECTIVITY DATE TO : </th>
            <td class="italic">{{ data.Salary.date_to }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.Salary.remarks }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th style="width: 15px;" rowspan="2">#</th>
              <th class="text-center" rowspan="2"> PARTICULARS </th>
              <th class="text-center" rowspan="2"> AMOUNT </th>
              <th class="text-center" colspan="4"> DEDUCTIONS </th>
              <th class="text-center" rowspan="2"> AMOUNT </th>
            </tr>
            <tr class="bg-info">
              <th class="text-center">Life  & Retirement</th>
              <th class="text-center">Philhealth</th>
              <th class="text-center">Tax</th>
              <th class="text-center">Pag-ibig</th>
            </tr> 
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.SalarySub">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left">{{ sub.particulars }}</td>
              <td class="text-right">{{ sub.amount | number : 2 }}</td>
              <td class="text-right">{{ sub.gsis | number : 2 }}</td>
              <td class="text-right">{{ sub.philhealth | number : 2 }}</td>
              <td class="text-right">{{ sub.tax | number : 2 }}</td>
              <td class="text-right">{{ sub.pagibig | number : 2 }}</td>
              <td class="text-right">{{ sub.net | number : 2 }}</td>
            </tr>
            <tr ng-if="data.SalarySub != ''">
              <th class="text-left" colspan="2">TOTAL</th>
              <th class="text-right">{{ data.Salary.amount | number : 2 }}</th>
              <th class="text-right">{{ data.Salary.gsis | number : 2 }}</th>
              <th class="text-right">{{ data.Salary.philhealth | number : 2 }}</th>
              <th class="text-right">{{ data.Salary.tax | number : 2 }}</th>
              <th class="text-right">{{ data.Salary.pagibig | number : 2 }}</th>
              <th class="text-right">{{ data.Salary.net | number : 2 }}</th>
            </tr>
            <tr ng-if="data.SalarySub == ''">
              <td class="text-center" colspan="8">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('salary/edit', $currentUser)): ?>
            <a href="#/salary/edit/{{ data.Salary.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT </a>
           <?php endif ?>
           <?php if (hasAccess('salary/print', $currentUser)): ?>
           <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT </button>
           <?php endif ?>
           <?php if (hasAccess('salary/delete', $currentUser)): ?>
            <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.Salary)"><i class="fa fa-trash"></i> DELETE </button>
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
