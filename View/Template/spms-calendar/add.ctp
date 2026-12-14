<?php if (hasAccess('spms calendar/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW SPMS CALENDAR ACTIVITY </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.SpmsCalendar.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ACTIVITY <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.SpmsCalendar.activity" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <h3 class="table-top-title"> SPMS ACTIVITY </h3>
          <div class="clearfix"></div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp;ADD RECORD</button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th class="w30px" rowspan="2" >#</th>
                  <th class="text-center" style="width: 20%" rowspan="2"> ACTIVITY </th>
                  <th class="text-center" rowspan="2"> PERSON/UNIT<br>RESPONSIBLE </th>
                  <th class="text-center" rowspan="2"> SUBMIT TO </th>
                  <th class="text-center" colspan="3"> {{ last_year }} </th>
                  <th class="text-center" colspan="12"> {{ current_year }} SCHEDULE </th>
                  <th class="text-center" style="width: 10%"></th> 
                </tr>
                <tr>
                  <th>OCT.</th>
                  <th>NOV.</th>
                  <th>DEC.</th>
                  <th>JAN.</th>
                  <th>FEB.</th>
                  <th>MAR.</th>
                  <th>APR.</th>
                  <th>MAY.</th>
                  <th>JUN.</th>
                  <th>JUL.</th>
                  <th>AUG.</th>
                  <th>SEP.</th>
                  <th>OCT.</th>
                  <th>NOV.</th>
                  <th>DEC.</th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.SpmsCalendarSub" ng-if = "sub.type == 'N/A'">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left uppercase">{{ sub.activity }}</td>
                  <td class="text-left uppercase">{{ sub.responsible }}</td>
                  <td class="text-left uppercase">{{ sub.submit_to }}</td>
                  <td class="text-center">{{ sub.ly_oct }}</td>
                  <td class="text-center">{{ sub.ly_nov }}</td>
                  <td class="text-center">{{ sub.ly_dec }}</td>
                  <td class="text-center">{{ sub.cy_jan }}</td>
                  <td class="text-center">{{ sub.cy_feb }}</td>
                  <td class="text-center">{{ sub.cy_mar }}</td>
                  <td class="text-center">{{ sub.cy_apr }}</td>
                  <td class="text-center">{{ sub.cy_may }}</td>
                  <td class="text-center">{{ sub.cy_jun }}</td>
                  <td class="text-center">{{ sub.cy_jul }}</td>
                  <td class="text-center">{{ sub.cy_aug }}</td>
                  <td class="text-center">{{ sub.cy_sep }}</td>
                  <td class="text-center">{{ sub.cy_oct }}</td>
                  <td class="text-center">{{ sub.cy_nov }}</td>
                  <td class="text-center">{{ sub.cy_dec }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr>
                  <th class="text-center" colspan="20">1st Semester (January - June)</th>
                </tr>
                <tr ng-repeat="sub in data.SpmsCalendarSub" ng-if = "sub.type == '1st Semester (January - June)'">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left uppercase">{{ sub.activity }}</td>
                  <td class="text-left uppercase">{{ sub.responsible }}</td>
                  <td class="text-left uppercase">{{ sub.submit_to }}</td>
                  <td class="text-center">{{ sub.ly_oct }}</td>
                  <td class="text-center">{{ sub.ly_nov }}</td>
                  <td class="text-center">{{ sub.ly_dec }}</td>
                  <td class="text-center">{{ sub.cy_jan }}</td>
                  <td class="text-center">{{ sub.cy_feb }}</td>
                  <td class="text-center">{{ sub.cy_mar }}</td>
                  <td class="text-center">{{ sub.cy_apr }}</td>
                  <td class="text-center">{{ sub.cy_may }}</td>
                  <td class="text-center">{{ sub.cy_jun }}</td>
                  <td class="text-center">{{ sub.cy_jul }}</td>
                  <td class="text-center">{{ sub.cy_aug }}</td>
                  <td class="text-center">{{ sub.cy_sep }}</td>
                  <td class="text-center">{{ sub.cy_oct }}</td>
                  <td class="text-center">{{ sub.cy_nov }}</td>
                  <td class="text-center">{{ sub.cy_dec }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr>
                  <th class="text-center" colspan="20">2nd Semester (July - December)</th>
                </tr>
                <tr ng-repeat="sub in data.SpmsCalendarSub" ng-if = "sub.type == '2nd Semester (July - December)'">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left uppercase">{{ sub.activity }}</td>
                  <td class="text-left uppercase">{{ sub.responsible }}</td>
                  <td class="text-left uppercase">{{ sub.submit_to }}</td>
                  <td class="text-center">{{ sub.ly_oct }}</td>
                  <td class="text-center">{{ sub.ly_nov }}</td>
                  <td class="text-center">{{ sub.ly_dec }}</td>
                  <td class="text-center">{{ sub.cy_jan }}</td>
                  <td class="text-center">{{ sub.cy_feb }}</td>
                  <td class="text-center">{{ sub.cy_mar }}</td>
                  <td class="text-center">{{ sub.cy_apr }}</td>
                  <td class="text-center">{{ sub.cy_may }}</td>
                  <td class="text-center">{{ sub.cy_jun }}</td>
                  <td class="text-center">{{ sub.cy_jul }}</td>
                  <td class="text-center">{{ sub.cy_aug }}</td>
                  <td class="text-center">{{ sub.cy_sep }}</td>
                  <td class="text-center">{{ sub.cy_oct }}</td>
                  <td class="text-center">{{ sub.cy_nov }}</td>
                  <td class="text-center">{{ sub.cy_dec }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.SpmsCalendarSub == ''">
                  <td class="text-center" colspan="20">No data available.</td>
                </tr>
              </tbody>
            </table>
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
<?php echo $this->element('modals/employee/searched-employee-modal') ?>
<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>

<div class="modal fade" id="add-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD RECORD </h4>
      </div>
      <div class="modal-body">
        <form id="record_form">
          <div class="col-md-12">
            <div class="form-group">
              <label> ACTIVITY <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.activity" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PERSON/UNIT RESPONSIBLE <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.responsible" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUBMIT TO </label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.submit_to"></textarea>
            </div>
          </div>
          <div class="col-md-12" >
            <div class="form-group">
              <label> TYPE <i class="required">*</i></label>
              <select class="form-control" ng-model="record.type" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="N/A">N/A</option>
                <option value="1st Semester (January - June)">1st Semester (January - June)</option>
                <option value="2nd Semester (July - December)">2nd Semester (July - December)</option>
              </select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> LAST YEAR OCT. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.ly_oct">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> LAST YEAR NOV. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.ly_nov">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> LAST YEAR DEC. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.ly_dec">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-3">
            <div class="form-group">
              <label> JAN. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_jan">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> FEB. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_feb">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> MAR. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_mar">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> APR. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_apr">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> MAY. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_may">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> JUN. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_jun">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> JUL. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_jul">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> AUG. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_aug">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> SEP. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_sep">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> OCT. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_oct">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> NOV. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_nov">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> DEC. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_dec" >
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
        <h4 class="modal-title uppercase"> UPDATE ALLOWANCE </h4>
      </div>
      <div class="modal-body">
        <form id="edit_record_form">
          <div class="col-md-12">
            <div class="form-group">
              <label> ACTIVITY <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.activity" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PERSON/UNIT RESPONSIBLE <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.responsible" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUBMIT TO </label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.submit_to"></textarea>
            </div>
          </div>
          <div class="col-md-12" >
            <div class="form-group">
              <label> TYPE <i class="required">*</i></label>
              <select class="form-control" ng-model="record.type" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="N/A">N/A</option>
                <option value="1st Semester (January - June)">1st Semester (January - June)</option>
                <option value="2nd Semester (July - December)">2nd Semester (July - December)</option>
              </select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> LAST YEAR OCT. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.ly_oct">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> LAST YEAR NOV. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.ly_nov">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> LAST YEAR DEC. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.ly_dec">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-3">
            <div class="form-group">
              <label> JAN. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_jan">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> FEB. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_feb">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> MAR. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_mar">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> APR. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_apr">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> MAY. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_may">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> JUN. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_jun">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> JUL. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_jul">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> AUG. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_aug">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> SEP. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_sep">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> OCT. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_oct">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> NOV. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_nov">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> DEC. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.cy_dec" >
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