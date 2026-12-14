<?php if (hasAccess('nacc job description/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT JOB DESCRIPTION </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> CONTROL NO. </label>
              <input disabled type="text" class="form-control" ng-model="data.JobDescription.reference">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.JobDescription.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> JOB TITLE <i class="required">*</i></label>
              <select selectize ng-model="data.JobDescription.position_id" ng-options="opt.id as opt.value for opt in positions" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> GROUP/DEPARTMENT/DIVISION <i class="required">*</i></label>
              <select selectize ng-model="data.JobDescription.organizational_unit_id" ng-options="opt.id as opt.value for opt in offices" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> REPORTS TO <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.JobDescription.reports_to" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DIRECT REPORTS/SUBORDINATES <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.JobDescription.direct_reports" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> JOB SUMMARY <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.JobDescription.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <h3 class="table-top-title"> MAJOR RESPONSIBILITIES </h3>
          <div class="clearfix"></div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp;ADD RECORD</button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> MAJOR RESPONSIBILITIES </th>
                  <th style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.JobDescriptionSub">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left uppercase">{{ sub.job_description }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.JobDescriptionSub == ''">
                  <td class="text-center" colspan="3">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div>
              <img src="<?php echo $serverUrl ?>assets/img/description.png" class="img-responsive jdImage">
            </div>
          </div>
          <div class="clearfix"></div>
          <div class="col-md-2">
            <ul class="list-group">
              <li class="list-group-item" style="padding: 0px">
                <span class="btn btn-primary btn-block btn-xs btn-file no-border-radius">
                  CHOOSE IMAGE
                  <!-- image/gif,, image/png  -->
                  <input onchange="readURL(this)" type="file" accept="image/gif, image/jpeg , image/png" ng-file>
                </span>
              </li>
              <li class="list-group-item">
                  {{ (data.JobDescription.image.file.name.length > 10)?  ((data.JobDescription.image.file.name | limitTo:10) + '...') : data.JobDescription.image.file.name }}
              </li>
            </ul>
          </div>
        </div>
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" id = "save" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<div class="modal fade" id="add-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD MAJOR RESPONSIBILITY </h4>
      </div>
      <div class="modal-body">
        <form id="record_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> RESPONSIBILITY <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.job_description" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveRecord(record)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> UPDATE MAJOR RESPONSIBILITY </h4>
      </div>
      <div class="modal-body">
        <form id="edit_record_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> RESPONSIBILITY <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.job_description" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateRecord(record)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<script>

  function readURL(input) {

    if (input.files && input.files[0]) {

      var reader = new FileReader();

      reader.onload = function (e) {

        $('.jdImage')

          .attr('src', e.target.result)

          .width(500)

          .height(500)

          .css("border-radius"," 3px")

          .css("margin-bottom"," 5px");

      };

      reader.readAsDataURL(input.files[0]);

    }

  }

</script>