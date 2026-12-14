<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW LEAVES </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th style="width: 15%"> EMPLOYEE NUMBER : </th>
            <td style="width: 35%" class="italic">{{ data.Employee.employeeNumber }}</td>
            <th style="width: 15%"></th>
            <td style="width: 35%" class="uppercase italic"></td>
          </tr>
          <tr>
            <th >NAME : </th>
            <td class="uppercase italic">{{ data.Employee.full_name }}</td>
            <th> POSITION : </th>
            <td class="uppercase italic">{{ data.Leave.position }}</td>
          </tr>
          <tr>
            <th> DEPARTMENT : </th>
            <td class="uppercase italic">{{ data.Employee.Department.name }}</td>            
            <th> LEAVE TYPE : </th>
            <td class="uppercase italic">{{ data.Leave.leave_type }}</td>
          </tr>
          <tr>
            <th> DATE FILED : </th>
            <td class="uppercase italic">{{ data.Leave.date_filed | date: 'MM/dd/yyyy' }}</td>            
            <th> STATUS : </th>
            <td class="uppercase italic">
              <span ng-if="data.Leave.approved == 2"> Disapprove </span>
              <span ng-if="data.Leave.approved == 1"> Granted </span>
              <span ng-if="data.Leave.approved == 0"> Pending </span>
            </td>
          </tr>
          <tr>
            <th> START DATE : </th>
            <td class="uppercase italic">{{ data.Leave.date }}</td>            
            <th> END DATE : </th>
            <td class="uppercase italic">{{ data.Leave.endDate }}</td>
          </tr>
        </table>
      </div>
      <div class="clearfix"></div><hr>

      <div class="col-md-12">
        <div class="pull-right"> 
        
          <a href="javascript:void(0)" ng-click="approve(data.Leave)" ng-disabled="data.Leave.approved != 0" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
     
          <a href="javascript:void(0)" ng-click="disapprove(data.Leave)" ng-disabled="data.Leave.approved != 0" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-close"></i> DISAPPROVE </a>
        
          <a href="#/leaves/edit/{{ data.Leave.id }}" class="btn btn-primary btn-sm btn-min"><i class="fa fa-pencil"></i> EDIT </a>
      
          <a href="javascript:void(0)" ng-click="remove(data.Leave)" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-trash"></i> DELETE </a>
      
        </div>
      </div>     
    </div>
  </div>
</div>

