<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
      <table class="table table-striped">
        <tr>
          <th style="width: 15%">PERMISSION REFFERENCE NO. :</th>
          <td style="width: 35%" class="italic">{{ data.PermitLeaveStation.refference }}</td>
        </tr>
      </table>

      <table class="table table-striped">
        <tr>
          <th style="width: 15%">EMPLOYEE NAME:</th>
          <td style="width: 35%" class="uppercase italic">{{ data.LeavePermitApplication.name }}</td>
        </tr>
      </table>

      <table class="table table-striped">
        <tr>
          <th style="width: 15%">DESIGNATION:</th>
          <td style="width: 35%" class="uppercase italic">{{ data.LeavePermitApplication.designation }}</td>
        </tr>
      </table>

      <table class="table table-striped">
        <tr>
          <th style="width: 15%">EMPLOYEE NUMBE:</th>
          <td style="width: 35%" class="uppercase italic">{{ data.LeavePermitApplication.emp_num }}</td>
        </tr>
      </table>

      <table class="table table-striped">
        <tr>
          <th style="width: 15%">CONTACT NUMBER:</th>
          <td style="width: 35%" class="italic">{{ data.LeavePermitApplication.contact }}</td>
        </tr>
      </table>

      <table class="table table-striped">
        <tr>
          <th style="width: 15%"> REASON FOR LEAVING THE STATION :</th>
          <td style="width: 35%" class="uppercase italic">{{ data.LeavePermitApplication.reason_for_leaving }}</td>
        </tr>
      </table>

      <table class="table table-striped">
        <tr>
          <th style="width: 15%"> CHARGE HANDED OVER TO :</th>
          <td style="width: 35%" class="uppercase italic">{{ data.LeavePermitApplication.charge_handed }}</td>
        </tr>
      </table>

      <table class="table table-striped">
        <tr>
          <th style="width: 15%">DATE FILED:</th>
          <td style="width: 35%" class="italic">{{ data.LeavePermitApplication.date_filed }}</td>
        </tr>
      </table>
      <div class="clearfix"></div><hr>
      <table class="table table-striped">
        <tr>
          <th style="width: 5%">DEPARTURE DATE:</th>
          <td style="width: 5%" class="italic">{{ data.LeavePermitApplication.date_from }}</td>

          <th style="width: 5%">RETURN DATE:</th>
          <td style="width: 35%" class="italic">{{ data.LeavePermitApplication.date_to }}</td>
        </tr>
      </table>

      <!-- <table class="table table-striped">
        <tr>
          <th style="width: 15%">TO:</th>
          <td style="width: 35%" class="italic">{{ data.PermitLeaveStation.date_to }}</td>
        </tr>
      </table> -->
      </div>  
      <div class="clearfix"></div>
      <hr>


    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <a href="#/leave-permit-application/edit/{{ data.LeavePermitApplication.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <button class="btn btn-danger btn-min" ng-click="remove(data.LeavePermitApplication)"><i class="fa fa-trash"></i> DELETE</button>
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