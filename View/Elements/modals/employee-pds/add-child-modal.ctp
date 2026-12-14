<div class="modal fade" id="add-child-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD CHILD </h4>
      </div>
      <div class="modal-body">
        <form id="child_form">  
          <div class="col-md-12">
            <div class="row">
              <div class="form-group">
                <label> FULL NAME </label>
                <input type="text" class="form-control" ng-model="adata.name" data-validation-engine="validate[required]">
              </div>
            </div>  
          </div>
          <div class="col-md-12">
            <div class="row">
              <div class="form-group">
                <label> BIRTH DATE </label>
                <input type="text" class="form-control datepicker" ng-model="adata.birthDate" data-validation-engine="validate[required]">
              </div>
             </div>  
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveChild(adata)"><i class="fa fa-save"></i> SAVE</button>
        </div> 
      </div>
    </div>
  </div>
</div>