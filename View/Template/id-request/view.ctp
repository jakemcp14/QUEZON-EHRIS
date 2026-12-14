<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> EMPLOYEE # : </th>
            <td class="italic">{{ data.IdRequest.emp_num }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="italic">{{ data.IdRequest.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION : </th>
            <td class="italic">{{ data.IdRequest.designation }}</td>
          </tr>
          <tr>
            <th class="text-right"> PERMANENT ADDRESS : </th>
            <td class="italic">{{ data.IdRequest.permanent_address }}</td>
          </tr>
          <tr>
            <th class="text-right"> CONTACT NUMBER : </th>
            <td class="italic">{{ data.IdRequest.contact }}</td>
          </tr>
          <tr>
            <th class="text-right"> CONTACT PERSON INCASE OF EMERGENCY : </th>
            <td class="italic">{{ data.IdRequest.contact_person }}</td>
          </tr>
          <tr>
            <th class="text-right"> BIRTHDATE : </th>
            <td class="italic">{{ data.IdRequest.date_of_birth }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="italic">{{ data.IdRequest.created }}</td>
          </tr>
          <tr>
            <th class="text-right"> GSIS #: </th>
            <td class="italic">{{ data.IdRequest.sss }}</td>
          </tr>
          <tr>
            <th class="text-right"> PAG-IBIG # : </th>
            <td class="italic">{{ data.IdRequest.pagIbig }}</td>
          </tr>
          <tr>
            <th class="text-right">  TIN # : </th>
            <td class="italic">{{ data.IdRequest.tin }}</td>
          </tr>
          <tr>
            <th class="text-right"> PHILHEALTH # : </th>
            <td class="italic">{{ data.IdRequest.philHealth }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div>
      <hr>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <a href="#/id-request/edit/{{ data.IdRequest.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <button class="btn btn-danger btn-min" ng-click="remove(data.IdRequest)"><i class="fa fa-trash"></i> DELETE</button>
        </div> 
      </div>
    </div>
  </div>
</div>
<style>
  .table-wrapper{
    width:100%;
    height:500px;
    overflow-y:auto;
  }
</style>
