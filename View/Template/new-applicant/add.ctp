<div>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW </div>
    <div class="panel-body">
      <div class="col-md-12">
        <form id="form">
            <div class="col-md-2 pull-right">
              <div> 
                <img src="<?php echo $serverUrl ?>assets/img/user.jpg" style="width: 200px;" class="img-responsive picture"> 
              </div>
                <ul class="list-group">
                  <li class="list-group-item" style="padding: 0px"> 
                    <span class="btn btn-primary btn-block btn-xs btn-file no-border-radius">
                      CHOOSE IMAGE
                      <input id="picture" onchange="readURL1(this)" type="file" accept="image/gif, image/jpeg , image/png" ng-file>
                    </span> 
                  </li>
                </ul>
              </div>
          <div class="row">
            <div class="col-md-9">
              <div class="form-group">
                <label>REFERENCE NUMBER<i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Crud.reference" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-9">
              <div class="form-group">
                <label>NAME <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Crud.name" data-validation-engine="validate[required]">
              </div>
            </div>
    
            <div class="col-md-9">
              <div class="form-group">
                <label>AGE <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Crud.age" data-validation-engine="validate[required]" disabled="form-control">
              </div>
            </div>
            
            <div class="col-md-9">
              <div class="form-group">
                <label>BIRTHDATE <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" id="bday" ng-change="computeAge(data.Crud.birthday)" ng-model="
                data.Crud.birthday" data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>STATUS <i class="required">*</i></label>
                <select class="form-control" ng-model="data.Crud.crudStatusId" ng-options="opt.id as opt.value for opt in status" data-validation-engine="validate[required]">
                <option value=""></option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>DEPARTMENT <i class="required">*</i></label>
                <select class="form-control" ng-model="data.Crud.crudDepartmentsId" ng-options="opt.id as opt.value for opt in departments" data-validation-engine="validate[required]">
                <option value=""></option>
                </select>
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group">
                <label>CHARACTER <i class="required">*</i></label>
                <textarea class="form-control" ng-model="data.Crud.character"></textarea>
              </div>
            </div>
        <div class="clearfix">
        </div><hr>
          <div class="row">    
            <div class="col-md-3 pull-left">
              <a class="btn btn-warning btn-sm btn-block" ng-click="addBenificiary()">ADD BENIFICIARY</a>
            </div>
            <div class="clearfix"></div><hr>
            <div class = "col-md-12">
              <table class="table table-bordered center">
                <thead class="bg-primary">
                  <th class="w10px">#</th>
                  <th class="w150px">BENIFICIARY</th>
                  <th class="w90px">RELATIONSHIP</th>
                  <th class="w90px">BIRTHDATE</th>
                  <th class="w90px">AGE</th>
                  <th class="w30px"></th>
                </thead>
                <tbody>
                  <tr ng-repeat="datas in data.CrudBenificiary">
                    <td class="w10px">{{ $index + 1 }}</td>
                    <td class="w150px uppercase text-left">{{ datas.name }}</td>
                    <td class="w90px uppercase text-left">{{ datas.relationship }}</td>
                    <td class="w90px uppercase text-left">{{ datas.birthdate }}</td>
                    <td class="w90px uppercase text-left">{{ datas.age }}</td>
                    <td class="w30px">
                      <a href="javascript:void(0)" class="btn btn-sm btn-danger" ng-click="removeBenificiary($index)"><i class="fa fa-trash"></i></a>
                      <a href="javascript:void(0)" class="btn btn-sm btn-success" ng-click="editBenificiary($index, datas)"><i class="fa fa-edit"></i></a>
                    </td>
                  </tr>
                  <tr ng-if="data.CrudBenificiary == ''">
                    <td colspan="6" class="text-center">No data available.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </form>
        <hr>
        <div class="row">
          <div class="col-md-3 pull-right">
            <button class="btn btn-primary btn-sm btn-block" ng-click="savenow()">SAVE</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>

  $('#form').validationEngine('attach');

  $('#formModal').validationEngine('attach');

  $('#editformModal').validationEngine('attach');

</script>
<!-- add benificiary modal -->

<div class="modal fade" id="add-benificiary-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">ADD BENIFICIARIES </h4>
      </div>
      <div class="modal-body">
        <form id="formModal">
          <div class="col-md-12">
            <div class="form-group">
              <label>NAME <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="adata.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label>RELATIONSHIP <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="adata.relationship" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label>BIRTH DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" id="benificiary_bday" ng-model="adata.birthdate" data-validation-engine="validate[required]" ng-change="computeBenificiaryAge(adata.birthdate)">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label>AGE <i class="required">*</i></label>
              <input type="text" class="form-control"  ng-model="adata.age" data-validation-engine="validate[required]" readonly="true">
            </div>
          </div>   
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveBenificiary(adata)">SAVE</button>
      </div>
    </div>
  </div>
</div>

<!-- edit benificiary modal -->

<div class="modal fade" id="edit-benificiary-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">EDIT BENIFICIARY</h4>
      </div>
      <div class="modal-body">
        <form id="editformModal">
          <div class="col-md-12">
            <div class="form-group">
              <label>NAME <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="adata.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label>RELATIONSHIP <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="adata.relationship" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label>BIRTHDAY <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" id="edit_benificiary_bday" ng-model="adata.birthdate" data-validation-engine="validate[required]" ng-change="editBenificiaryAge(adata.birthdate)">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label>AGE <i class="required">*</i></label>
              <input type="text" class="form-control"  ng-model="adata.age" data-validation-engine="validate[required]" readonly="true">
            </div>
          </div>   
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateBenificiary(adata)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<script>

  function readURL1(input) {

    if (input.files && input.files[0]) {

      var reader = new FileReader();

      reader.onload = function (e) {

        $('.picture').attr('src', e.target.result).width(147).height(127).css("border-radius", " 3px").css("margin-bottom", " 5px");

      };

      reader.readAsDataURL(input.files[0]);

    }

  }

  function readURL2(input) {

    if (input.files && input.files[0]) {

      var reader = new FileReader();

      reader.onload = function (e) {

        $('.signature2').attr('src', e.target.result).width(147).height(127).css("border-radius", " 3px").css("margin-bottom", " 5px");

      };

      reader.readAsDataURL(input.files[0]);

    }

  }
</script>



