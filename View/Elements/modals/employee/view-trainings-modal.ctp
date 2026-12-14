<!-- view trainings -->
<div class="modal fade" id="view-trainings-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title">VIEW TRAININGS</h4>
      </div>
      
      <div class="modal-body">
        <table class="table table-bordered center">
          <thead>
            <tr>
              <th>TITLE</th>
              <th>DATE</th>
              <th>LOCATION</th>
              <!--<th class="w70px"></th>-->
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in emp_trainings">
              <td class="uppercase">{{ data.Training.name }}</td>
              <td>{{ data.Training.date | date: 'MM/dd/yyyy'}}</td>
              <td class="uppercase">{{ data.Training.room }}</td>
            </tr>
            <tr ng-if="emp_trainings==''">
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


