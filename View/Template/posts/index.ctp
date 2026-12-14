<?php if (hasAccess('employee allowances/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> MANAGE ANNOUNCEMENT </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#announcement" role="tab" data-toggle="tab"> ANNOUNCEMENT </a></li>
          <li><a data-target ="#announcement-category" role="tab" data-toggle="tab"> ANNOUNCEMENT CATEGORY </a></li>
          <li><a data-target ="#announcement-sub-category" role="tab" data-toggle="tab"> ANNOUNCEMENT SUB CATEGORY </a></li>
          <li><a data-target ="#announcement-comment" role="tab" data-toggle="tab"> ANNOUNCEMENT COMMENTS </a></li>
        </ul>
        <div class="tab-content">
          <div class="tab-pane active" id="announcement">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <?php if (hasAccess('employee allowances/add', $currentUser)): ?>
                <a href="#/posts/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD POSTS </a>
              <?php endif ?>
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('employee allowances/print', $currentUser)): ?>
                <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printPost()"><i class="fa fa-print"></i> PRINT </button>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered center">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px">#</th>
                    <th class="text-center" style="width: 50%"> TITLE </th>
                    <th class="text-center"> CATEGORY </th>
                    <th class="text-center"> SUB CATEGORY </th>
                    <th class="text-center" style="width: 10%"></th> 
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in datasPost">
                    <td>{{ (paginatorPost.page - 1 ) * paginatorPost.limit + $index + 1 }}</td>
                    <td class="text-left uppercase">{{ data.title }}</td>
                    <td class="text-left uppercase">{{ data.category }}</td>
                    <td class="text-left uppercase">{{ data.sub_category }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <a href="#/posts/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                        <a href="#/posts/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                        <a href="javascript:void(0)" ng-click="removePost(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="datasPost == ''">
                    <td colspan="5" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="loadPost({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginatorPost.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="loadPost({ page: paginatorPost.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pagesPost" class="pagination-page {{ paginatorPost.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="loadPost({ page: page.number, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginatorPost.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="loadPost({ page: paginatorPost.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="loadPost({ page: paginatorPost.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginatorOffice.pageCount > 0">
              <sup class="text-primary">Page {{ paginatorOffice.pageCount > 0 ? paginatorOffice.page : 0 }} out of {{ paginatorOffice.pageCount }}</sup>
            </div>
          </div>

          <div class="tab-pane" id="announcement-category">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <a href="#/post-category/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD RECORD </a>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered center">
                <thread>
                  <tr class="bg-info">
                    <th class="w10px" style="width: 10px">#</th>
                    <th> CATEGORY NAME </th>
                    <th> CATEGORY DESCRIPTION </th>
                    <th> DATE ADDED </th>
                    <th class="w90px"></th>
                  </tr>
                </thread>
                <tbody>
                  <tr ng-repeat="data in datasPostCategory">
                    <td class="text-center">{{ (paginatorPostCategory.page - 1 ) * paginatorPostCategory.limit + $index + 1 }}</td>
                    <td class="text-left uppercase">{{ data.CategoryName }}</td>
                    <td class="text-left uppercase">{{ data.Description }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <a href="#/post-category/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                        <a href="javascript:void(0)" ng-click="removePostCategory(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                      </div>
                    </td> 
                  </tr>
                  <tr ng-show="datasPostCategory == null || datasPostCategory == ''">
                    <td colspan="5">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="loadPostCategory({ page: 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginatorPostCategory.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="loadPostCategory({ page: paginatorPostCategory.page - 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pagesPostCategory" class="pagination-page {{ paginatorPostCategory.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="loadPostCategory({ page: page.number, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginatorPostCategory.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="loadPostCategory({ page: paginatorPostCategory.page + 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="loadPostCategory({ page: paginatorPostCategory.pageCount, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginatorPostCategory.pageCount > 0">
              <sup class="text-primary">Page {{ paginatorPostCategory.pageCount > 0 ? paginatorPostCategory.page : 0 }} out of {{ paginatorPostCategory.pageCount }}</sup>
            </div>
          </div>

          <div class="tab-pane" id="announcement-sub-category">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <a href="#/post-subcategory/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD RECORD </a>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered center">
                <thread>
                  <tr class="bg-info">
                    <th class="w10px" style="width: 10px">#</th>
                    <th> CATEGORY NAME </th>
                    <th> SUB CATEGORY NAME </th>
                    <th> CATEGORY DESCRIPTION </th>
                    <th> DATE ADDED </th>
                    <th class="w90px"></th>
                  </tr>
                </thread>
                <tbody>
                  <tr ng-repeat="data in datasPostSubCategory">
                    <td class="text-center">{{ (paginatorPostSubCategory.page - 1 ) * paginatorPostSubCategory.limit + $index + 1 }}</td>
                    <td class="text-left uppercase">{{ data.CategoryName }}</td>
                    <td class="text-left uppercase">{{ data.Subcategory }}</td>
                    <td class="text-left uppercase">{{ data.SubCatDescription }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <a href="#/post-subcategory/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                        <a href="javascript:void(0)" ng-click="removePostSubCategory(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                      </div>
                    </td> 
                   </tr>
                    <tr ng-show="datasPostSubCategory == null || datasPostSubCategory == ''">
                      <td colspan="6">No available data</td>
                    </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="loadPostSubCategory({ page: 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginatorPostSubCategory.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="loadPostSubCategory({ page: paginatorPostSubCategory.page - 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pagesPostSubCategory" class="pagination-page {{ paginatorPostSubCategory.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="loadPostSubCategory({ page: page.number, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginatorPostSubCategory.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="loadPostSubCategory({ page: paginatorPostSubCategory.page + 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="loadPostSubCategory({ page: paginatorPostSubCategory.pageCount, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginatorPostSubCategory.pageCount > 0">
              <sup class="text-primary">Page {{ paginatorPostSubCategory.pageCount > 0 ? paginatorPostSubCategory.page : 0 }} out of {{ paginatorPostSubCategory.pageCount }}</sup>
            </div>
          </div>

          <div class="tab-pane" id="announcement-comment">
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <ul class="nav nav-tabs" role="tablist">
                <li class="active"><a data-target="#pending" role="tab" data-toggle="tab"> PENDING COMMENTS </a></li>
                <li><a data-target ="#approved" role="tab" data-toggle="tab"> APPROVED COMMENTS </a></li>
              </ul>
              <div class="tab-content">
                <div class="tab-pane active" id="pending">
                  <div class="clearfix"></div><hr>
                  <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
                    <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                    <?php if (hasAccess('employee allowances/print', $currentUser)): ?>
                      <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printPostCommentPending()"><i class="fa fa-print"></i> PRINT </button>
                    <?php endif ?>
                    <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
                  </div>
                  <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
                    <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
                    <sup style="font-size:10px;color:gray">Press Enter to search</sup>
                  </div>          
                  <div class="clearfix"></div><hr>
                  <div class="col-md-12" style="width:100%; overflow-y:auto;">
                    <table class="table table-bordered center">
                      <thead>
                        <tr class="bg-info">
                          <th class="w30px">#</th>
                          <th class="text-center"> NAME </th>
                          <th class="text-center"> EMAIL ADDRESS </th>
                          <th class="text-center"> COMMENT </th>
                          <th class="text-center"> STATUS </th>
                          <th class="text-center"> POST / NEWS </th>
                          <th class="text-center"> POSTING DATE </th>
                          <th class="text-center" style="width: 9%"></th> 
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="data in datasPostCommentsPending">
                          <td>{{ (paginatorPostCommentsPending.page - 1 ) * paginatorPostCommentsPending.limit + $index + 1 }}</td>
                          <td class="text-left uppercase">{{ data.name }}</td>
                          <td class="text-left uppercase">{{ data.email }}</td>
                          <td class="text-left uppercase">{{ data.comment }}</td>
                          <td class="text-center">PENDING</td>
                          <td class="text-left uppercase">{{ data.post }}</td>
                          <td class="text-center">{{ data.date }}</td>
                          <td>
                            <div class="btn-group btn-group-xs">
                              <a href="javascript:void(0)" ng-click="approve(data)" class="btn btn-warning no-border-radius" title="APPROVED"><i class="fa fa-check"></i></a>
                              <a href="javascript:void(0)" ng-click="removePostComment(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                            </div>
                          </td>
                        </tr>
                        <tr ng-show="datasPostCommentsPending == ''">
                          <td colspan="8" class="text-center">No available data</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <ul class="pagination pull-right">
                    <li class="pagination-page">
                      <a href="javascript:void(0)" ng-click="loadPostCommentsPending({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
                    </li>
                    <li class="prevPage {{ !paginatorPostCommentsPending.prevPage? 'disabled':'' }}">
                      <a href="javascript:void(0)" ng-click="loadPostCommentsPending({ page: paginatorPostCommentsPending.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">&laquo;</a>
                    </li>
                    <li ng-repeat="page in pagesPostCommentsPending" class="pagination-page {{ paginatorPostCommentsPending.page == page.number ? 'active':''}}" >
                      <a href="javascript:void(0)" class="text-center" ng-click="loadPostCommentsPending({ page: page.number, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">{{ page.number }}</a>
                    </li>
                    <li class="nextPage {{ !paginatorPostCommentsPending.nextPage? 'disabled':'' }}">
                      <a href="javascript:void(0)" ng-click="loadPostCommentsPending({ page: paginatorPostCommentsPending.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">&raquo;</a>
                    </li>
                    <li class="pagination-page">
                      <a href="javascript:void(0)" ng-click="loadPostCommentsPending({ page: paginatorPostCommentsPending.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
                    </li>
                  </ul>
                  <div class="clearfix"></div>
                  <div class="pull-right" ng-show="paginatorPostCommentsPending.pageCount > 0">
                    <sup class="text-primary">Page {{ paginatorPostCommentsPending.pageCount > 0 ? paginatorPostCommentsPending.page : 0 }} out of {{ paginatorPostCommentsPending.pageCount }}</sup>
                  </div>

                </div>
                <div class="tab-pane" id="approved">
                  <div class="clearfix"></div><hr>
                  <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
                    <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                    <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printPostCommentsApproved()"><i class="fa fa-print"></i> PRINT </button>
                    <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
                  </div>
                  <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
                    <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
                    <sup style="font-size:10px;color:gray">Press Enter to search</sup>
                  </div>          
                  <div class="clearfix"></div><hr>
                  <div class="col-md-12" style="width:100%; overflow-y:auto;">
                    <table class="table table-bordered center">
                      <thead>
                        <tr class="bg-info">
                          <th class="w30px">#</th>
                          <th class="text-center"> NAME </th>
                          <th class="text-center"> EMAIL ADDRESS </th>
                          <th class="text-center"> COMMENT </th>
                          <th class="text-center"> STATUS </th>
                          <th class="text-center"> POST / NEWS </th>
                          <th class="text-center"> POSTING DATE </th>
                          <th class="text-center" style="width: 9%"></th> 
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="data in datasPostCommentsApproved">
                          <td>{{ (paginatorPostCommentsApproved.page - 1 ) * paginatorPostCommentsApproved.limit + $index + 1 }}</td>
                          <td class="text-left uppercase">{{ data.name }}</td>
                          <td class="text-left uppercase">{{ data.email }}</td>
                          <td class="text-left uppercase">{{ data.comment }}</td>
                          <td class="text-center">APPROVED</td>
                          <td class="text-left uppercase">{{ data.post }}</td>
                          <td class="text-center">{{ data.date }}</td>
                          <td>
                            <div class="btn-group btn-group-xs">
                              <a href="javascript:void(0)" ng-click="disapprove(data)" class="btn btn-warning no-border-radius" title="DISAPPROVED"><i class="fa fa-times"></i></a>
                              <a href="javascript:void(0)" ng-click="removePostComment(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                            </div>
                          </td>
                        </tr>
                        <tr ng-show="datasPostCommentsApproved == ''">
                          <td colspan="8" class="text-center">No available data</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <ul class="pagination pull-right">
                    <li class="pagination-page">
                      <a href="javascript:void(0)" ng-click="loadPostCommentsApproved({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
                    </li>
                    <li class="prevPage {{ !paginatorPostCommentsApproved.prevPage? 'disabled':'' }}">
                      <a href="javascript:void(0)" ng-click="loadPostCommentsApproved({ page: paginatorPostCommentsApproved.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">&laquo;</a>
                    </li>
                    <li ng-repeat="page in pagesPostCommentsApproved" class="pagination-page {{ paginatorPostCommentsApproved.page == page.number ? 'active':''}}" >
                      <a href="javascript:void(0)" class="text-center" ng-click="loadPostCommentsApproved({ page: page.number, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">{{ page.number }}</a>
                    </li>
                    <li class="nextPage {{ !paginatorPostCommentsApproved.nextPage? 'disabled':'' }}">
                      <a href="javascript:void(0)" ng-click="loadPostCommentsApproved({ page: paginatorPostCommentsApproved.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">&raquo;</a>
                    </li>
                    <li class="pagination-page">
                      <a href="javascript:void(0)" ng-click="loadPostCommentsApproved({ page: paginatorPostCommentsApproved.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
                    </li>
                  </ul>
                  <div class="clearfix"></div>
                  <div class="pull-right" ng-show="paginatorPostCommentsApproved.pageCount > 0">
                    <sup class="text-primary">Page {{ paginatorPostCommentsApproved.pageCount > 0 ? paginatorPostCommentsApproved.page : 0 }} out of {{ paginatorPostCommentsApproved.pageCount }}</sup>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
      
    </div>
  </div>
</div>
<?php endif ?>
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