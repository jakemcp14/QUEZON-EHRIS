<?php if (hasAccess('notice of salary adjustments/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW SALARY ADJUSTMENTS </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table center">
          <tr>
            <th style="width: 15%" class="text-right"> CODE : </th>
            <td class="italic text-left">{{ data.GenerationSalaryAdjustment.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic text-left">{{ data.GenerationSalaryAdjustment.employeeNumber }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic text-left">{{ data.GenerationSalaryAdjustment.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> OFFICE/DIVISION : </th>
            <td class="uppercase italic text-left">{{ data.GenerationSalaryAdjustment.office  }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION : </th>
            <td class="uppercase italic text-left">{{ data.GenerationSalaryAdjustment.position }}</td>
          </tr>
          <tr>
            <th class="text-right"> ITEM NUMBER : </th>
            <td class="uppercase italic text-left">{{ data.GenerationSalaryAdjustment.item_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> EXECUTIVE NO. : </th>
            <td class="italic text-left">{{ data.GenerationSalaryAdjustment.circular_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> EXECUTIVE DATE : </th>
            <td class="italic text-left">{{ data.GenerationSalaryAdjustment.circular_date }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="italic text-left">{{ data.GenerationSalaryAdjustment.date_today }}</td>
          </tr>
          <tr>
            <th class="text-right"> EFFECTIVITY DATE : </th>
            <td class="italic text-left">{{ data.GenerationSalaryAdjustment.date }}</td>
          </tr>
          <tr>            
            <th class="text-right"> STATUS : </th>
            <td class="uppercase italic text-left" class="italic">
              <span ng-if="data.GenerationSalaryAdjustment.approve == 2" class="label label-danger"> Disapproved </span>
              <span ng-if="data.GenerationSalaryAdjustment.approve == 1" class="label label-info"> Approved </span>
              <span ng-if="data.GenerationSalaryAdjustment.approve == 0" class="label label-warning"> Pending </span>
            </td>
          </tr>
        </table>
        <div class="col-md-6" style="overflow-y:auto; padding-top: 25px;">
            <table class="table table-bordered text-center">
              <tr>
                <th class="text-center" colspan="2"> ACTUAL MONTHLY BASIC SALARY </td>
              </tr>
              <tr>
                <th class="text-left" style="width: 30%"> JOB GRADE </th>
                <td class="text-left">{{ data.GenerationSalaryAdjustment.salary_grade }}</td>
              </tr>
              <tr ng-show = "data.GenerationSalaryAdjustment.employee_status == 'Regular'">
                <th> STEP </th>
                <td class="text-left">{{ data.GenerationSalaryAdjustment.step }}</td>
              </tr>
              <tr>
                <th> MONTHLY SALARY/DAILY WAGE </th>
                <td class="text-left">{{ data.GenerationSalaryAdjustment.monthly_salary | number : 2 }}</td>
              </tr>
            </table>
          </div>
          <div class="col-md-6" style="overflow-y:auto; padding-top: 25px;">
            <table class="table table-bordered text-center">
              <tr>
                <th class="text-center" colspan="2"> ADJUSTED MONTHLY BASIC SALARY </th>
              </tr>
              <tr>
                <th class="text-left" style="width: 30%"> JOB GRADE </th>
                <td class="text-left">{{ data.GenerationSalaryAdjustment.new_salary_grade }}</td>
              </tr>
              <tr ng-show = "data.GenerationSalaryAdjustment.employee_status == 'Regular'">
                <th class="text-left" style="width: 30%"> STEP </th>
                <td class="text-left">{{ data.GenerationSalaryAdjustment.new_step }}</td>
              </tr>
              <tr>
                <th> MONTHLY SALARY/DAILY WAGE </th>
                <td class="text-left">{{ data.GenerationSalaryAdjustment.new_monthly_salary | number : 2 }}</td>
              </tr>
            </table>
          </div>
        </div>      
      <div class="clearfix"></div><hr>     
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('notice of salary adjustments/approve', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="approve(data.GenerationSalaryAdjustment)" ng-disabled="data.GenerationSalaryAdjustment.approve == 1" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('notice of salary adjustments/disapprove', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="disapprove(data.GenerationSalaryAdjustment)" ng-disabled="data.GenerationSalaryAdjustment.approve == 2" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-close"></i> DISAPPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('notice of salary adjustments/print notice of salary adjustment', $currentUser)): ?>
            <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.GenerationSalaryAdjustment.id)"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?>
          <?php if (hasAccess('notice of salary adjustments/edit', $currentUser)): ?>
            <a href="#/generation-salary-adjustment/edit/{{ data.GenerationSalaryAdjustment.id }}" ng-disabled="data.GenerationSalaryAdjustment.approve == 1" class="btn btn-primary btn-sm btn-min"><i class="fa fa-pencil"></i> EDIT </a>
          <?php endif ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>