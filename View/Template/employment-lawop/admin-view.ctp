<?php if (hasAccess('employment lawop request/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW LAWOP REQUEST </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table vcenter">
          <tr>
            <th class="text-right" style="width: 20%"> CONTROL NO. : </th>
            <td class="italic">{{ data.LawopRequest.control_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.LawopRequest.employee_number }}</td>
          </tr> 
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.LawopRequest.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> OFFICE : </th>
            <td class="italic">{{ data.LawopRequest.office }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION : </th>
            <td class="italic">{{ data.LawopRequest.position }}</td>
          </tr>
          <!-- <tr>
            <th class="text-right"> TYPE : </th>
            <td class="italic">{{ data.LawopRequest.type }}</td>
          </tr> -->
          <tr>
            <th class="text-right"> DATE REQUESTED : </th>
            <td class="italic">{{ data.LawopRequest.date_requested }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic">
              <span ng-if="data.LawopRequest.approve == 4" class="label label-danger"> CANCELLED </span>
              <span ng-if="data.LawopRequest.approve == 3" class="label label-danger"> DISAPPROVED </span>
              <span ng-if="data.LawopRequest.approve == 2" class="label label-success"> APPROVED </span>
              <span ng-if="data.LawopRequest.approve == 1" class="label label-success"> ENDORSED </span>
              <span ng-if="data.LawopRequest.approve == 0" class="label label-warning"> PENDING </span>
            </td>
          </tr>         
        </table>
      </div>
      <div class="clearfix" ng-show="data.LawopRequest.type == 'Clearance with gross'"></div><hr>
      <!-- <div class="col-md-12" ng-show="data.LawopRequest.type == 'Clearance with gross'"> -->
        <!-- <h3 class="table-top-title"> AMOUNT DETIALS </h3>
        <div class="col-md-6" style="margin-bottom: 5px">
          <button class="btn btn-sm btn-primary" ng-click="saveAmount()"><i class="fa fa-save"></i>&nbsp;SAVE AMOUNT DETAILS</button>
        </div>
        <table class="table vcenter">
          <tr>
            <th class="text-right" style="width: 270px;"> BASIC SALARY : </th>
            <td style="width: 250px;"><input type="text" class="form-control" decimal ng-model="data.LawopRequest.basic_salary" ng-disabled="data.LawopRequest.approve == 1 || data.LawopRequest.approve == 2 || data.LawopRequest.approve == 3 || data.LawopRequest.approve == 4"></td>
            <td></td>
          </tr>
          <tr>
            <th class="text-right"> PERA : </th>
            <td><input type="text" class="form-control" decimal ng-model="data.LawopRequest.pera" ng-disabled="data.LawopRequest.approve == 1 || data.LawopRequest.approve == 2 || data.LawopRequest.approve == 3 || data.LawopRequest.approve == 4"></td>
            <td></td>
          </tr>
          <tr>
            <th class="text-right"> UNIFORM ALLOWANCE : </th>
            <td><input type="text" class="form-control" decimal ng-model="data.LawopRequest.uniform_allowance" ng-disabled="data.LawopRequest.approve == 1 || data.LawopRequest.approve == 2 || data.LawopRequest.approve == 3 || data.LawopRequest.approve == 4"></td>
            <td></td>
          </tr> -->
          <!-- <tr>
            <th class="text-right"> MID-YEAR BONUS : </th>
            <td><input type="text" class="form-control" decimal ng-model="data.LawopRequest.mid_year_bonus" ng-disabled="data.LawopRequest.approve == 1 || data.LawopRequest.approve == 2 || data.LawopRequest.approve == 3 || data.LawopRequest.approve == 4"></td>
            <td></td>
          </tr>
          <tr>
            <th class="text-right"> YEAR-END BONUS : </th>
            <td><input type="text" class="form-control" decimal ng-model="data.LawopRequest.year_end_bonus" ng-disabled="data.LawopRequest.approve == 1 || data.LawopRequest.approve == 2 || data.LawopRequest.approve == 3 || data.LawopRequest.approve == 4"></td>
            <td></td>
          </tr> -->
          <!-- <tr>
            <th class="text-right"> CASH GIFT : </th>
            <td><input type="text" class="form-control" decimal ng-model="data.LawopRequest.cash_gift" ng-disabled="data.LawopRequest.approve == 1 || data.LawopRequest.approve == 2 || data.LawopRequest.approve == 3 || data.LawopRequest.approve == 4"></td>
            <td></td>
          </tr>       
        </table>
      </div> -->
      <div class="clearfix"></div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('employment clearance request/endorse', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="endorse(data.LawopRequest)" ng-disabled="data.LawopRequest.approve == 1 || data.LawopRequest.approve == 2 || data.LawopRequest.approve == 3 || data.LawopRequest.approve == 4" class="btn btn-success btn-sm btn-min" ><i class="fa fa-check"></i> ENDORSE </a>
          <?php endif ?> 
          <?php if (hasAccess('employment clearance request/approve', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="approve(data.LawopRequest)" ng-disabled="data.LawopRequest.approve == 2 || data.LawopRequest.approve == 3 || data.LawopRequest.approve == 4" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
          <?php endif ?> 
          <?php if (hasAccess('employment clearance request/disapprove', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="disapprove(data.LawopRequest)" ng-disabled="data.LawopRequest.approve == 2 || data.LawopRequest.approve == 3 || data.LawopRequest.approve == 4" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-close"></i> DISAPPROVE </a>
          <?php endif ?> 
          <?php if (hasAccess('employment clearance request/edit', $currentUser)): ?>
            <a href="#/admin-employment-lawop/edit/{{ data.LawopRequest.id }}" ng-disabled="data.LawopRequest.approve == 1 || data.LawopRequest.approve == 2 || data.LawopRequest.approve == 3 || data.LawopRequest.approve == 4" class="btn btn-primary btn-sm btn-min"><i class="fa fa-pencil"></i> EDIT </a>
          <?php endif ?> 
          <?php if (hasAccess('employment clearance request/print clearance of employment', $currentUser)): ?>
            <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.LawopRequest.id )"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?> 
          <?php if (hasAccess('employment clearance request/print clearance of employment with gross', $currentUser)): ?>
            <!-- <button type="button" class="btn btn-info btn-sm btn-min" ng-click="printWithAmount(data.LawopRequest.id )"><i class="fa fa-print"></i> PRINT W/ GROSS</button> -->
          <?php endif ?> 
          <?php if (hasAccess('employment clearance request/cancel', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="cancel(data.LawopRequest)" ng-disabled="data.LawopRequest.approve == 2 || data.LawopRequest.approve == 3 || data.LawopRequest.approve == 4" class="btn btn-danger btn-sm btn-min" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-warning"></i> CANCEL </a> 
          <?php endif ?> 
        </div>
      </div>     
    </div>
  </div>
</div>
<?php endif ?> 
