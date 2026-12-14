<?php if (hasAccess('build up of tardiness/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW TARDINESS </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.TardinessBuildUp.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="italic">{{ data.TardinessBuildUp.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.TardinessBuildUp.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REASON OF TARDINESS : </th>
            <td class="italic">{{ data.TardinessBuildUp.remarks }}</td>
          </tr>
        </table>
      </div>      
      <div class="clearfix"></div><hr>     
      <div class="col-md-12">
        <div class="pull-right"> 
          <?php if (hasAccess('build up of tardiness/edit', $currentUser)): ?>
            <a href="#/tardiness-build-up/edit/{{ data.TardinessBuildUp.id }}" class="btn btn-primary btn-sm btn-min"><i class="fa fa-pencil"></i> EDIT </a>
          <?php endif ?> 
          <?php if (hasAccess('build up of tardiness/delete', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-trash"></i> DELETE </a>
          <?php endif ?> 
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?> 
