<!-- view trainings -->
<div class="modal fade" id="view-projects-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title">VIEW PROJECTS</h4>
      </div>
      
      <div class="modal-body">
        <table class="table table-bordered center">
          <thead>
            <tr>
              <th>STATUS</th>
              <th>PROJECT NAME</th>              
              <th>DATE</th>
              <!--<th>END</th>-->
              <!--<th class="w70px"></th>-->
            </tr>
          </thead>
          <tbody>
            <!--{{emp_leaves}}-->
            <tr ng-repeat="data in emp_projects">
              <td class="w90px text-center">
                <span ng-if="data.status == 1" class="label label-danger"> ON HOLD </span>
                <span ng-if="data.status == 2" class="label label-info"> ON GOING </span>
                <span ng-if="data.status == 3" class="label label-success"> DONE </span>
              </td>
              <td>{{ data.value }}</td>              
              <td>{{ data.start | date: 'MM/dd/yyyy'}}</td>
              <!--<td class="uppercase">{{ data.end | date: 'MM/dd/yyyy' }}</td>-->
              <!--<td>-->
              <!--  <div class="btn-group btn-group-xs">-->
              <!--    <a class="btn btn-success" title="EDIT" ng-click="viewSeminarsEdit(data)"><i class="fa fa-edit"></i></a>-->
              <!--    <a class="btn btn-danger" ng-click="removeSeminar(data)" title="DELETE"><i class="fa fa-trash"></i></a>-->
              <!--  </div>-->
              <!--</td>-->
            </tr>
            <tr ng-if="emp_seminars==''">
              <td colspan="4" class="text-center">No Training(s) found.</td>
            </tr>
          </tbody>
        </table>   
      </div>    

        <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE</button>
          <!--<button type="button" class="btn btn-primary btn-sm btn-min" ng-click="viewSeminarsAdd()"><i class="fa fa-plus"></i> ADD SEMINARS</button>-->
        </div> 
      </div>
    </div>  
  </div>
</div>


