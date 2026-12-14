<div id="request-logs-modal" class="modal fade" role="dialog">
  <div class="modal-dialog">
<div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ANSWER </div>
    <div class="panel-body">
    	 <div class="col-md-12">
          <div class="form-group">
            <label>ANSWER <i class="required">*</i></label>
            <textarea class="form-control" ng-model="data.RequestLog.answer" data-validation-engine="validate[required]"></textarea>
          </div>
        </div>
         <div class="col-md-3 pull-right">
          <button class="btn btn-primary btn-sm btn-block" ng-click="update(data)">SAVE</button>
        </div>
    </div>
</div>
   
  </div>
</div>