<div class="modal fade" id="edit-reference-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> UPDATE REFERENCE </h4>
      </div>
      <div class="modal-body">
        <form id="edit_reference_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> NAME <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="reference.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ADDRESS <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="reference.address" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> TEL. NO. <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="reference.tel_no" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateReference(reference)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>  