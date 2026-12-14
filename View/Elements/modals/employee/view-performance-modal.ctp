<!-- view trainings -->
<div class="modal fade" id="view-performance-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title">PERFORMANCES</h4>
      </div>
      
      <div class="modal-body">
        <table class="table table-bordered center">
          <thead>
            <tr>
              <th>CODE</th>
              <th>DATE</th>              
              <th>MEMO</th>
              <!--<th class="w70px"></th>-->
            </tr>
          </thead>
          <tbody>
            <!--{{emp_leaves}}-->
            <tr ng-repeat="data in emp_performance">
              <td>{{ data.code }}</td>              
              <td>{{ data.date | date: 'MM/dd/yyyy'}}</td>
              <td>{{ data.memo }}</td>     
              <!--<td>-->
              <!--  <div class="btn-group btn-group-xs">-->
              <!--    <a class="btn btn-success" title="EDIT" ng-click="viewSeminarsEdit(data)"><i class="fa fa-edit"></i></a>-->
              <!--    <a class="btn btn-danger" ng-click="removeSeminar(data)" title="DELETE"><i class="fa fa-trash"></i></a>-->
              <!--  </div>-->
              <!--</td>-->
            </tr>
            <tr ng-if="emp_performance==''">
              <td colspan="4" class="text-center">No Memo(s) found.</td>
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


