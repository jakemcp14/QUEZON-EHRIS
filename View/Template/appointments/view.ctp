<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <dl class="dl-horizontal dl-data dl-bordered">

          <dt>APP. REFERENCE NO.:</dt>
          <dd class="uppercase">{{ data.Appointment.reference }}</dd>

          <dt>EMPLOYEE:</dt>
          <dd class="uppercase">{{ data.Appointment.employee_name }}</dd>

          <dt>EMAIL:</dt>
          <dd class="uppercase">{{ data.Appointment.email }}</dd>

          <dt>DATE:</dt>
          <dd class="uppercase">{{ data.Appointment.date }}</dd>

          <dt>TIME:</dt>
          <dd class="uppercase">{{ data.Appointment.time }}</dd>
          <!-- <td class="uppercase italic">{{ data.Dispatching.date }} ({{ data.Dispatching.eta }})</td> -->

          <dt>ADDRESS:</dt>
          <dd class="uppercase">{{ data.Appointment.address }}</dd>

          <dt>PUROPOSE:</dt>
          <dd class="uppercase">{{ data.Appointment.purpose }}</dd>


        </dl>
      </div> 
      <div class="clearfix"></div>
      </div>
      <!-- <div class="row">    
      <div class = "col-md-12">
        <table class="table table-bordered center">
          <thead class="bg-" style="background-color:#005875; color:white">
            <th class="w10px">#</th>
            <th class="w150px">NAME</th>
            <th class="w90px">POSITION</th>
          </thead>
          <tbody>
            <tr ng-repeat="datas in data.Guest">
              <td class="w10px">{{ $index + 1 }}</td>
              <td class="w150px uppercase text-center">{{ datas.name }}</td>
              <td class="w90px uppercase text-center">{{ datas.position }}</td>               
            </tr>
            <tr ng-if="data.Guest == null || data.Guest == ''">
                    <td colspan="6">No available data</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div> -->

    <div class="clearfix"></div>

    <hr>
      
    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <a href="#/appointments/edit/{{ data.Appointment.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <button class="btn btn-danger btn-min" ng-click="remove(data.Appointment)"><i class="fa fa-trash"></i> DELETE</button>
        </div> 
      </div>
    </div>
</div>
</div>


