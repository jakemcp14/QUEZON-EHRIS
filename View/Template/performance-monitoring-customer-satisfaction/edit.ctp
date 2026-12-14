<?php if (hasAccess('performance monitoring customer satisfaction/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT PERFORMANCE MONITORING FOR CUSTOMER SATISFACTION </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE  FROM <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.PerformanceMonitoringCustomerSatisfaction.date_from" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE  TO <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.PerformanceMonitoringCustomerSatisfaction.date_to" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> NO. OF CLIENTS <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.PerformanceMonitoringCustomerSatisfaction.no_clients" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> NO. OF RETRIEVED FEEDBACK <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.PerformanceMonitoringCustomerSatisfaction.no_retrieved_feedback" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> SUMMARY OF RATINGS <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.PerformanceMonitoringCustomerSatisfaction.ratings" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> ACTION TAKEN <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.PerformanceMonitoringCustomerSatisfaction.action_taken" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SERVICES <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.PerformanceMonitoringCustomerSatisfaction.services" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> COMMENTS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.PerformanceMonitoringCustomerSatisfaction.comments" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </div>
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" id = "save" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?> 
<?php echo $this->element('modals/employee/searched-employee-modal') ?>

<div class="modal fade" id="add-behavior-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD BEHAVIOUR </h4>
      </div>
      <div class="modal-body">
        <form id="formModal">
          <div class="col-md-12">
            <div class="form-group">
              <label> BASIC </label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.basic"></textarea>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> INTERMEDIATE </label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.intermediate"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ADVANCED </label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.advanced"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUPERIOR </label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.superior"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveBehaviour(behaviour)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-behavior-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> EDIT BEHAVIOUR </h4>
      </div>
      <div class="modal-body">
        <form id="editformModal">
          <div class="col-md-12">
            <div class="form-group">
              <label> BASIC </label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.basic"></textarea>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> INTERMEDIATE </label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.intermediate"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ADVANCED </label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.advanced"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUPERIOR </label>
              <textarea type="text" class="form-control uppercase" ng-model="behaviour.superior"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateBehaviour(behaviour)">SAVE</button>
      </div>
    </div>
  </div>
</div>