  <div>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW ID REQUEST </div>
    <div class="panel-body">
      <div class="col-md-12">
        <form id="form">
          <div class="row">

            <div class="col-md-6">
              <div class="form-group">
                <label> EMPLOYEE # <i class="required">*</i></label>
                <input type="text" class="form-control uppercase" ng-model="data.IdRequest.emp_num" data-validation-engine="validate[required]" disabled="">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label> FULL NAME <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.IdRequest.name"  data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label> POSITION <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.IdRequest.designation"  data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>CONTACT NUMBER <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.IdRequest.contact"  data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group">
                <label> PERMANENT ADDRESS <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.IdRequest.permanent_address"  data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label> CONTACT PERSON INCASE OF EMERGENCY <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.IdRequest.contact_person"  data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label> BIRTHDATE <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.IdRequest.date_of_birth"  data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label> GSIS # <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.IdRequest.sss"  data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label> PAG-IBIG # <i class="required">*</i></label>
                <input type="text" class="form-control "ng-model="data.IdRequest.pagIbig"  data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label> TIN # <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.IdRequest.tin"  data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label> PHILHEALTH <i class="required">*</i></label>
                <input type="text" class="form-control "ng-model="data.IdRequest.philHealth"  data-validation-engine="validate[required]">
              </div>
            </div>

          </div>  
        </form>
        <hr>
        <div class="row">
          <div class="col-md-2 pull-right">
            <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
$('#form').validationEngine('attach');
</script>


          

  