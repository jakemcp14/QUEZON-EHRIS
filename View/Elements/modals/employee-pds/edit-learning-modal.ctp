<div class="modal fade" id="edit-learning-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> UPDATE LEARNING AND DEVT </h4>
      </div>
      <div class="modal-body">
        <form id="edit_learning_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> TITLE OF LEARNING <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="learning.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> FROM <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="learning.start_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> TO <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="learning.end_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NUMBER OF HOURS <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="learning.hours" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> TYPE OF LD <i class="required">*</i></label>
              <select class="form-control" ng-model="learning.type">
                <option value=""></option>
                <option value="Managerial">Managerial</option>
                <option value="Supervisory">Supervisory</option>
                <option value="Technical">Technical</option>
                <option value="Other">Other</option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> CONDUCTED/ SPONSORED BY <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="learning.conducted" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateLearning(learning)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>  