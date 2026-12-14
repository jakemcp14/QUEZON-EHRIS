<div>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT </div>
    <div class="panel-body">
    	<div class="col-md-12">
    	  <form id="form">
          <div class="row">

           
            <div class="col-md-6">
              <div class="form-group">
                  <label>REFFERENCE NO.<i class="required"></i></label>
                  <input type="text" class="form-control uppercase" disabled ng-model="data.Reward.reference" data-validation-engine="">
                </div>
              </div>

              <div class="col-md-6">
              <div class="form-group">
                <label>EMPLOYEE <i class="required">*</i></label>
                <select class="form-control uppercase" ng-model="data.Reward.employeesID" ng-change="getEmployee(data.Reward.employeesID)" ng-options="opt.id as opt.value for opt in employees" data-validation-engine="validate[required]">               
                </select>
              </div>
            </div>
            
           <div class="col-md-6">
              <div class="form-group">
                <label>TYPE <i class="required">*</i></label>
                <select class="form-control uppercase" ng-model="data.Reward.type" data-validation-engine="validate[required]">
                <option value="Reward">Reward</option>
                <option value="Recognition">Recognition</option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>LOCATION <i class="required"></i></label>
                <input type="form" class="form-control uppercase"  ng-model="data.Reward.location" data-validation-engine="">
              </div>
            </div>

             <div class="col-md-6">
              <div class="form-group">
                <label>DATE<i class="required">*</i></label>
                <input type="text" class="form-control datepicker" id="date" ng-model="data.Reward.date" ng-change="computeAge(data.Reward.date)" data-validation-engine="validate[required]">
              </div>
            </div>


           <div class="col-md-6">
              <div class="form-group">
                <label>REMARKS <i class="required"></i></label>
                <input type="form" class="form-control uppercase"  ng-model="data.Reward.remarks" data-validation-engine="">
              </div>
            </div>
            </div>



          <div class="clearfix"></div><hr>
          <div class="row">    
            <div class="col-md-2 pull-left">
              <a class="btn btn-warning btn-sm btn-block" ng-click="addGuest()">ADD GUEST</a>
            </div>
            <div class="clearfix"></div><hr>
            <div class = "col-md-12">
              <table class="table table-bordered center">
                <thead class="bg-primary">
                  <th class="" style="width: 5%">#</th>
                  <th class="">NAME</th>
                  <th class="">POSITION</th>
                  <th class="" style="width: 8%"></th>
                </thead>
                <tbody>
                  <tr ng-repeat="datas in data.Guest">
                    <td class="" style="width: 5%">{{ $index + 1 }}</td>
                    <td class=" uppercase text-center">{{ datas.name }}</td>
                    <td class=" uppercase text-center">{{ datas.position }}</td>
                    <td class="" style="width: 8%">
                      <a href="javascript:void(0)" class="btn btn-sm btn-danger" ng-click="removeGuest($index)"><i class="fa fa-trash"></i></a>
                      <a href="javascript:void(0)" class="btn btn-sm btn-success" ng-click="editGuest($index, datas)"><i class="fa fa-edit"></i></a>
                    </td>
                  </tr>
                  <tr ng-if="data.Guest == '' || data.Guest == null">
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

$('#formModal').validationEngine('attach');

$('#editformModal').validationEngine('attach');

</script>

<!-- edit guest modal -->

<div class="modal fade" id="add-guest-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">ADD GUEST</h4>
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
              <label>POSITION <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="adata.position" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveGuest(adata)">SAVE</button>
      </div>
    </div>
  </div>
</div>

<!-- edit guest modal -->

<div class="modal fade" id="edit-guest-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">EDIT GUEST</h4>
      </div>
      <div class="modal-body">
        <form id="editformModal">
          <div class="col-md-12">
            <div class="form-group">
              <label>Name <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="adata.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label>POSITION <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="adata.position" data-validation-engine="validate[required]">
            </div>
          </div>   
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateGuest(adata)">SAVE</button>
      </div>
    </div>
  </div>
</div>