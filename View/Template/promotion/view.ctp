<?php if (hasAccess('promotion/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PROMOTION INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table center">
          <tr>
            <th style="width: 15%" class="text-right"> REFERENCE NUMBER : </th>
            <td class="italic text-left">{{ data.Promotion.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="italic text-left">{{ data.Promotion.date_today }}</td>
          </tr>
          <tr>
            <th class="text-right"> EFFECTIVITY DATE : </th>
            <td class="italic text-left">{{ data.Promotion.date }}</td>
          </tr>
          <tr>            
            <th class="text-right"> STATUS : </th>
            <td class="uppercase italic text-left" class="italic">
              <span ng-if="data.Promotion.approve == 2" class="label label-danger"> Disapproved </span>
              <span ng-if="data.Promotion.approve == 1" class="label label-info"> Approved </span>
              <span ng-if="data.Promotion.approve == 0" class="label label-warning"> Pending </span>
            </td>
          </tr>
        </table>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th class = "text-center" colspan="2">EMPLOYEE INFORMATION</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <th class="text-right" style="width: 20%"> EMPLOYEE NUMBER </th>
                <td class="text-left uppercase">{{ data.Promotion.employeeNumber }}</td>   
              </tr>
              <tr>
                <th class="text-right"> EMPLOYEE NAME </th>
                <td class="text-left uppercase">{{ data.Promotion.employee_name }}</td>   
              </tr>
              <tr>
                <th class="text-right"> OFFICE/DIVISION </th>
                <td class="text-left uppercase">{{ data.Promotion.office_name }}</td>   
              </tr>
              <tr>
                <th class="text-right"> POSITION </th>
                <td class="text-left uppercase">{{ data.Promotion.position_name }}</td>   
              </tr>
              <tr>
                <th class="text-right"> ITEM NUMBER </th>
                <td class="text-left uppercase">{{ data.Promotion.item_number }}</td>   
              </tr>
              <tr>
                <th class="text-right"> MONTHLY SALARY : </th>
                <td class="text-left">{{ data.Promotion.monthly_salary | number : 2 }}</td>
              </tr>
              <tr>
                <th class="text-right"> ANNUAL SALARY (AUTHORIZED) : </th>
                <td class="text-left">{{ data.Promotion.authorized | number : 2 }}</td>
              </tr>
              <tr>
                <th class="text-right"> ANNUAL SALARY (ACTUAL) : </th>
                <td class="text-left">{{ data.Promotion.actual | number : 2 }}</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="col-md-6" style="overflow-y:auto; padding-top: 25px;">
          <table class="table table-bordered text-center">
            <tr class="bg-info">
              <th class="text-center" colspan="2"> NEW POSITION INFORMATION </th>
            </tr>
            <tr>
              <th class="text-right" style="width: 35%"> POSITION :  </th>
              <td class="text-left">{{ data.Promotion.new_position_name }}</td>
            </tr>
            <tr>
              <th class="text-right"> ITEM NUMBER :  </th>
              <td class="text-left">{{ data.Promotion.new_item_number }}</td>
            </tr>
            <tr>
              <th class="text-right"> JOB GRADE :  </th>
              <td class="text-left">{{ data.Promotion.new_salary_grade }}</td>
            </tr>
            <tr>
              <th class="text-right"> STEP :  </th>
              <td class="text-left">{{ data.Promotion.new_step }}</td>
            </tr>
            <tr>
              <th class="text-right"> MONTHLY SALARY : </th>
              <td class="text-left">{{ data.Promotion.new_monthly_salary | number : 2 }}</td>
            </tr>
            <tr>
              <th class="text-right"> ANNUAL SALARY (AUTHORIZED) : </th>
              <td class="text-left">{{ data.Promotion.new_authorized | number : 2 }}</td>
            </tr>
            <tr>
              <th class="text-right"> ANNUAL SALARY (ACTUAL) : </th>
              <td class="text-left">{{ data.Promotion.new_actual | number : 2 }}</td>
            </tr>
          </table>
        </div>
      </div>
      <div class="clearfix"></div><hr>     
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('promotion/approve', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="approve(data.Promotion)" ng-disabled="data.Promotion.approve == 1" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('promotion/disapprove', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="disapprove(data.Promotion)" ng-disabled="data.Promotion.approve == 2" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-close"></i> DISAPPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('promotion/print promotion', $currentUser)): ?>
            <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.Promotion.id)"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?>
          <?php if (hasAccess('promotion/edit', $currentUser)): ?>
            <a href="#/promotion/edit/{{ data.Promotion.id }}" ng-disabled="data.Promotion.approve == 1"  class="btn btn-primary btn-sm btn-min"><i class="fa fa-pencil"></i> EDIT </a>
          <?php endif ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>