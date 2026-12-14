<div class="modal fade" id="add-remarks-modal">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase">ADD REMARKS FOR {{ sub.memberName }}</h4>
      </div>
        <div class="modal-body">
          <form id="remarks_form">  
            <div class="row">  
              <div class="col-md-12">
                <div class="form-group">
                  <label>Remarks <i class="required">*</i></label>
                  <input type="text" class="form-control" ng-model="sub.remarks" data-validation-engine="validate[required]">
                </div>
              </div>
            </div>  
          </form>
        </div>
          <div class="modal-footer">
            <div class="btn-group btn-group-sm pull-right btn-min">
              <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
              <button type="button" class="btn btn-primary btn-sm btn-min" id="saveRemarks" ng-click="saveRemarks(sub)"> SAVE</button>
            </div> 
          </div>
      </div>
    </div>
</div>    