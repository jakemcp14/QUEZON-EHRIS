<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> LIST OF COLLECTIONS</div>
    <div class="panel-body">

      <div class="col-md-2">
        <button type="button" class="btn btn-danger btn-block btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
      </div>

      <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>

      <br><hr>

      <?php if (hasAccess('accounting-entries/add', $currentUser)): ?>
      <div class="col-md-3">
        <a href="#/collections/add" class="btn btn-primary btn-block btn-sm modal-form"><i class="fa fa-plus"></i> ADD PAYMENT</a>
      </div>
      <?php endif ?>



      <div class="col-md-3">
        <a ng-click="load()" class="btn btn-success btn-block btn-sm"><i class="fa fa-refresh"></i> RELOAD</a>
      </div>


      <div class="col-md-4 pull-right">
        <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="search(searchTxt)">
        <sup style="font-size:10px;color:gray">Press enter to search</sup>
      </div>

    <div class="clearfix"></div>
    <hr>
    <div class="col-md-12">
      <table class="table table-bordered table-hover table-entries vcenter">
        <thead>
          <tr>
            <th class=" text-center w30px">#</th>
            <th class="text-center w90px">CODE</th>
            <th class="text-center w90px">DATE</th>
            <th class="text-center w90px">AMOUNT</th>
            <th colspan="3" class="text-center">PAYOR</th>
            <th class="w120px"></th>
          </tr>
        </thead>
        <tbody ng-repeat="entry in entries" style="border-bottom: 4px #B3B3B3 solid"> 
          <tr>
            <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1  }}</td>
            <td class="text-center uppercase">{{ entry.code }}</td>
            <td class="text-center uppercase">{{ entry.date }}</td>
            <td class="text-right uppercase">{{ entry.amount | number:2 }}</td>
            <th class="uppercase italic text-left" colspan="3">{{ entry.name }}</th>
            <td class="w120px text-center">
              <div class="btn-group btn-group-xs">

                <a class="btn btn-primary no-border-radius" ng-click="printVoucher(entry.id)"><i class="fa fa-print"></i></a>


                <a class="btn btn-success no-border-radius" ng-click="view(entry)"><i class="fa fa-eye"></i></a>

                <a class="btn btn-primary no-border-radius" href="#/collections/edit/{{entry.id}}"><i class="fa fa-pencil"></i></a>

                <a class="btn btn-danger no-border-radius" ng-click="remove($index,entry)"><i class="fa fa-trash"></i></a>

              </div>
            </td>
          </tr>
        </tbody>
        <tbody ng-if="entries == ''">
          <tr>
            <td colspan="10" class="text-center">No data available..</td>
          </tr>
        </tbody>
      </table>

     <ul class="pagination pull-right">
        <li class="pagination-page">
          <a href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt, date : dateToday, startDate: startDate, endDate : endDate})"><sub>&laquo;&laquo;</sub></a>
        </li>
        <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt, date : dateToday, startDate: startDate, endDate : endDate })">&laquo;</a>
        </li>
        <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
          <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt, date : dateToday, startDate: startDate, endDate : endDate })">{{ page.number }}</a>
        </li>
        <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt, date : dateToday, startDate: startDate, endDate : endDate })">&raquo;</a>
        </li>
        <li class="pagination-page">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt, date : dateToday, startDate: startDate, endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
        </li>
      </ul>

    <div class="clearfix"></div>
    
      <div class="pull-right" ng-show="paginator.pageCount > 0">
          <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
      </div>
    </div>
    </div>
</div>
<style>
  .table-entries > tbody:nth-child(even) {
    background: #f9f9f9;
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
                        <option value="custom-range">CUSTOM RANGE</option>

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

              <div ng-show="search.filterBy == 'customMembertype'">
                <div class="col-md-12">
                  <div class="form-group">
                    <label> MEMBERSHIP TYPE</label>
                      <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-users"></i></span>
                        <select class="form-control input-sm uppercase" ng-model="search.memberType" ng-options="opt.id as opt.value for opt in member_types">
                           <option value=""></option>
                        </select>
                      </div>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="input-group input-daterange">
                      <input type="text" class="form-control input-sm uppercase" ng-model="search.startDate">
                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                      <input type="text" class="form-control input-sm uppercase" ng-model="search.endDate">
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

              
              <div ng-show="search.filterBy == 'member-type'">
                <div class="col-md-12">
                  <div class="form-group">
                    <label> MEMBERSHIP TYPE</label>
                      <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-users"></i></span>
                        <select class="form-control input-sm uppercase" ng-model="search.memberType" ng-options="opt.id as opt.value for opt in member_types">
                           <option value=""></option>
                        </select>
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
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->
<?php echo $this->element('modals/accounting/view-entry-modal') ?>

