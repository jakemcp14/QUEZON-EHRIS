<div class="row">
  <div class="col-md-12" ng-show = "datas.length > 0">
    <div class="list-group-item">
      <label style="font-size: 20px">ANNOUNCEMENT</label>
        
      <div class="mb-4 list-group-item" ng-repeat="data in datas">
        <!-- <img class="card-img-top" src="{{ data.imageSrc }}" alt="{{ data.posttitle }}"> -->

        <!-- <div class="card-body">
          <h2 class="card-title">{{ data.posttitle }}</h2>
          <p><b>Category : </b> <a href="javascript:void(0)" ng-click="searchCategory(data.cid)">{{ data.category }}</a> </p>
          <a href="#/news-and-events/view/{{ data.pid }}" class="btn btn-primary">Read More &rarr;</a>
        </div>
        <div class="card-footer text-muted">
          Posted on {{ data.postingdate }}
        </div> -->

        
          <h2 style="margin-top: -10px">{{ data.posttitle }}</h2>
          <p><b>Category : </b> <a href="javascript:void(0)" ng-click="searchCategory(data.cid)">{{ data.category }}</a> </p>
          <a href="#/news-and-events/view/{{ data.pid }}" class="btn btn-primary">Read More &rarr;</a><br>
          Posted on {{ data.postingdate }}
      </div>

      <ul class="pagination justify-content-center mb-4">
        <li class="pagination-page {{ !paginator.prevPage? 'disabled':'' }}">
          <a href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt })">First</a>
        </li>
        <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt })">Prev</a>
        </li>
        <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
          <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt })">{{ page.number }}</a>
        </li>
        <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt })">Next</a>
        </li>
        <li class="pagination-page {{ !paginator.prevPage? 'disabled':'' }}">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt })">Last</a>
        </li>
      </ul>
      <div class="clearfix"></div>
      <div class="justify-content-center mb-4" ng-show="paginator.pageCount > 0">
        <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
      </div>

    </div>
    

    

    <!-- <ul class="pagination justify-content-center mb-4">
      <li class="pagination-page {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt })">First</a>
      </li>
      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt })">Prev</a>
      </li>
      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt })">{{ page.number }}</a>
      </li>
      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt })">Next</a>
      </li>
      <li class="pagination-page {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt })">Last</a>
      </li>
    </ul>
    <div class="clearfix"></div>
    <div class="justify-content-center mb-4" ng-show="paginator.pageCount > 0">
      <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
    </div> -->


  </div>
  <div class="col-md-8" ng-show = "datas.length <= 0">
    <?php echo 'No record found'; ?>
  </div>
  <div class="col-md-4">
    <!-- Search Widget -->
    <!-- <div class="card mb-4">
      <h4 class="card-header">Search</h4>
      <div class="card-body">
        <div class="input-group">
          <input type="text" name="searchtitle" class="form-control" ng-model="searchTxt"  placeholder="Search for...">
          <span class="input-group-btn">
            <button class="btn btn-secondary" type="submit" ng-click="searchy(searchTxt)">Go!</button>
          </span>
        </div>
      </div>
    </div> -->

    <!-- Categories Widget -->
    <!-- <div class="card my-4">
      <h4 class="card-header">Categories</h4>
      <div class="card-body">
        <div class="row">
          <div style="overflow-y: auto; height: 145px">
            <div class="col-lg-6">
              <ul class="list-unstyled mb-0">
                <li ng-repeat = "cat in categories">
                  <a href="javascript:void(0)" ng-click="searchCategory(cat.id)">{{ cat.CategoryName }}</a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card my-4">
      <h4 class="card-header">Recent News</h4>
      <div class="card-body">
        <div style="overflow-y: auto; height: 200px">
          <ul class="mb-0">
            <li ng-repeat = "rec in recent">
              <a href="#/news-and-events/view/{{ rec.pid }}">{{ rec.posttitle }}</a>
            </li>
          </ul>
        </div>
      </div>
    </div> -->
  </div>
</div>
<div class="clearfix"></div>
<br>

<!-- CALENDAR -->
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

    events: api + "select?code=employee-dashboard",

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
        <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="filter_calendar()"><i class="fa fa-search"></i> FILTER</a>
      </div>
      <div class="col-md-12" ng-show="calendarView == 'annual'">
        <div style="overflow-x: auto; width: 100%">
          <h2 style="text-align: center;">{{ year }}</h2>
          <table class="table table-bordered center">
            <thead>
              <tr>
                <th></th>
                <th style="color: red;">SUN</th>
                <th>MON</th>
                <th>TUE</th>
                <th>WED</th>
                <th>THU</th>
                <th>FRI</th>
                <th>SAT</th>
                <th style="color: red;">SUN</th>
                <th>MON</th>
                <th>TUE</th>
                <th>WED</th>
                <th>THU</th>
                <th>FRI</th>
                <th>SAT</th>
                <th style="color: red;">SUN</th>
                <th>MON</th>
                <th>TUE</th>
                <th>WED</th>
                <th>THU</th>
                <th>FRI</th>
                <th>SAT</th>
                <th style="color: red;">SUN</th>
                <th>MON</th>
                <th>TUE</th>
                <th>WED</th>
                <th>THU</th>
                <th>FRI</th>
                <th>SAT</th>
                <th style="color: red;">SUN</th>
                <th>MON</th>
                <th>TUE</th>
                <th>WED</th>
                <th>THU</th>
                <th>FRI</th>
                <th>SAT</th>
                <th style="color: red;">SUN</th>
                <th>MON</th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="data in months">
                <td class="text-right uppercase">{{ data.month }}</td>
                <td class="text-center uppercase" style="{{ sub.color }}" ng-repeat="sub in data.date">{{ sub.date }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="col-md-12" ng-show="calendarView == 'full'">
        <div id="calendar">
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="advance-search-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title">ADVANCE SEARCH</h4>
      </div>
      <div class="modal-body">
        <form id="filterCalendar">
          <div class="col-md-12">
            <div class="form-group">
              <label>FILTER BY</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-list-ul"></i></span>
                <select class="form-control input-sm" ng-model="search.filterBy">
                  <option value="annual">ANNUAL VIEW</option>
                  <option value="full">FULL CALENDAR VIEW</option>
                </select>
              </div>
            </div>
          </div>
          <div ng-show="search.filterBy == 'annual'">
            <div class="col-md-12">
              <div class="form-group">
                <label>YEAR</label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                  <input type="text" class="form-control yearfilter input-sm uppercase" ng-model="search.year" autocomplete="false" data-validation-engine="validate[required]">
                </div>
              </div>
            </div>
          </div>
        </form>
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