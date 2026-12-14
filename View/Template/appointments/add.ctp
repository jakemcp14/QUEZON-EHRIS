  <div>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW APPOINTMENT</div>
    <div class="panel-body">
      <div class="col-md-12">
        <form id="form">
          <div class="row">


             <div class="col-md-6">
              <div class="form-group">
                <label>APPOINTMENT REFFERENCE NO.<i class="required"></i></label>
                  <input type="text" class="form-control uppercase" disabled ng-model="data.Appointment.reference" data-validation-engine="validate[required]">
                </div>
              </div>

             <div class="col-md-6">
              <div class="form-group">
                <label>EMPLOYEE <i class="required">*</i></label>
                <select class="form-control uppercase" ng-model="data.Appointment.employeesId" ng-change="getEmployee(data.Appointment.employeesId)" ng-options="opt.id as opt.value for opt in employees" data-validation-engine="validate[required]">
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>EMAIL ADDRESS <i class="required">*</i></label>
                <input type="form" class="form-control uppercase"  ng-model="data.Appointment.email" data-validation-engine="validate[required]">
              </div>
            </div>

              <div class="col-md-3">
              <div class="form-group">
                <label>APPOINTMENT DATE<i class="required">*</i></label>
                <input type="text" class="form-control datepicker" id="date" ng-model="data.Appointment.date"  data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-3">
              <div class="form-group">
                <label>APPOINTMENT TIME<i class="required">*</i></label>
                <input type="text" class="form-control clockpicker" id="canvass_time" ng-model="data.Appointment.time"  data-validation-engine="validate[required]">
              </div>
            </div>

            <!-- <div class="col-md-3">
              <div class="form-group">
                <label>APPOINTMENT TIME<i class="required">*</i></label>
                <text type="text" class="form-control clockpicker" id="canvass_time" ng-model="data.Appointment.date" data-validation-engine="validate[required]">
              </div>
            </div> -->
            
           <div class="col-md-6">
              <div class="form-group">
                <label>ADDRESS <i class="required">*</i></label>
                <input type="form" class="form-control uppercase"  ng-model="data.Appointment.address" data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>PURPOSE <i class="required">*</i></label>
                <textarea type="form" class="form-control uppercase"  ng-model="data.Appointment.purpose" data-validation-engine="validate[required]"></textarea>
              </div>
            </div>
            </div>
             <div class="clearfix"></div><hr>
        </form>
    <!--     <hr> -->
        <div class="row">
          <div class="col-md-2 pull-right">
            <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>
