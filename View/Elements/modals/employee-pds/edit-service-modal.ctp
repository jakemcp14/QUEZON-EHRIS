<div class="modal fade" id="edit-service-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD SERVICE </h4>
      </div>
      <div class="modal-body">
        <form id="edit_work_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> CAREER SERVICE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="service.service" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> RATING <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="service.rating" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE OF EXAMINATION <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="service.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PLACE OF EXAMINATION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="service.place" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> LICENCE NO. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="service.license_number">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE OF VALIDITY </label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="service.date_validity">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateService(service)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>