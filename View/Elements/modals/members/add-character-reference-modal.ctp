<div class="modal fade" id="add-character-reference-modal">
    <div class="modal-dialog">
        <div class="modal-content ">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                <h4 class="modal-title uppercase"><i class=" fa fa-plus"></i> ADD CHARACTER REFERENCE </h4>
            </div>
            <div class="modal-body">
                <form id="reference_form">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Name <i class="required">*</i></label>
                                <input type="text" class="form-control" ng-model="adata.name" data-validation-engine="validate[required]">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Position </label><i class="required">*</i>
                                <input type="text" class="form-control" ng-model = "adata.position" data-validation-engine="validate[required]">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Company</label><i class="required">*</i>
                                <input type="text" class="form-control" ng-model="adata.company" data-validation-engine="validate[required]">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tel No.</label><i class="required">*</i>
                                <input type="text" class="form-control" ng-model="adata.contactNo" data-validation-engine="validate[required]">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <div class="btn-group btn-group-sm pull-right btn-min">
                    <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
                    <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveReference(adata)"> SAVE</button>
                </div>
            </div>
        </div>
    </div>
</div>
