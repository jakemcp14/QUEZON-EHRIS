<?php if (hasAccess('calendar of activities/index', $currentUser)): ?>
<meta charset='utf-8' />

<link href='<?php echo $this->base ?>/assets/plugins/fullcalendar-2.6.0/fullcalendar.css' rel='stylesheet' />

<link href='<?php echo $this->base ?>/assets/plugins/fullcalendar-2.6.0/fullcalendar.print.css' rel='stylesheet' media='print' />

<script src='<?php echo $this->base ?>/assets/plugins/fullcalendar-2.6.0/lib/moment.min.js'></script>

<script src='<?php echo $this->base ?>/assets/plugins/fullcalendar-2.6.0/fullcalendar.min.js'></script>

<script>

var today = new Date();

var dd = today.getDate();

var mm = today.getMonth() + 1; //January is 0!

var yyyy = today.getFullYear();

if(dd<10) {

  dd = '0' + dd;

} 

if(mm < 10) {

  mm = '0' + mm

} 

today = yyyy+'/'+mm+'/'+dd;
    
$(document).ready(function() {

  $('#calendar').fullCalendar({

    header: {

    left: 'prev,next today',

    center: 'title',

    right: 'month,basicWeek,basicDay',

  },
  
  eventMouseover: function(calEvent, jsEvent) {

    var tooltip = '<div class="tooltipevent" style="width:100px;background:#ccc;position:absolute;z-index:10001;">' 

    + calEvent.title + '</div>';

      $("body").append(tooltip);

      $(this).mouseover(function(e) {

        $(this).css('z-index', 10000);

        $('.tooltipevent').fadeIn('500');

        $('.tooltipevent').fadeTo('10', 1.9);

      }).mousemove(function(e) {

        $('.tooltipevent').css('top', e.pageY + 10);

        $('.tooltipevent').css('left', e.pageX + 20);

      }); 

    },

    eventMouseout: function(calEvent, jsEvent) {

      $(this).css('z-index', 8);

      $('.tooltipevent').remove();

    },
    defaultDate: today,
    editable: true,
    eventLimit: true, 
    events: api + "select?code=schedule-trainings-self",
    eventClick: function(event) {
      if (event.url) {
          window.open(event.url, "_blank");
          return false;
      }
    }

  });

});

</script>
<style>

  #calendar {
    max-width: 80%;
    margin: 0 auto;
    margin-top: 20px !important;

  }
  .btn.btn-default.red {
      background-color: red;
  }
  .btn.btn-default.green {
      background-color: green;
  }
  .btn.btn-default.orange {
      background-color: #3A87AD;
  }
  .btn.btn-default.blue {
      background-color: blue;
  }

</style>

<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> CALENDAR </div>
  <div class="panel-body">
    <div class="row"> 
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#calendar" role="tab" data-toggle="tab"> CALENDAR </a></li>
          <li><a data-target ="#activity" role="tab" data-toggle="tab"> ACTIVITY </a></li>
        </ul>
        <div class="tab-content">
          <div class="tab-pane active" id="calendar">
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <div id="calendar">
              </div>
            </div>
          </div>
          <div class="tab-pane" id="activity">
            <div class="clearfix"></div><hr>
            <div class="col-md-8">
              <div class="btn-group btn-group-sm btn-min">
                <?php if (hasAccess('calendar of activities/add', $currentUser)): ?>
                <a href="#/activities/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD RECORD </a>
                <?php endif ?>
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('calendar of activities/print', $currentUser)): ?>
                <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printActivity()"><i class="fa fa-print"></i> PRINT </button>
                <?php endif ?>
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
            <div class="col-md-4 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered center">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px">#</th>
                    <th class="text-center"> CODE </th>
                    <th class="text-center"> TITLE </th>
                    <th class="text-center"> PERIOD </th>
                    <th class="text-center"> REMARKS </th>
                    <th class="text-center"> DATE ADDED </th>
                    <th class="text-center" style="width: 10%"></th> 
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in activities">
                    <td>{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                    <td class="text-center">{{ data.code }}</td>
                    <td class="text-left uppercase">{{ data.title }}</td>
                    <td class="text-center">{{ data.period }}</td>
                    <td class="text-left uppercase">{{ data.remarks }}</td>
                    <td class="text-center">{{ data.date }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('calendar of activities/view', $currentUser)): ?>
                        <a href="#/activities/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('calendar of activities/edit', $currentUser)): ?>
                        <a href="#/activities/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('calendar of activities/delete', $currentUser)): ?>
                        <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="activities == ''">
                    <td colspan="7" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="getActivity({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="getActivity({ page: paginator.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="getActivity({ page: page.number, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="getActivity({ page: paginator.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="getActivity({ page: paginator.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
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
 