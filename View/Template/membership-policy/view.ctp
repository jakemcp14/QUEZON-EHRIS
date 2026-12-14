<?php if (hasAccess('membership policy/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW POLICY </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> POLICY : </th>
            <td class="italic">{{ data.MembershipPolicy.policy }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE : </th>
            <td class="italic">{{ data.MembershipPolicy.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.MembershipPolicy.remarks }}</td>
          </tr>
        </table>
      </div> 

      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <a href="#/membership-policy/edit/{{ data.MembershipPolicy.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a> 
          <button class="btn btn-danger btn-min" ng-click="remove(data.MembershipPolicy)"><i class="fa fa-trash"></i> DELETE </button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>


<style>
  .table-wrapper{
    width:100%;
    height:500px;
    overflow-y:auto;
  }
</style>
