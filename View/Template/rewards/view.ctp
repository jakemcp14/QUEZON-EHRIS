<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <dl class="dl-horizontal dl-data dl-bordered">

          <dt>REWARD REFERENCE:</dt>
          <dd class="uppercase">{{ data.Reward.reference }}</dd>

          <dt>EMPLOYEE:</dt>
          <dd class="uppercase">{{ data.Reward.employee_name }}</dd>

          <dt>TYPE:</dt>
          <dd class="uppercase">{{ data.Reward.type }}</dd>

          <dt>LOCATION:</dt>
          <dd class="uppercase">{{ data.Reward.location }}</dd>

          <dt>DATE:</dt>
          <dd class="uppercase">{{ data.Reward.date }}</dd>

          <dt>REMARKS:</dt>
          <dd class="uppercase">{{ data.Reward.remarks }}</dd>


        </dl>
      </div> 
      <div class="clearfix"></div>
      </div>
      <div class="row">    
      <div class = "col-md-12">
        <table class="table table-bordered center">
          <thead class="bg-primary">
            <th class="" style="width: 5%">#</th>
            <th class="">NAME</th>
            <th class="">POSITION</th>
          </thead>
          <tbody>
            <tr ng-repeat="datas in data.Guest">
              <td class="" style="width: 5%">{{ $index + 1 }}</td>
              <td class=" uppercase text-center">{{ datas.name }}</td>
              <td class=" uppercase text-center">{{ datas.position }}</td>               
            </tr>
            <tr ng-if="data.Guest == null || data.Guest == ''">
                    <td colspan="6">No available data</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="clearfix"></div>

    <hr>
      
    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <a href="#/rewards/edit/{{ data.Reward.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <button class="btn btn-danger btn-min" ng-click="remove(data.Reward)"><i class="fa fa-trash"></i> DELETE</button>
        </div> 
      </div>
    </div>
</div>
</div>


