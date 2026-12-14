  <div>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> UPDATE PERMIT TO LEAVE STATION APPLICATION </div>
    <div class="panel-body">
      <div class="col-md-12">        
      <div class="panel-group" id="accordion3">
        <div class="panel panel-default">
          <div>
            <div class="panel-body">
              <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                <table class="table table-bordered text-center">
                      
                        <div class="col-md-12">
                           <div class="form-group">
                              <label> TRAVEL REFFERENCE NO. <i class="required"></i></label>
                              <input type="text" class="form-control uppercase" disabled ng-model="data.LeavePermitApplication.refference" data-validation-engine="validate[required]">
                            </div>
                        </div>

                          <div class="col-md-12">
                            <form id="form">
                              <div class="row">
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label> EMPLOYEE NAME <i class="required">*</i></label>
                                    <input type="text" class="form-control uppercase" ng-model="data.LeavePermitApplication.name" data-validation-engine="validate[required]">
                                </div>
                          </div>

                          <div class="col-md-6">
                            <div class="form-group">
                              <label> DESIGNATION <i class="required">*</i></label>
                              <input type="text" class="form-control uppercase" ng-model="data.LeavePermitApplication.designation" data-validation-engine="validate[required]">
                            </div>
                          </div>

                          <div class="col-md-6">
                            <div class="form-group">
                              <label> EMPLOYEE NUMBER <i class="required">*</i></label>
                              <input type="text" class="form-control uppercase" ng-model="data.LeavePermitApplication.emp_num" data-validation-engine="validate[required]">
                            </div>
                          </div>

                          <div class="col-md-6">
                            <div class="form-group">
                              <label> CONTACT NUMBER <i class="required">*</i></label>
                              <input type="text" class="form-control uppercase" ng-model="data.LeavePermitApplication.contact" data-validation-engine="validate[required]">
                            </div>
                          </div>

                          <div class="clearfix"></div><hr>

                          <div class="col-md-6">
                            <div class="form-group">
                              <label> REASON FOR LEAVING THE STATION <i class="required">*</i></label>
                              <input type="text" class="form-control uppercase"  ng-model="data.LeavePermitApplication.reason_for_leaving" data-validation-engine="validate[required]">
                            </div>
                          </div>

                          <div class="col-md-6">
                            <div class="form-group">
                              <label> CHARGE HANDED OVER TO: <i class="required">*</i></label>
                              <input type="text" class="form-control uppercase"  ng-model="data.LeavePermitApplication.charge_handed" data-validation-engine="validate[required]">
                            </div>
                          </div>

                          <div class="col-md-6">
                            <div class="form-group">
                              <label> DATE FILED <i class="required">*</i></label>
                              <input type="text" class="form-control datepicker" id="date" ng-model="data.LeavePermitApplication.date_filed" data-validation-engine="validate[required]">
                            </div>
                          </div>

                             <div class="col-md-6">
                           <div class="form-group">
                          <h5><strong>Period of  Absence:</strong></h5>
                           </div>
                             </div>

                          <div class="col-md-3">
                            <div class="form-group">
                              <label> FROM : <i class="required">*</i></label>
                              <input type="text" class="form-control datepicker" id="date" ng-model="data.LeavePermitApplication.date_from" data-validation-engine="validate[required]">
                            </div>
                          </div>

                          <div class="col-md-3">
                            <div class="form-group">
                              <label> TO : <i class="required">*</i></label>
                              <input type="text" class="form-control datepicker" id="date" ng-model="data.LeavePermitApplication.date_to" data-validation-engine="validate[required]">
                            </div>
                          </div>


                        </div>  
                      </form>
                      <hr>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      <div class="row">
          <div class="col-md-2 pull-right">
            <button class="btn btn-primary btn-sm btn-block" ng-click="update()">UPDATE</button>
          </div>
        </div>
    </div>
  </div>
</div>
<script>
$('#form').validationEngine('attach');
</script>

    </div>
  </div>
</div>