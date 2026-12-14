<?php if (hasAccess('overtime management/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW OVERTIME INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.Overtime.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="italic">{{ data.Overtime.employee_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="italic">{{ data.Overtime.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE START : </th>
            <td class="italic">{{ data.Overtime.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE END : </th>
            <td class="italic">{{ data.Overtime.date_end }}</td>
          </tr>
          <!-- <tr>
            <th class="text-right"> TIME START : </th>
            <td class="italic">{{ data.Overtime.time_start }}</td>
          </tr>
          <tr>
            <th class="text-right"> TIME END : </th>
            <td class="italic">{{ data.Overtime.time_end }}</td>
          </tr> -->
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.Overtime.remarks }}</td>
          </tr>
        </table>
      </div> 
      
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('overtime management/edit', $currentUser)): ?>
            <a href="#/overtime/edit/{{ data.Overtime.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT </a>
           <?php endif ?>
           <?php if (hasAccess('overtime management/delete', $currentUser)): ?>
            <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.Overtime)"><i class="fa fa-trash"></i> DELETE </button>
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
