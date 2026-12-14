<?php if (hasAccess('ces report/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> CES REPORTS  </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#form1" role="tab" data-toggle="tab">CES Report Form 1</a></li>
          <li><a data-target ="#form2" role="tab" data-toggle="tab">CES Report Form 2</a></li>
          <li><a data-target ="#form3" role="tab" data-toggle="tab">CES Report Form 3</a></li>
          <li><a data-target ="#form4" role="tab" data-toggle="tab">CES Report Form 4</a></li>
          <li><a data-target ="#form5" role="tab" data-toggle="tab">CES Report Form 5</a></li>
          <li><a data-target ="#form6" role="tab" data-toggle="tab">CES Report Form 6</a></li>
          <li><a data-target ="#form7" role="tab" data-toggle="tab">CES Report Form 7</a></li>
        </ul>
        <div class="tab-content">

          <div class="tab-pane active" id="form1">
            <div class="clearfix"></div><hr>
            <div class="col-md-8">
              <div class="btn-group btn-group-sm btn-min">
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('ces report/print', $currentUser)): ?>
                  <button ng-click="printForm1()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                <?php endif ?> 
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
            <div class="col-md-4 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered center">
                <thead>
                  <tr class="bg-info">
                    <th class="text-center" rowspan="2"> Item No. </th>
                    <th class="text-center" rowspan="2"> Agency/Position/Office </th>
                    <th class="text-center" rowspan="2"> No. </th>
                    <th class="text-center" rowspan="2"> Salary<br>Grade </th>
                    <th class="text-center" colspan="5"> APPOINTEE </th>
                    <th class="text-center" colspan="2"> OCCUPANT </th>
                  </tr>
                  <tr class="bg-info">
                    <th> Name </th>
                    <th> Status of<br>Appointment </th>
                    <th> Appointing<br>Authority </th>
                    <th> Date of<br>Appointment </th>
                    <th> Present<br>Assignment </th>
                    <th> Name </th>
                    <th> Position per<br>appointment issued </th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in ces_form1">
                    <td class="text-left">{{ data.item_number }}</td>
                    <td class="text-left">{{ data.agency_position_office }}</td>
                    <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                    <td class="text-center">{{ data.salary_grade }}</td>
                    <td class="text-left">{{ data.appointee_name }}</td>
                    <td class="text-left">{{ data.appointee_status }}</td>
                    <td class="text-left">{{ data.appointee_authority }}</td>
                    <td class="text-center">{{ data.appointee_date }}</td>
                    <td class="text-left">{{ data.appointee_assignment }}</td>
                    <td class="text-left">{{ data.occupant_name }}</td>
                    <td class="text-left">{{ data.occupant_position }}</td>
                  </tr>
                  <tr ng-show="ces_form1 == ''">
                    <td colspan="11" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="form1({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="form1({ page: paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&laquo;</a>
              </li>
              <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="form1({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="form1({ page: paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="form1({ page: paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginator.pageCount > 0">
              <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
            </div>
          </div>

          <div class="tab-pane" id="form2">
            <div class="clearfix"></div><hr>
            <div class="col-md-8">
              <div class="btn-group btn-group-sm btn-min">
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('ces report/print', $currentUser)): ?>
                  <button ng-click="printForm2()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                <?php endif ?> 
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
            <div class="col-md-4 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered center">
                <thead>
                  <tr class="bg-info">
                    <th class="text-center" rowspan="2"> # </th>
                    <th class="text-center" rowspan="2"> Name of Official </th>
                    <th class="text-center" rowspan="2"> Nature of Movement </th>
                    <th class="text-center" colspan="4"> FORMER </th>
                    <th class="text-center" colspan="5"> PRESENT </th>
                  </tr>
                  <tr class="bg-info">
                    <th> Position </th>
                    <th> Office </th>
                    <th> Place of<br>Assignment </th>
                    <th> Date of<br>Effectivity </th>
                    <th> Position </th>
                    <th> Status of<br>Appointment </th>
                    <th> Office </th>
                    <th> Place of<br>Assignment </th>
                    <th> Date of<br>Assumption </th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in ces_form2">
                    <td class="text-center">{{ (form2paginator.page - 1) * form2paginator.limit + $index + 1 }}</td>
                    <td class="text-left">{{ data.name }}</td>
                    <td class="text-left">{{ data.nature }}</td>
                    <td class="text-left">{{ data.former_position }}</td>
                    <td class="text-left">{{ data.former_office }}</td>
                    <td class="text-left">{{ data.former_assignment }}</td>
                    <td class="text-center">{{ data.former_effectivity }}</td>
                    <td class="text-center">{{ data.present_position }}</td>
                    <td class="text-left">{{ data.present_status }}</td>
                    <td class="text-left">{{ data.present_office}}</td>
                    <td class="text-left">{{ data.present_assignment }}</td>
                    <td class="text-center">{{ data.present_assumption }}</td>
                  </tr>
                  <tr ng-show="ces_form2 == ''">
                    <td colspan="12" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="form2({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !form2paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="form2({ page: form2paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&laquo;</a>
              </li>
              <li ng-repeat="page in form2pages" class="pagination-page {{ form2paginator.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="form2({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !form2paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="form2({ page: form2paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="form2({ page: form2paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="form2paginator.pageCount > 0">
              <sup class="text-primary">Page {{ form2paginator.pageCount > 0 ? form2paginator.page : 0 }} out of {{ form2paginator.pageCount }}</sup>
            </div>
          </div>

          <div class="tab-pane" id="form3">
            <div class="clearfix"></div><hr>
            <div class="col-md-8">
              <div class="btn-group btn-group-sm btn-min">
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('ces report/print', $currentUser)): ?>
                  <button ng-click="printForm3()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                <?php endif ?> 
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
            <div class="col-md-4 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered center">
                <thead>
                  <tr class="bg-info">
                    <th class="text-center"> # </th>
                    <th class="text-center"> NAME OF OFFICIAL </th>
                    <th class="text-center"> CES STATUS </th>
                    <th class="text-center"> POSITION TITLE </th>
                    <th class="text-center"> PLACE OF ASSIGNMENT </th>
                    <th class="text-center"> NATURE OF LEAVE </th>
                    <th class="text-center"> DURATION OF LEAVE </th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in ces_form3">
                    <td class="text-center">{{ (form3paginator.page - 1) * form3paginator.limit + $index + 1 }}</td>
                    <td class="text-left">{{ data.name }}</td>
                    <td class="text-left">{{ data.status }}</td>
                    <td class="text-left">{{ data.position }}</td>
                    <td class="text-left">{{ data.assignment }}</td>
                    <td class="text-left">{{ data.nature }}</td>
                    <td class="text-center">{{ data.duration }}</td>
                  </tr>
                  <tr ng-show="ces_form3 == ''">
                    <td colspan="7" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="form3({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !form3paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="form3({ page: form3paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&laquo;</a>
              </li>
              <li ng-repeat="page in form3pages" class="pagination-page {{ form3paginator.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="form3({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !form3paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="form3({ page: form3paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="form3({ page: form3paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="form3paginator.pageCount > 0">
              <sup class="text-primary">Page {{ form3paginator.pageCount > 0 ? form3paginator.page : 0 }} out of {{ form3paginator.pageCount }}</sup>
            </div>
          </div>

          <div class="tab-pane" id="form4">
            <div class="clearfix"></div><hr>
            <div class="col-md-8">
              <div class="btn-group btn-group-sm btn-min">
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('ces report/print', $currentUser)): ?>
                  <button ng-click="printForm4()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                <?php endif ?> 
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
            <div class="col-md-4 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered center">
                <thead>
                  <tr class="bg-info">
                    <th class="text-center" rowspan="2"> # </th>
                    <th class="text-center" rowspan="2"> Agency/Position </th>
                    <th class="text-center" rowspan="2"> Item No. </th>
                    <th class="text-center" rowspan="2"> Salary<br>Grade </th>
                    <th class="text-center" colspan="4"> APPOINTEE </th>
                    <th class="text-center" colspan="2"> OCCUPANT </th>
                  </tr>
                  <tr class="bg-info">
                    <th> Name </th>
                    <th> Status of<br>Appointment </th>
                    <th> Date of<br>Effectivity </th>
                    <th> Present<br>Assignment </th>
                    <th> Name </th> 
                    <th> Position per <br>appointment issued </th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in ces_form4">
                    <td class="text-center">{{ (form4paginator.page - 1) * form4paginator.limit + $index + 1 }}</td>
                    <td class="text-left">{{ data.agency }}</td>
                    <td class="text-left">{{ data.item_number }}</td>
                    <td class="text-left">{{ data.salary_grade }}</td>
                    <td class="text-left">{{ data.appointee_name }}</td>
                    <td class="text-left">{{ data.appointee_status }}</td>
                    <td class="text-center">{{ data.appointee_effectivity }}</td>
                    <td class="text-left">{{ data.appointee_assignment }}</td>
                    <td class="text-left">{{ data.occupant_name }}</td>
                    <td class="text-left">{{ data.occupant_position }}</td>
                  </tr>
                  <tr ng-show="ces_form4 == ''">
                    <td colspan="10" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="form4({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !form4paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="form4({ page: form4paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&laquo;</a>
              </li>
              <li ng-repeat="page in form4pages" class="pagination-page {{ form4paginator.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="form4({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !form4paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="form4({ page: form4paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="form4({ page: form4paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="form4paginator.pageCount > 0">
              <sup class="text-primary">Page {{ form4paginator.pageCount > 0 ? form4paginator.page : 0 }} out of {{ form4paginator.pageCount }}</sup>
            </div>
          </div>

          <div class="tab-pane" id="form5">
            <div class="clearfix"></div><hr>
            <div class="col-md-8">
              <div class="btn-group btn-group-sm btn-min">
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('ces report/print', $currentUser)): ?>
                  <button ng-click="printForm5()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                <?php endif ?> 
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
            <div class="col-md-4 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered center">
                <thead>
                  <tr class="bg-info">
                    <th class="text-center"> # </th>
                    <th class="text-center"> NAME OF OFFICIAL </th>
                    <th class="text-center"> POSITION TITLE </th>
                    <th class="text-center"> NATURE OF THE CASE </th>
                    <th class="text-center"> CASE NO. </th>
                    <th class="text-center"> OFFENSE COMMITTED </th>
                    <th class="text-center"> PLACE FILED </th>
                    <th class="text-center"> DATE FILED </th>
                    <th class="text-center"> STATUS </th>
                    <th class="text-center"> REMARKS </th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in ces_form5">
                    <td class="text-center">{{ (form5paginator.page - 1) * form5paginator.limit + $index + 1 }}</td>
                    <td class="text-left">{{ data.name }}</td>
                    <td class="text-left">{{ data.position }}</td>
                    <td class="text-left">{{ data.nature }}</td>
                    <td class="text-left">{{ data.case_no }}</td>
                    <td class="text-left">{{ data.offense }}</td>
                    <td class="text-left">{{ data.place }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td class="text-left">{{ data.status }}</td>
                    <td class="text-left">{{ data.remarks}}</td>
                  </tr>
                  <tr ng-show="ces_form5 == ''">
                    <td colspan="10" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="form5({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !form5paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="form5({ page: form5paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&laquo;</a>
              </li>
              <li ng-repeat="page in form5pages" class="pagination-page {{ form5paginator.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="form5({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !form5paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="form5({ page: form5paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="form5({ page: form5paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="form5paginator.pageCount > 0">
              <sup class="text-primary">Page {{ form5paginator.pageCount > 0 ? form5paginator.page : 0 }} out of {{ form5paginator.pageCount }}</sup>
            </div>
          </div>

          <div class="tab-pane" id="form6">
            <div class="clearfix"></div><hr>
            <div class="col-md-8">
              <div class="btn-group btn-group-sm btn-min">
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('ces report/print', $currentUser)): ?>
                  <button ng-click="printForm6()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                <?php endif ?> 
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
            <div class="col-md-4 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered center">
                <thead>
                  <tr class="bg-info">
                    <th class="text-center"> # </th>
                    <th class="text-center"> POSITION </th>
                    <th class="text-center"> PLACE OF<br>ASSIGNMENT </th>
                    <th class="text-center"> SALARY<br>GRADE </th>
                    <th class="text-center"> NAME OF FORMER<br>CES INCUMBENT </th>
                    <th class="text-center"> REASON FOR<br>VACANCY </th>
                    <th class="text-center"> DATE<br>VACATED </th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in ces_form6">
                    <td class="text-center">{{ (form6paginator.page - 1) * form6paginator.limit + $index + 1 }}</td>
                    <td class="text-left">{{ data.position }}</td>
                    <td class="text-left">{{ data.assignment }}</td>
                    <td class="text-left">{{ data.salary_grade }}</td>
                    <td class="text-left">{{ data.name }}</td>
                    <td class="text-left">{{ data.reason }}</td>
                    <td class="text-center">{{ data.date }}</td>
                  </tr>
                  <tr ng-show="ces_form6 == ''">
                    <td colspan="7" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="form6({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !form6paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="form6({ page: form6paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&laquo;</a>
              </li>
              <li ng-repeat="page in form6pages" class="pagination-page {{ form6paginator.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="form6({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !form6paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="form6({ page: form6paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="form6({ page: form6paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="form6paginator.pageCount > 0">
              <sup class="text-primary">Page {{ form6paginator.pageCount > 0 ? form6paginator.page : 0 }} out of {{ form6paginator.pageCount }}</sup>
            </div>
          </div>

          <div class="tab-pane" id="form7">
            <div class="clearfix"></div><hr>
            <div class="col-md-8">
              <div class="btn-group btn-group-sm btn-min">
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('ces report/print', $currentUser)): ?>
                  <button ng-click="printForm7()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                <?php endif ?> 
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
            <div class="col-md-4 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered center">
                <thead>
                  <tr class="bg-info">
                    <th class="text-center"> # </th>
                    <th class="text-center"> OFFICE </th>
                    <th class="text-center"> FORMER ADDRESS/PHONE NO. </th>
                    <th class="text-center"> NEW ADDRESS/PHONE NO. </th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in ces_form7">
                    <td class="text-center">{{ (form7paginator.page - 1) * form7paginator.limit + $index + 1 }}</td>
                    <td class="text-left">{{ data.office }}</td>
                    <td class="text-left">{{ data.new_address }}</td>
                    <td class="text-left">{{ data.old_address }}</td>
                  </tr>
                  <tr ng-show="ces_form7 == ''">
                    <td colspan="4" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="form7({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !form7paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="form7({ page: form7paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&laquo;</a>
              </li>
              <li ng-repeat="page in form7pages" class="pagination-page {{ form7paginator.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="form7({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !form7paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="form7({ page: form7paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="form7({ page: form7paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="form7paginator.pageCount > 0">
              <sup class="text-primary">Page {{ form7paginator.pageCount > 0 ? form7paginator.page : 0 }} out of {{ form7paginator.pageCount }}</sup>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?> 
<style>
  #position {
    min-width:200px;
    max-width:200px
  }
  #name {
    min-width:200px;
    max-width:200px
  }
  #office {
    min-width:200px;
    max-width:200px
  }
</style>

<div class="modal fade" id="advance-search-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title">ADVANCE SEARCH</h4>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
          <div class="form-group">
            <label>FILTER BY</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-list-ul"></i></span>
              <select class="form-control input-sm" ng-model="search.filterBy">
                <option value="today">TODAY</option>
                <option value="date">DATE</option>
                <option value="month">MONTH</option>
                <option value="this-month">THIS MONTH</option>
                <option value="custom-range">CUSTOM RANGE</option>>
              </select>
            </div>
          </div>
        </div>
        <div ng-show="search.filterBy == 'date'">
          <div class="col-md-12">
            <div class="form-group">
              <label>DATE</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                <input type="text" class="form-control datepicker input-sm uppercase" ng-model="search.date">
              </div>
            </div>
          </div>
        </div>
        <div ng-show="search.filterBy == 'custom-range'">
          <div class="col-md-12">
            <div class="input-group input-daterange">
              <input type="text" class="form-control input-sm uppercase" ng-model="search.startDate">
              <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
              <input type="text" class="form-control input-sm uppercase" ng-model="search.endDate">
            </div>
          </div>  
        </div>  
        <div ng-show="search.filterBy == 'month'">
          <div class="col-md-12">
            <div class="form-group">
              <label>MONTH</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                <input type="text" class="form-control monthpicker input-sm uppercase" ng-model="search.month">
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            <label>OFFICE</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-search"></i></span>
              <select class="form-control" ng-model="search.office" ng-options="opt.id as opt.value for opt in offices">
              <option value=""></option>
            </select>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="searchFilter(search)"> SEARCH</button>
        </div> 
      </div>
    </div>
  </div>
</div>