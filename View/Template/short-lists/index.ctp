<?php if (hasAccess('shortlist/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> SHORTLISTED APPLICANTS </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist" style="cursor: pointer;">
          <li class="nav-item {{ $index == 0 ? 'active' : '' }}" ng-repeat="sub in selectionProcess">
            <a class="nav-link" data-target ="#{{ description }}" role="tab" data-toggle="tab" ng-click="setData(sub)">{{ sub.value }}</a>
          </li>
        </ul>
        <div class="tab-content">
          <div class="tab-pane {{ index == 0 ? 'active' : '' }}" role="tabpanel" id="{{ description }}">
            <div class="clearfix"></div><hr>
            <div class="col-md-8">
              <div class="btn-group btn-group-sm btn-min">
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('shortlist/print', $currentUser)): ?>
                <button ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                <?php endif ?>
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
            <div class="col-md-4 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(searchTxt)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div> 
            <div class="clearfix"></div><hr>
            <div class="single-table mb-5">
              <div class="table-responsive">
                <table class="table table-bordered text-center">
                  <thead>
                    <tr class="bg-info">
                      <th class="w30px">#</th>
                      <th class="text-center"> REFERENCE </th>
                      <th class="text-center"> APPLICANT NAME </th>
                      <th class="text-center"> EMAIL </th>
                      <th class="text-center"> POSITION TITLE </th>
                      <th class="text-center"> REMARKS </th>
                      <th class="text-center"> DATE ADDED </th>
                      <th id="action"></th> 
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="data in shortlists">
                      <td>{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                      <td class="text-center">{{ data.reference }}</td>
                      <td class="text-left uppercase">{{ data.full_name }}</td>
                      <td class="text-left uppercase">{{ data.email }}</td>
                      <td class="text-left uppercase">{{ data.position_name }}</td>
                      <td class="text-left uppercase">{{ data.remarks }}</td>
                      <td class="text-center">{{ data.date }}</td>
                      <td>
                        <div class="btn-group btn-group-xs">
                          <?php if (hasAccess('shortlist/view', $currentUser)): ?>
                          <a href="#/short-lists/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                          <?php endif ?>
                          <a href="javascript:void(0)" ng-click="sendMail(data)" class="btn btn-info" title="SEND EMAIL"><i class="fa fa-envelope"></i></a>
                        </div>
                      </td>
                    </tr>
                    <tr ng-show="shortlists == ''">
                      <td colspan="8" class="text-center">No available data</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          
            <div class="col-md-12">
              <ul class="pagination pull-right">
                <li class="page-item">
                  <a class="page-link" href="javascript:void(0)" ng-click="pending({ page: 1, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, office_id: office_id, position_id: position_id,employmentStatusId : employmentStatusId})"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="page-item prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                  <a class="page-link" href="javascript:void(0)" ng-click="pending({ page: paginator.page - 1, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, office_id: office_id, position_id: position_id,employmentStatusId : employmentStatusId })">&laquo;</a>
                </li>
                <li ng-repeat="page in pages" class="page-item {{ paginator.page == page.number ? 'active':''}}" >
                  <a class="page-link" href="javascript:void(0)" class="text-center" ng-click="pending({ page: page.number, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, office_id: office_id, position_id: position_id,employmentStatusId : employmentStatusId })">{{ page.number }}</a>
                </li>
                <li class="page-item nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                  <a class="page-link" href="javascript:void(0)" ng-click="pending({ page: paginator.page + 1, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, office_id: office_id, position_id: position_id,employmentStatusId : employmentStatusId })">&raquo;</a>
                </li>
                <li class="page-item">
                  <a class="page-link" href="javascript:void(0)" ng-click="pending({ page: paginator.pageCount, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, office_id: office_id, position_id: position_id,employmentStatusId : employmentStatusId })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="paginator.pageCount > 0">
                <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
              </div>
            </div>
       
          </div>
        </div>
      </div>   
    </div>
  </div>
</div>
<?php endif ?>

<div class="modal fade" id="send-mail-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title">SEND EMAIL</h4>
      </div>
      <div class="modal-body">
        <form id="form-mail">  
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE </label>
              <input type="text" class="form-control datepicker" ng-model="mail.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> TIME </label>
              <input type="text" class="form-control clockpicker" ng-model="mail.time" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PLACE </label>
              <textarea type="text" class="form-control" ng-model="mail.place" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="sendEmailFinal(mail)"><i class="fa fa-envelope"></i> SEND</button>
        </div> 
      </div>
    </div>
  </div>
</div>

<style type="text/css">
  .popover.clockpicker-popover{
    z-index:1151 !important;
  }
</style>