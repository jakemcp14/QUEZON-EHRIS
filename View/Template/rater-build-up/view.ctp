<?php if (hasAccess('rater build-up/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW RATER</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> RATER NAME : </th>
            <td class="italic">{{ data.RaterBuildUp.rater }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE : </th>
            <td class="italic">{{ data.RaterBuildUp.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.RaterBuildUp.remarks }}</td>
          </tr>
        </table>
      </div> 
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('rater build-up/edit', $currentUser)): ?>
          <a href="#/rater-build-up/edit/{{ data.RaterBuildUp.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?>
          <?php if (hasAccess('rater build-up/delete', $currentUser)): ?> 
          <button class="btn btn-danger btn-min" ng-click="remove(data.RaterBuildUp)"><i class="fa fa-trash"></i> DELETE </button>
          <?php endif ?>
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
