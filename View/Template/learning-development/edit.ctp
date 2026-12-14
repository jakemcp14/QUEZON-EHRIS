<div>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT </div>
    <div class="panel-body">
      <div class="col-md-12">
        <form id="form">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label> REFERENCE <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.LearningDevelopment.reference" data-validation-engine="validate[required]" disabled="">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> EMPLOYEES NAME <i class="required">*</i></label>
                <select class="form-control uppercase" ng-model="data.LearningDevelopment.employeesId" ng-change="getEmployee(data.LearningDevelopment.employeesId)" ng-options="opt.id as opt.value for opt in employee" data-validation-engine="validate[required]">
                <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> TRAINING PROVIDERS <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.LearningDevelopment.training_providers" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> RESOURCE PERSON <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.LearningDevelopment.resource_person" data-validation-engine="validate[required]" >
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> TRAINING FACILITIES <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.LearningDevelopment.training_facility" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> TRAINING TITLES <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.LearningDevelopment.training_title" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="clearfix"></div><hr>
          </div>
             <div class="row">    
            <div class="col-md-2 pull-left">
              <a class="btn btn-success btn-sm btn-block" ng-click="addSeminar()">ADD SEMINAR/TRAINING</a>
            </div>
            <div class="clearfix"></div><hr>
            <div class = "col-md-12">
              <table class="table table-bordered center">
                <thead class="bg-primary">
                  <th class="" style="width: 3%;">#</th>
                  <th class="" style="width: 62%;">SEMINAR/TRAINING </th>
                  <th style="width: 10%;">DATE</th>
                  <th class="" style="width: 20%;">STATUS </th>
                  <th class="" style="width: 5%;"></th>
                </thead>
                <tbody>
                  <tr ng-repeat="datas in data.Seminars">
                    <td class="w10px">{{ $index + 1 }}</td>
                    <td class="w150px uppercase text-left">{{ datas.seminar }}</td>
                    <td class="w10px uppercase text-center">{{ datas.date }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                      <a href="javascript:void(0)" class="btn btn-sm btn-danger" ng-click="removeSeminar($index)"><i class="fa fa-trash"></i></a>
                      <a href="javascript:void(0)" class="btn btn-sm btn-success" ng-click="editSeminar($index, datas)"><i class="fa fa-edit"></i></a>
                      </div>
                    </td>
                  </tr>
                  <tr ng-if="data.Seminars == ''">
                    <td colspan="6" class="text-center">No data available.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </form>
        <div class="row">
          <div class="col-md-2 pull-right">
            <button class="btn btn-primary btn-sm btn-block" ng-click="update()">UPDATE</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
$('#form').validationEngine('attach');
</script>
<div class="modal fade" id="add-seminar-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">ADD SEMINAR/TRAINING</h4>
      </div>
      <div class="modal-body">
        <form id="formModal">
          <div class="col-md-12">
            <div class="form-group">
              <label>SEMINAR/TRAINING <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="adata.seminar" data-validation-engine="validate[required]">
            </div>
          </div>
            <div class="col-md-12">
              <div class="form-group">
                <label>DATE <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" ng-model="adata.date" data-validation-engine="validate[required]">
              </div>
            </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveSeminar(adata)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-seminar-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">EDIT SEMINAR/TRAINING</h4>
      </div>
      <div class="modal-body">
        <form id="editformModal">
          <div class="col-md-12">
            <div class="form-group">
              <label>SEMINAR/TRAINING <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="adata.seminar" data-validation-engine="validate[required]">
            </div>
          </div>
            <div class="col-md-12">
              <div class="form-group">
                <label>DATE <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" ng-model="adata.date" data-validation-engine="validate[required]">
              </div>
            </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="update(adata)">SAVE</button>
      </div>
    </div>
  </div>
</div>