<?php if (hasAccess('accomplishment report approval/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> UPDATE ACCOMLISHMENT REPORT </div>
  <div class="panel-body">
    <div class="col-md-12">        
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
              <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxt" ng-enter="searchEmployee({ search: searchTxt })">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> EMPLOYEE <i class="required">*</i></label>
              <table class="table table-bordered">
                <tr>
                  <td style="{{ data.AccomplishmentReport.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.AccomplishmentReport.employee_name }}</td>
                  <td style="{{ data.AccomplishmentReport.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.AccomplishmentReport.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.AccomplishmentReport.employee_name = null; data.AccomplishmentReport.employee_id = null;" ng-init="data.AccomplishmentReport.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th class = "text-center" colspan="2">EMPLOYEE INFORMATION</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="text-left" style="width: 15%"> EMPLOYEE NUMBER </th>
                  <td class="text-left uppercase">{{ data.AccomplishmentReport.emp_num }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> EMPLOYEE NAME </th>
                  <td class="text-left uppercase">{{ data.AccomplishmentReport.employee_name }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> POSITION </th>
                  <td class="text-left uppercase">{{ data.AccomplishmentReport.position }}</td>   
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-4">
            <div class="form-group">
              <label> CONTROL NO. <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.AccomplishmentReport.control_no" data-validation-engine="validate[required]" disabled="">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> PERIOD (FROM) <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.AccomplishmentReport.period_from"  data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> PERIOD (TO) <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.AccomplishmentReport.period_to"  data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <h3 class="table-top-title"> WORK ACCOMPLISHMENTS </h3>
          <div class="clearfix"></div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp;ADD RECORD</button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;" rowspan="2"> # </th>
                  <th class="text-center" colspan="2"> DATE </th>
                  <th class="text-center" colspan="2"> TIME (DURATION) </th>
                  <th class="text-center" rowspan="2"> SPECIFIC OF WORK ACCOMPLISHED </th>
                  <th class="text-center" colspan="3"> Authorized to claim for<br>(please select one) </th>
                  <th class="text-center" rowspan="2"> REMARKS </th>
                  <th style="width: 100px" rowspan="2"></th>
                </tr>
                <tr class="bg-info">
                  <th class="text-center"> DAY </th>
                  <th class="text-center"> Day of the <br> Week </th>
                  <th class="text-center"> FROM </th>
                  <th class="text-center"> TO </th>
                  <th class="text-center"> OT PAY </th>
                  <th class="text-center"> COC </th>
                  <th class="text-center"> OT PAY & COC </th>
                </tr>

              </thead>
              <tbody>
                <tr ng-repeat="sub in data.AccomplishmentReportSub">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-center">{{ sub.day }}</td>
                  <td class="text-left uppercase">{{ sub.day_word }}</td>
                  <td class="text-center">{{ sub.duration_from }}</td>
                  <td class="text-center">{{ sub.duration_to }}</td>
                  <td class="text-left">{{ sub.work }}</td>
                  <td class="text-center">{{ sub.ot_pay }}</td>
                  <td class="text-center">{{ sub.coc }}</td>
                  <td class="text-center">{{ sub.ot_pay_coc }}</td>
                  <td class="text-left">{{ sub.remarks }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.AccomplishmentReportSub != ''">
                  <th class="text-right" colspan="6"> TOTAL </th>
                  <th class="text-center">{{ data.AccomplishmentReport.total_ot }}</th>
                  <th class="text-center">{{ data.AccomplishmentReport.total_coc }}</th>
                  <th class="text-center">{{ data.AccomplishmentReport.total_ot_coc }}</th>
                  <th colspan="2"></th>
                </tr>
                <tr ng-if="data.AccomplishmentReportSub == ''">
                  <td class="text-center" colspan="11">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="clearfix"></div><hr>
          <div class="col-md-3">
            <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImage()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
          </div>
          <div class="clearfix"></div><hr>

          <div class="col-md-12">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th class = "text-left" colspan="4">UPLOADED FILES</th>
                </tr>
                <tr>
                  <th class="w30px text-center">#</th>
                  <th class="text-center">FILE NAME</th>
                  <th class="text-center" style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="data in accomplishmentImage">
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                  <td class="uppercase text-center">
                    <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImage($index,data)"><i class="fa fa-trash"></i></button>
                  </td>
                </tr>
                <tr ng-if = "accomplishmentImage == ''">
                  <td class="text-center" colspan="3">No data available . . .</td>
                </tr>
              </tbody>
            </table>
          </div>

        </div>  
      </form>
    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-2 pull-right">
        <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="searched-employee-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title"><i class="fa fa-search"></i> SEARCH RESULT - (keyword: {{ searchTxt }})</i></h4>
      </div>

      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <table class="table table-bordered vcenter table-striped table-condensed">
              <thead>
                <tr>
                  <th class="w30px">#</th>
                  <th class="text-center">ID NUMBER</th>
                  <th class="text-center">NAME</th>
                  <th class="text-center w100px">TYPE</th>
                  <th class="w30px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="employee in employees">
                  <td>{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                  <td class="uppercase text-center">{{ employee.code }}</td>
                  <td class="uppercase text-center">{{ employee.name }}</td>
                  <td class="uppercase text-center">{{ employee.type }}
                  </td>
                  <td>
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selected(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginator.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: 1 ,search: searchTxt})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page - 1, search: searchTxt })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                        <a href="javascript:void(0)" class="text-center" ng-click="searchEmployee({ page: page.number, search: searchTxt })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page + 1, search: searchTxt })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.pageCount, search: searchTxt })">&raquo;&raquo;</a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                    <sup class="text-primary text-center">Page {{ paginator.page }} out of {{ paginator.pageCount }}</sup>
                
                  </td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>  
      </div> 

      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="employeeData(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div> 
        
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>
<?php endif ?>
<style type="text/css">
  .clockpicker-popover {
    z-index: 999999;
  }
</style>
<div class="modal fade" id="add-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD WORK ACCOMPLISHMENT </h4>
      </div>
      <div class="modal-body">
        <form id="record_form">         
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="record.date"  data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">  
            <div class="form-group">
              <label> TIME DURATION (FROM) </label><i class="required">*</i>
              <div class="input-group clockpicker">
                <input type="text" autocomplete = "false" class="form-control uppercase" ng-model="record.duration_from" id="time">
                <span class="input-group-addon">
                  <span class="glyphicon glyphicon-time"></span>
                </span>
              </div>
            </div>
          </div>
          <div class="col-md-6">  
            <div class="form-group">
              <label> TIME DURATION (TO) </label><i class="required">*</i>
              <div class="input-group clockpicker">
                <input type="text" autocomplete = "false" class="form-control uppercase" ng-model="record.duration_to" id="time">
                <span class="input-group-addon">
                  <span class="glyphicon glyphicon-time"></span>
                </span>
              </div>
            </div>
          </div>    
          <div class="col-md-12">
            <div class="form-group">
              <label> WORK ACCOMPLISHED <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="record.work"  data-validation-engine="validate[required]"></textarea>
            </div>
          </div>       
          <div class="col-md-6">
            <div class="form-group">
              <label> OT PAY (HOUR) </label>
              <input type="number" class="form-control" ng-model="record.ot_pay_hour" min="1" max="24" ng-change = "computeTime()">
            </div>
          </div>         
          <div class="col-md-6">
            <div class="form-group">
              <label> OT PAY (MINUTES) </label>
              <input type="number" class="form-control" ng-model="record.ot_pay_minute" min="1" max="60" ng-change = "computeTime()">
            </div>
          </div>         
          <div class="col-md-6">
            <div class="form-group">
              <label> COC (HOUR) </label>
              <input type="number" class="form-control" ng-model="record.coc_hour" min="1" max="24" ng-change = "computeTime()">
            </div>
          </div>         
          <div class="col-md-6">
            <div class="form-group">
              <label> COC (MINUTES) </label>
              <input type="number" class="form-control" ng-model="record.coc_minute" min="1" max="60" ng-change = "computeTime()">
            </div>
          </div>      
          <div class="col-md-12">
            <div class="form-group">
              <label> OT PAY & COC </label>
              <input type="text" disabled="" class="form-control" ng-model="record.ot_pay_coc" >
            </div>
          </div>   
          <div class="col-md-12">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="record.remarks"  data-validation-engine="validate[required]"></textarea>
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
        <h4 class="modal-title uppercase"> UPDATE WORK ACCOMPLISHMENT </h4>
      </div>
      <div class="modal-body">
        <form id="edit_record_form">         
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="record.date"  data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">  
            <div class="form-group">
              <label> TIME DURATION (FROM) </label><i class="required">*</i>
              <div class="input-group clockpicker">
                <input type="text" autocomplete = "false" class="form-control uppercase" ng-model="record.duration_from" id="time">
                <span class="input-group-addon">
                  <span class="glyphicon glyphicon-time"></span>
                </span>
              </div>
            </div>
          </div>
          <div class="col-md-6">  
            <div class="form-group">
              <label> TIME DURATION (TO) </label><i class="required">*</i>
              <div class="input-group clockpicker">
                <input type="text" autocomplete = "false" class="form-control uppercase" ng-model="record.duration_to" id="time">
                <span class="input-group-addon">
                  <span class="glyphicon glyphicon-time"></span>
                </span>
              </div>
            </div>
          </div>    
          <div class="col-md-12">
            <div class="form-group">
              <label> WORK ACCOMPLISHED <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="record.work"  data-validation-engine="validate[required]"></textarea>
            </div>
          </div>       
          <div class="col-md-6">
            <div class="form-group">
              <label> OT PAY (HOUR) </label>
              <input type="number" class="form-control" ng-model="record.ot_pay_hour" min="1" max="24" ng-change = "computeTime()">
            </div>
          </div>         
          <div class="col-md-6">
            <div class="form-group">
              <label> OT PAY (MINUTES) </label>
              <input type="number" class="form-control" ng-model="record.ot_pay_minute" min="1" max="60" ng-change = "computeTime()">
            </div>
          </div>         
          <div class="col-md-6">
            <div class="form-group">
              <label> COC (HOUR) </label>
              <input type="number" class="form-control" ng-model="record.coc_hour" min="1" max="24" ng-change = "computeTime()">
            </div>
          </div>         
          <div class="col-md-6">
            <div class="form-group">
              <label> COC (MINUTES) </label>
              <input type="number" class="form-control" ng-model="record.coc_minute" min="1" max="60" ng-change = "computeTime()">
            </div>
          </div>      
          <div class="col-md-12">
            <div class="form-group">
              <label> OT PAY & COC </label>
              <input type="text" disabled="" class="form-control" ng-model="record.ot_pay_coc" >
            </div>
          </div>   
          <div class="col-md-12">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="record.remarks"  data-validation-engine="validate[required]"></textarea>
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

<style>
  .fileUpload {
    position: relative;
    overflow: hidden;
    margin: 10px 3px;
  }
  .fileUpload input.upload {
    position: absolute;
    top: 0;
    right: 0;
    margin: 0;
    padding: 0;
    font-size: 20px;
    cursor: pointer;
    opacity: 0;
    background-color:#fff;
    filter: alpha(opacity=0);
  }

  .filenameupload {
    width:50%;  
  }

  #upload_prev {
    font-size: 
    width: 50%;
    padding:0.5em 1em 1.5em 1em;
  }

  #upload_prev span {
    display: flex;
    padding: 0 5px;
    font-size:14px;
  }

  p.close {
    cursor: pointer;
  }
</style>
<script>

  $(document).on('click','#close',function(){

    $(this).parents('span').remove();

  })

  document.getElementById('accomplishmentImage').onchange = uploadOnChange;
  function uploadOnChange() {
    // document.getElementById("uploadFile").value = this.value;
    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
        filename = filename.substring(lastIndex + 1);
    }
    var files = $('#accomplishmentImage')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prev").append('<span><u>'+'<div class="filenameupload">'+files[i].name+'</u></div>'+'<p id = "close" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
}
</script>
<style>
  .imagewrap {display:inline-block;position:relative;}
</style>

<div class="modal fade" id="edit-upload-image" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">ADD FILE</h4>
      </div>
      <div class="modal-body">
        <div class="col-md-3">
          <center>
            <ul class="list-group">
              <span class="btn btn-primary btn-block btn-sm btn-file">
                UPLOAD FILE
                <input ng-file-model="files" id="accomplishmentImage" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImages(files)">ADD</button>
      </div>
    </div>
  </div>
</div>