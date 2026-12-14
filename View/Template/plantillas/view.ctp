<?php if (hasAccess('plantilla scheduling/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PLANTILLA SCHEDULE </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table vcenter">
          <tr>
            <th style="width: 20%" class="text-right"> PLANTILLA REFERENCE NO. : </th>
            <td class="uppercase italic">{{ data.Plantilla.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> ITEM NUMBER OLD: </th>
            <td class="uppercase italic">{{ data.Plantilla.item_old_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> ITEM NUMBER NEW: </th>
            <td class="uppercase italic">{{ data.Plantilla.item_new_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION : </th>
            <td class="uppercase italic">{{ data.PlantillaPosition.name }}</td>
          </tr> 
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.Plantilla.employee_name }}</td>
          </tr>       
          <tr>
            <th class="text-right"> INCREASE / DECREASE : </th>
            <td class="uppercase italic">{{ data.Plantilla.increase | number : 2 }}</td>
          </tr>    
          <tr>
            <th class="text-right"> DATE OF APPOINTMENT : </th>
            <td class="uppercase italic">{{ data.Plantilla.date }}</td>
          </tr>   
        </table>
        <div class="col-md-6" style="overflow-y:auto; padding-top: 25px;">
          <table class="table table-bordered text-center">
            <tr>
              <th class="text-center" colspan="3"> CURRENT YEAR AUTHORIZED </th>
            </tr>
            <tr>
              <th class="text-left" style="width: 20%"> JOB GRADE </th>
              <td class="text-left">{{ data.Plantilla.salary_current_grade }}</td>
            </tr>
            <tr >
              <th> STEP </th>
              <td class="text-left">{{ data.Plantilla.new_step }}</td>
            </tr>
            <tr>
              <th> MONTHLY SALARY</th>
              <td class="text-left">{{ data.Plantilla.monthly_amount1 | number : 2 }}</td>
            </tr>
            <tr>
              <th> AMOUNT </th>
              <td class="text-left">{{ data.Plantilla.amount1 | number : 2 }}</td>
            </tr>
          </table>
        </div>
        <div class="col-md-6" style="overflow-y:auto; padding-top: 25px;">
          <table class="table table-bordered text-center">
            <tr>
              <th class="text-center" colspan="3"> BUDGET YEAR PROPOSED </th>
            </tr>
            <tr>
              <th class="text-left" style="width: 20%"> JOB GRADE </th>
              <td class="text-left">{{ data.Plantilla.salary_budget_grade }}</td>
            </tr>
            <tr>
              <th class="text-left" style="width: 20%"> STEP </th>
              <td class="text-left">{{ data.Plantilla.new_step1 }}</td>
            </tr>
            <tr>
              <th> MONTHLY SALARY</th>
              <td class="text-left">{{ data.Plantilla.monthly_amount2 | number : 2 }}</td>
            </tr>
            <tr>
              <th> AMOUNT </th>
              <td class="text-left">{{ data.Plantilla.amount2 | number : 2 }}</td>
            </tr>
          </table>
        </div>
      </div>
    </div> 
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('plantilla scheduling/edit', $currentUser)): ?>
          <a href="#/plantillas/edit/{{ data.Plantilla.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?> 
          <?php if (hasAccess('plantilla scheduling/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.Plantilla)"><i class="fa fa-trash"></i> DELETE</button>
          <?php endif ?>
        </div> 
      </div>
    </div>
  </div>
</div>
<?php endif ?> 


