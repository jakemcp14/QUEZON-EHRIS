<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th style="width: 15%"> EMPLOYEE NUMBER : </th>
            <td style="width: 35%" class="italic">{{ data.Register.employee_num }}</td>
            <th style="width: 15%"></th>
            <td style="width: 35%" class="uppercase italic"></td>
          </tr>
          <tr>
            <th >NAME : </th>
            <td class="uppercase italic">{{ data.Register.first_name }} {{ data.Register.last_name }}</td>
            <th> EMAIL : </th>
            <td class="uppercase italic">{{ data.Register.email }}</td>
          </tr>
          <tr>
            <th> CONTACT NUMBER : </th>
            <td class="uppercase italic">{{ data.Register.contact_no }}</td>            
            <th> USERNAME : </th>
            <td class="uppercase italic">{{ data.Register.username }}</td>
          </tr>
          <tr>          
            <th> STATUS : </th>
            <td class="uppercase italic">
              <span ng-if="data.Register.approve == 2"> Disapprove </span>
              <span ng-if="data.Register.approve == 1"> Granted </span>
              <span ng-if="data.Register.approved == 0"> Pending </span>
            </td>
            <th> DATE CREATED :</th>
            <td class="uppercase italic">{{ data.Register.created }}</td>
          </tr>
        </table>
      </div>
      <div class="clearfix"></div><hr>

      <div class="col-md-12">
        <div class="pull-right"> 
        
          <a href="javascript:void(0)" ng-click="approve(data.Register)" ng-disabled="data.Register.approve != 0" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
     
          <a href="javascript:void(0)" ng-click="disapprove(data.Register)" ng-disabled="data.Register.approve != 0" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-close"></i> DISAPPROVE </a>
        
          <a href="#/register/edit/{{ data.Register.id }}" class="btn btn-primary btn-sm btn-min"><i class="fa fa-pencil"></i> EDIT </a>
      
          <a href="javascript:void(0)" ng-click="remove(data.Register)" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-trash"></i> DELETE </a>
      
        </div>
      </div>     
    </div>
  </div>
</div>

