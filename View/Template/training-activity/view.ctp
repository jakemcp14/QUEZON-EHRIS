<?php if (hasAccess('l & d activity plan/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading uppercase"><i class="fa fa-dot-circle-o"></i> VIEW L & D ACTIVITY PLAN / DESIGN</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:15%"> REFERENCE : </th>
            <td class="italic" colspan="3">{{ data.TrainingActivity.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> L & D TITLE : </th>
            <td class="italic" colspan="3">{{ data.TrainingRecomendation.TrainingTitle.training_title }}</td>
          </tr>
        </table>
      </div>
    </div>
    <div class="clearfix"></div><hr>
    <h3 class="table-top-title"> ACTIVITY PLAN </h3>
    <div class="clearfix"></div>
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <div class="col-md-12">
        <div class="form-group"><br>
          <table class="table table-bordered">
            <tr class="bg-info">
              <th class="w30px"> # </th>
              <th class="text-center"> DATE/TIME </th>
              <th class="text-center"> LEARNING<br>OBJECTIVES </th>
              <th class="text-center"> SESSION<br>ACTIVITY </th>
              <th class="text-center"> TOPIC/<br>CONTENT/HIGHLIGHTS </th>
              <th class="text-center"> METHODOLOGY </th>
              <th class="text-center"> RESOURCES &<br>REQUIRED<br>REFERENCES </th>
            </tr>
            <tr ng-repeat="sub in data.TrainingActivitySub">
              <td class="text-center">{{ $index + 1 }}</td>
              <td class="text-left uppercase">{{ sub.date_and_time }}</td>
              <td class="text-left uppercase">{{ sub.learning }}</td>
              <td class="text-left uppercase">{{ sub.session }}</td>
              <td class="text-left uppercase">{{ sub.topic }}</td>
              <td class="text-left uppercase">{{ sub.methodology }}</td>
              <td class="text-left uppercase">{{ sub.resources }}</td>
            </tr>
            <tr ng-show="data.TrainingActivitySub == ''">
              <td colspan="7" class="text-center">No available data</td>
            </tr>
          </table>
        </div>
      </div>
    </div>

    <div class="clearfix"></div><hr>   
    <div class="col-md-12">
      <div class="pull-right">
        <?php if (hasAccess('l & d activity plan/print', $currentUser)): ?>
          <button class="btn btn-info btn-min btn-sm" ng-click="print(data.TrainingActivity)"><i class="fa fa-print"></i> PRINT </button>
        <?php endif ?>
        <?php if (hasAccess('l & d activity plan/edit', $currentUser)): ?>
          <a href="#/training-activity/edit/{{ data.TrainingActivity.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT</a>
        <?php endif ?> 
        <?php if (hasAccess('l & d activity plan/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.TrainingActivity)"><i class="fa fa-trash"></i> DELETE</button>
        <?php endif ?>
      </div>
    </div>   
  </div>
</div>
<?php endif ?>
