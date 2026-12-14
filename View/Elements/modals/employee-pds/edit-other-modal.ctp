<div class="modal fade" id="edit-other-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> OTHER INFORMATION </h4>
      </div>
      <div class="modal-body">
        <form id="edit_other_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> SPECIAL SKILLS AND HOBIES <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="other.skills" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NON-ACADEMIC DISTINCTIONS/ RECOGNITION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="other.recognition" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> MEMBERSHIP IN ASSOCIATION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="other.membership" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateOther(other)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>  