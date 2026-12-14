<!-- view trainings -->
<div class="modal fade" id="view-leaves-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title">VIEW LEAVES</h4>
      </div>
      
      <div class="modal-body">
        <table class="table table-bordered center">
          <thead>
            <tr>
              <th>STATUS</th>
              <th>TYPE</th>              
              <th>START</th>
              <th>END</th>
              <!--<th class="w70px"></th>-->
            </tr>
          </thead>
          <tbody>
            <!--{{emp_leaves}}-->
            <tr ng-repeat="data in emp_leaves">
              <td class="w90px text-center">
                <span ng-if="data.value == 2" class="label label-danger"> DISAPPROVED </span>
                <span ng-if="data.value == 1" class="label label-info"> GRANTED </span>
                <span ng-if="data.value == 0" class="label label-success"> PENDING </span>
              </td>
              <td>{{ data.type }}</td>              
              <td>{{ data.start | date: 'MM/dd/yyyy'}}</td>
              <td class="uppercase">{{ data.end | date: 'MM/dd/yyyy' }}</td>
              <!--<td>-->
              <!--  <div class="btn-group btn-group-xs">-->
              <!--    <a class="btn btn-success" title="EDIT" ng-click="viewSeminarsEdit(data)"><i class="fa fa-edit"></i></a>-->
              <!--    <a class="btn btn-danger" ng-click="removeSeminar(data)" title="DELETE"><i class="fa fa-trash"></i></a>-->
              <!--  </div>-->
              <!--</td>-->
            </tr>
            <tr ng-if="emp_leaves==''">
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


