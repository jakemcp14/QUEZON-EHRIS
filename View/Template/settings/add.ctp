<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ADD COOPERATIVE INFORMATION</div>
  <div class="panel-body">
	<form id="form">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr>
          <!-- <th class="w30px"></th> -->
          <th>NAME</th>
          <th>VALUE</th>
        </tr>
      </thead>
      <tbody>
        <tr ng-repeat="data in settings">
          <td class="uppercase">{{ data.Setting.name }}</td>
          <td class="uppercase">
            <input type="text" class="form-control input-sm" ng-model="data.Setting.value">
          </td>
        </tr>
      </tbody>
    </table>
  </form>
  	<div class="clearfix"></div>
  	<hr>
  	<div class="col-md-3 pull-right">
  		<button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
  	</div>
  </div>
</div>
