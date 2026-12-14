<div class="modal fade" id="edit-bonus-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> UPDATE COMPENSATION </h4>
      </div>
      <div class="modal-body">
        <form id="bonus_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> EFFECTIVE DATE </label>
              <input type="text" class="form-control datepicker" ng-model="bonus.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6" >
            <div class="form-group">
              <label> BONUS TYPE </label>
              <select class="form-control" ng-model="bonus.type" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="COST OF LIVING ADJUSTMENT">COST OF LIVING ADJUSTMENT</option>
                <option value="JOB EVALUATION">JOB EVALUATION</option>
                <option value="LOCATION ADJUSTMENT ALLOWANCE">LOCATION ADJUSTMENT ALLOWANCE</option>
                <option value="MARKET ADJUSTMENT">MARKET ADJUSTMENT</option>
                <option value="NEW HIRE BONUS">NEW HIRE BONUS</option>
                <option value="PERFORMANCE BONUS">PERFORMANCE BONUS</option>
                <option value="PROGRESSION BONUS">PROGRESSION BONUS</option>
                <option value="PROMOTION BONUS">PROMOTION BONUS</option>
                <option value="TRANSFER ADJUSTMENT">TRANSFER ADJUSTMENT</option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> AMOUNT </label>
              <input type="text" class="form-control" decimal ng-model="bonus.amount" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NOTE </label>
              <textarea type="text" class="form-control" ng-model="bonus.note" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateBonus(bonus)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>  