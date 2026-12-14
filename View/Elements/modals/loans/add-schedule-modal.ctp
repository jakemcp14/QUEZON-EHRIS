<div class="modal fade" id="add-schedule-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">ADD SCHEDULE</h4>
      </div>
      <div class="modal-body">
       <div class="row">
         <form id="add-schedule-form">
         <div class="col-md-6">
           <div class="form-group">
             <label>DATE <i class="required">*</i></label>
             <input type="text" class="form-control datepicker input-sm" ng-model="scheduleData.LoanSub.date" data-validation-engine="validate[required]">
           </div>
         </div>
         
         <div class="col-md-6">
           <div class="form-group">
             <label>PRINCIPAL <i class="required">*</i></label>
             <input  type="text" class="form-control decimal input-sm" ng-model="scheduleData.LoanSub.principal" data-validation-engine="validate[required]">
           </div>
         </div>
         
         <div class="col-md-6">
           <div class="form-group">
             <label>INTEREST <i class="required">*</i></label>
             <input type="text" class="form-control input-sm" ng-model="scheduleData.LoanSub.interest" data-validation-engine="validate[required]">
           </div>
         </div>
         
         <div class = "col-md-6">
             <div class = "form-group">
                 <label>PENALTY <i class = "required">*</i></label>
                 <input type = "text" class = "form-control  decimal input-sm" ng-model="scheduleData.LoanSub.penalty" data-validation-engine="validate[required">
             </div>
         </div>        
         </form>
       </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min saveSchedule" ng-click="saveSchedule()">SAVE</button>
      </div>
    </div>
  </div>
</div>