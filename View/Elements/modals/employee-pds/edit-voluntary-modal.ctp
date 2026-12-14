<div class="modal fade" id="edit-voluntary-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> UPDATE VOLUNTARY WORK </h4>
      </div>
      <div class="modal-body">
        <form id="edit_voluntary_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> NAME & ADDRESS OF ORGANIZATION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="voluntary.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> FROM <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="voluntary.start_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> TO <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="voluntary.end_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NUMBER OF HOURS <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="voluntary.hours" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> POSITION / NATURE OF WORK <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="voluntary.position" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateVoluntary(voluntary)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div> 