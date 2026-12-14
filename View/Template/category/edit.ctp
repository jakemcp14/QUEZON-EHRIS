<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> UPDATE COMPETENCY ASSESSMENT CATEGORY</div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> COMPETENCY ASSESSMENT CATEGORY <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Category.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
        </div>
        <div class="row">    
          <div class="col-md-2 pull-left">
            <a class="btn btn-primary btn-sm btn-block" ng-click="addDescription()"> ADD RECORD </a>
          </div>
          <div class="clearfix"></div><hr>
          <div class = "col-md-12">
            <table class="table table-bordered center">
              <thead class="bg-info">
                <th class="text-center" style="width: 3%;">#</th>
                <th class="text-center"> DESCRIPTION </th>
                <th class="text-center" style="width: 10%;"></th>
              </thead>
              <tbody>
                <tr ng-repeat="datas in data.CategoryDescription">
                  <td class="w30px">{{ $index + 1 }}</td>
                  <td class= "text-left  uppercase">{{ datas.description }}</td>
                  <td class="text-center">
                    <div class="btn-group btn-group-xs">
                      <a href="javascript:void(0)" class="btn btn-sm btn-success" ng-click="editDescription($index, datas)"><i class="fa fa-edit"></i></a>
                      <a href="javascript:void(0)" class="btn btn-sm btn-danger" ng-click="removeDescription($index)"><i class="fa fa-trash"></i></a>
                    </div>
                  </td>
                </tr>
                <tr ng-if="data.CategoryDescription == ''">
                  <td colspan="3" class="text-center">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div> 
      </form>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" ng-click="update()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
$('#form').validationEngine('attach');
</script>
<div class="modal fade" id="add-description-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">ADD DESCRIPTION</h4>
      </div>
      <div class="modal-body">
        <form id="formModal">
          <div class="col-md-12">
            <div class="form-group">
              <label>DESCRIPTION <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="adata.description" data-validation-engine="validate[required]">
            </div>
          </div> 
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveDescription(adata)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-description-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">EDIT DESCRIPTION</h4>
      </div>
      <div class="modal-body">
        <form id="editformModal">
          <div class="col-md-12">
            <div class="form-group">
              <label>DESCRIPTION <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="adata.description" data-validation-engine="validate[required]">
            </div>
          </div> 
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateDescription(adata)">SAVE</button>
      </div>
    </div>
  </div>
</div>