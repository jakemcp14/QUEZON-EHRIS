<!DOCTYPE html>
<html>
<title> EHRIS - MILAGROS</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<style type="text/tailwindcss"> @theme {        --color-clifford: #da373d;      }    </style>
<link rel="shortcut icon" href="/assets/img/jelexie.png" type="image/x-icon">
<script>
  var base = '<?php echo $base ?>';
  var api = '<?php echo $api  ?>';
  var tmp = '<?php echo $tmp  ?>';
</script>
<script type="text/javascript" src="<?php echo $this->base ?>/assets/plugins/jquery/jquery.min.js"></script>
<style>
  /* ========================================================================
   Use this file to add custom CSS easily
 ========================================================================== */


  /*responsiveness*/
  /* Only Phones and Tablets (Portrait) */
  @media (max-width: 959px) {
    .logo1 {
      width: 100%;
    }
  }

  /* Only Tablets (Portrait) */
  @media (min-width: 768px) and (max-width: 959px) {
    .logo1 {
      width: 100%;
    }
  }

  /* Only Phones */
  @media (max-width: 767px) {
    .logo1 {
      width: 100%;
    }
  }

  /* Only Phones (Landscape) */
  @media (min-width: 480px) and (max-width: 767px) {
    .logo1 {
      width: 100%;
    }

  }

  /* Only Phones (Portrait) */
  @media (max-width: 479px) {
    .logo1 {
      width: 100%;
    }
  }



  /* 
  ##Device = Desktops
  ##Screen = 1281px to higher resolution desktops
*/

  @media (min-width: 1281px) {

    /* CSS */
    .logo1 {
      width: 100%;
    }
  }

  /* 
  ##Device = Laptops, Desktops
  ##Screen = B/w 1025px to 1280px
*/

  @media (min-width: 1025px) and (max-width: 1280px) {

    /* CSS */
    .logo1 {
      width: 100%;
    }
  }

  /* 
  ##Device = Tablets, Ipads (portrait)
  ##Screen = B/w 768px to 1024px
*/

  @media (min-width: 768px) and (max-width: 1024px) {

    /* CSS */
    .logo1 {
      width: 100%;
    }
  }

  /* 
  ##Device = Tablets, Ipads (landscape)
  ##Screen = B/w 768px to 1024px
*/

  @media (min-width: 768px) and (max-width: 1024px) and (orientation: landscape) {

    /* CSS */
    .logo1 {
      width: 100%;
    }
  }

  .right1 {
    float: right;
  }

  table {
    font-family: century gothic, sans-serif;
    border-collapse: collapse;
    width: 100%;
  }

  td,
  th {
    border: 1px solid #dddddd;
    text-align: center;
    vertical-align: top;
    padding: 8px;
  }

  tr:nth-child(even) {
    background-color: #eee;
  }

  body,
  h1 {
    font-family: "Raleway", sans-serif
  }

  body,
  html {
    height: 100%
  }

  .bgimg {
    background-image: url('/w3images/forestbridge.jpg');
    min-height: 20%;
    background-position: center;
    background-size: cover;
    padding-top: 20px;
    padding-bottom: 20px;
    background-size: cover !important;
    background: linear-gradient(0deg, rgba(255, 255, 150, 0.5), rgba(123, 239, 178, 0.8)),
      url(http://elearning.trainee.mycreativepanda.com/wp-content/uploads/2021/03/joshua-hagan-3DahPxDvCwc-unsplash2.jpg);
  }

  #navbar {
    border-bottom: 20px solid #095437;
  }

  #navbar1 {

    border-bottom: 5px solid #EEDFA4;
  }

  #about {
    padding-top: 50px;
    padding-bottom: 50px;
  }

  .footer1 {
    background: #081607;
    color: #fff;
  }

  .credits {
    text-align: center;
    font-size: 12px;
  }

  ul {
    list-style: none;
    list-style-type: none;
    list-style-image: none;
    margin: 0;
    padding: 0;
    font-size: 16px;
    font-weight: 300;
    line-height: 1.5;
    -webkit-text-size-adjust: 100%;
  }

  .map {
    margin-top: 20px;
  }

  .pagination li {
    display: inline-block;



  }

  .pagination a {
    color: black;
    float: left;
    padding: 8px 16px;
    text-decoration: none;
    border: 1px solid #ddd;
  }

  #pagenum:hover {
    background-color: #4CAF50 !important;
    color: white;
  }

  .pagination>.active>a,
  .pagination>.active>span,
  .pagination>.active>a:hover,
  .pagination>.active>span:hover,
  .pagination>.active>a:focus,
  .pagination>.active>span:focus {
    z-index: 2;
    color: #fff;
    cursor: default;
    background-color: #4CAF50;
    border-color: #4CAF50;
  }

  .title1 {
    color: #5DA614;
    font-weight: 900;
    line-height: 1.2;
    font-family: Cormorant Garamond;
  }

  .group {
    display: flex;
    margin-top: 20px;
    line-height: 50px;
    align-items: center;
    position: relative;
    width: 50%;
    min-width: 300px;
    max-width: 1366px;
  }

  .input {
    width: 100%;
    height: 50px;
    line-height: 50px;
    padding: 0 1rem;
    padding-left: 2.5rem;
    border: 2px solid transparent;
    border-radius: 8px;
    outline: none;
    background-color: #f3f3f4;
    color: #0d0c22;
    transition: .3s ease;
  }

  .input::placeholder {
    color: #9e9ea7;
  }

  .input:focus,
  input:hover {
    outline: none;
    border-color: rgba(234, 76, 137, 0.4);
    background-color: #fff;
    box-shadow: 0 0 0 4px rgb(234 76 137 / 10%);
  }

  .icon {
    position: absolute;
    left: 0.8rem;
    fill: #9e9ea7;
    width: 1.5rem;
    height: 1.5rem;
  }

  .container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    margin: auto;
    margin-top: 40px;
  }

  .column {
    border: 1px solid #ccc;
    padding: 20px;
    border-radius: 8px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
  }

  h1 {
    font-size: 18px;
    font-weight: bold;
    color: #333;
    margin-bottom: 5px;
  }

  p {
    font-size: 14px;
    color: grey;
    margin: 5px 0;
  }

  .description {
    flex-grow: 1;
    color: black !important;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    text-overflow: ellipsis;
  }

  .btn {
    background-color: #095437;
    color: white;
    border-radius: 50px;
    /* large value makes it rounded */
    padding: 10px 20px;
    margin-top: 35px;
    font-size: 14px;
    cursor: pointer;
    align-self: flex-end;
  }


  .btn:hover {
    background-color: #095437;
  }

  /* From Uiverse.io by web3relic */
  .pl {
    width: 5em;
    height: 5em;
  }

  .pl circle {
    transform-box: fill-box;
    transform-origin: 50% 50%;
  }

  .pl__ring1 {
    animation: ring1_ 4s 0s ease-in-out infinite;
  }

  .pl__ring2 {
    animation: ring2_ 4s 0.04s ease-in-out infinite;
  }

  .pl__ring3 {
    animation: ring3_ 4s 0.08s ease-in-out infinite;
  }

  .pl__ring4 {
    animation: ring4_ 4s 0.12s ease-in-out infinite;
  }

  .pl__ring5 {
    animation: ring5_ 4s 0.16s ease-in-out infinite;
  }

  .pl__ring6 {
    animation: ring6_ 4s 0.2s ease-in-out infinite;
  }

  /* Animations */
  @keyframes ring1_ {
    from {
      stroke-dashoffset: -376.237129776;
      transform: rotate(-0.25turn);
      animation-timing-function: ease-in;
    }

    23% {
      stroke-dashoffset: -94.247778;
      transform: rotate(1turn);
      animation-timing-function: ease-out;
    }

    46%,
    50% {
      stroke-dashoffset: -376.237129776;
      transform: rotate(2.25turn);
      animation-timing-function: ease-in;
    }

    73% {
      stroke-dashoffset: -94.247778;
      transform: rotate(3.5turn);
      animation-timing-function: ease-out;
    }

    96%,
    to {
      stroke-dashoffset: -376.237129776;
      transform: rotate(4.75turn);
    }
  }

  @keyframes ring2_ {
    from {
      stroke-dashoffset: -329.207488554;
      transform: rotate(-0.25turn);
      animation-timing-function: ease-in;
    }

    23% {
      stroke-dashoffset: -82.46680575;
      transform: rotate(1turn);
      animation-timing-function: ease-out;
    }

    46%,
    50% {
      stroke-dashoffset: -329.207488554;
      transform: rotate(2.25turn);
      animation-timing-function: ease-in;
    }

    73% {
      stroke-dashoffset: -82.46680575;
      transform: rotate(3.5turn);
      animation-timing-function: ease-out;
    }

    96%,
    to {
      stroke-dashoffset: -329.207488554;
      transform: rotate(4.75turn);
    }
  }

  @keyframes ring3_ {
    from {
      stroke-dashoffset: -288.4484661616;
      transform: rotate(-0.25turn);
      animation-timing-function: ease-in;
    }

    23% {
      stroke-dashoffset: -72.2566298;
      transform: rotate(1turn);
      animation-timing-function: ease-out;
    }

    46%,
    50% {
      stroke-dashoffset: -288.4484661616;
      transform: rotate(2.25turn);
      animation-timing-function: ease-in;
    }

    73% {
      stroke-dashoffset: -72.2566298;
      transform: rotate(3.5turn);
      animation-timing-function: ease-out;
    }

    96%,
    to {
      stroke-dashoffset: -288.4484661616;
      transform: rotate(4.75turn);
    }
  }

  @keyframes ring4_ {
    from {
      stroke-dashoffset: -253.9600625988;
      transform: rotate(-0.25turn);
      animation-timing-function: ease-in;
    }

    23% {
      stroke-dashoffset: -63.61725015;
      transform: rotate(1turn);
      animation-timing-function: ease-out;
    }

    46%,
    50% {
      stroke-dashoffset: -253.9600625988;
      transform: rotate(2.25turn);
      animation-timing-function: ease-in;
    }

    73% {
      stroke-dashoffset: -63.61725015;
      transform: rotate(3.5turn);
      animation-timing-function: ease-out;
    }

    96%,
    to {
      stroke-dashoffset: -253.9600625988;
      transform: rotate(4.75turn);
    }
  }

  @keyframes ring5_ {
    from {
      stroke-dashoffset: -225.7422778656;
      transform: rotate(-0.25turn);
      animation-timing-function: ease-in;
    }

    23% {
      stroke-dashoffset: -56.5486668;
      transform: rotate(1turn);
      animation-timing-function: ease-out;
    }

    46%,
    50% {
      stroke-dashoffset: -225.7422778656;
      transform: rotate(2.25turn);
      animation-timing-function: ease-in;
    }

    73% {
      stroke-dashoffset: -56.5486668;
      transform: rotate(3.5turn);
      animation-timing-function: ease-out;
    }

    96%,
    to {
      stroke-dashoffset: -225.7422778656;
      transform: rotate(4.75turn);
    }
  }

  @keyframes ring6_ {
    from {
      stroke-dashoffset: -203.795111962;
      transform: rotate(-0.25turn);
      animation-timing-function: ease-in;
    }

    23% {
      stroke-dashoffset: -51.05087975;
      transform: rotate(1turn);
      animation-timing-function: ease-out;
    }

    46%,
    50% {
      stroke-dashoffset: -203.795111962;
      transform: rotate(2.25turn);
      animation-timing-function: ease-in;
    }

    73% {
      stroke-dashoffset: -51.05087975;
      transform: rotate(3.5turn);
      animation-timing-function: ease-out;
    }

    96%,
    to {
      stroke-dashoffset: -203.795111962;
      transform: rotate(4.75turn);
    }
  }

  [ng-cloak] {
    display: none !important;
  }
</style>

<body ng-app="ecms" ng-controller="JobOpportunityController">

  <div style="height: 250px; ">
    <div style="display: flex; flex-direction: column; justify-content: center; align-items: center; height: 100%" class="px-5">
      <p style="font-size: 40px; font-weight: bold; margin: 0;">
        <span style="color: black;">CITY OF MILAGROS</span>
        <span style="color: #095437;">Jobs</span>
      </p>

      <p style="color: black; font-size: 15px; margin-top: 2px;" class="text-center">We are Currently Accepting Applications for a Wide Range of Cake Industry Positions</p>


    </div>
  </div>

  <!-- <div class="w3-container" id="navbar">
  </div>
  <div class="w3-container" id="navbar1">
  </div>  -->

  <div ng-if="loading == true" class="w-full mt-36 flex justify-center items-center">
    <svg
      class="pl"
      width="128px"
      height="128px"
      viewBox="0 0 128 128"
      xmlns="http://www.w3.org/2000/svg">
      <circle
        class="pl__ring2"
        cx="64"
        cy="64"
        r="52.5"
        fill="none"
        stroke="hsla(123, 76%, 21%, 1.00)"
        stroke-width="12"
        transform="rotate(-90,64,64)"
        stroke-linecap="round"
        stroke-dasharray="329.9 329.9"
        stroke-dashoffset="-329.3"></circle>

      <circle
        class="pl__ring4"
        cx="64"
        cy="64"
        r="37.5"
        fill="none"
        stroke="hsl(33,90%,55%)"
        stroke-width="9"
        transform="rotate(-90,64,64)"
        stroke-linecap="round"
        stroke-dasharray="254.5 254.5"
        stroke-dashoffset="-254"></circle>

      <circle
        class="pl__ring6"
        cx="64"
        cy="64"
        r="22.5"
        fill="none"
        stroke="hsl(53,90%,55%)"
        stroke-width="9"
        transform="rotate(-90,64,64)"
        stroke-linecap="round"
        stroke-dasharray="204.2 204.2"
        stroke-dashoffset="-203.9"></circle>
    </svg>

  </div>

  <div ng-show="loading == false" ng-cloak>
    <div class="mt-5 mx-auto max-w-screen-xl px-5">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="column" ng-repeat="data in vacant_post">
          <p>{{ data.position }}</p>
          <p>{{ data.category }}</p>
          <p>{{ data.department }}</p>
          <p class="description">{{ data.description }}</p>
          <div style="display: flex; align-items: center; justify-content: end">
            <a class="btn" href="https://ehrismilagros.ednc.solutions/job-opportunity/apply/{{ data.id }}">Apply Now</a>
          </div>
        </div>
      </div>
    </div>
  </div>


  <!-- About Container -->
  <!-- <div class="w3-container" id="about">
    <div class="w3-content" style="max-width:100%">

      <h1 class="title1">JOB OPPORTUNITIES LIST</h1>
      <div class="uk-overflow-auto">
        <div class="row">
          <div class="w3-col s6">
            <div><label>Show <select class="form-control input-sm" ng-model="search.limit" ng-init="search.limit = 25" ng-change="changeLimit(search.limit)">
                  <option value="10">10</option>
                  <option value="25">25</option>
                  <option value="50">50</option>
                  <option value="100">100</option>
                </select> entries</label></div>
          </div>

          <div class="w3-col s6">
            <br>
            <div><label class="right1">Search:<input class="form-control input-sm" ng-enter="searchy(searchTxt)" ng-model="searchTxt" type="search" placeholder="" /></label></div>
          </div>
        </div>
        <div class="clearfix"></div>
        <div class="row">
          <div class="w3-col s12">
            <div class="w3-responsive" style="margin-top: 10px!important; ">
              <table class="w3-table-all" border="1" width="100%">
                <thead>
                  <tr style="background-color: #d9edf7 ; color: black; font-weight: 900; text-align: center;">
                    <th rowspan="2">#</th>
                    <th rowspan="2">POSITION TITLE</th>
                    <th rowspan="2">PLANTILLA ITEM #</th>
                    <th rowspan="2">SALARY GRADE</th>
                    <th rowspan="2">DEPARTMENT</th>
                    <th rowspan="2">MONTLY SALARY</th>
                    <th colspan="5">QUALIFICATION STANDARDS</th>
                    <th rowspan="2"> DATE CREATED </th>
                    <th rowspan="2"> PLACE OF ASSIGNMENTS</th>
                    <th rowspan="2" style="width: 100px">DETAILS</th>
                  </tr>
                  <tr style="background-color: #d9edf7 ; color: black; font-weight: 900; text-align: center;">
                    <th class="text-center">Education</th>
                    <th class="text-center">Training</th>
                    <th class="text-center">Experience</th>
                    <th class="text-center">Eligibility</th>
                    <th class="text-center">Competency (if applicable)</th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in vacant_post">
                    <td>{{ $index+1 }}</td>
                    <td style="text-align: left;text-transform: uppercase">{{ data.position }}</td>
                    <td style="text-align: left;text-transform: uppercase">{{ data.item_num }}</td>
                    <td style="text-align: left;text-transform: uppercase">{{ data.department }}</td>
                    <td style="text-align: left;text-transform: uppercase">{{ data.departments }}</td>
                    <td style="text-align: right;text-transform: uppercase">{{ data.salary | number: 2  }}</td>
                    <td style="text-align: left;text-transform: uppercase">{{ data.education }}</td>
                    <td style="text-align: left;text-transform: uppercase">{{ data.training }}</td>
                    <td style="text-align: left;text-transform: uppercase">{{ data.experience }}</td>
                    <td style="text-align: left;text-transform: uppercase">{{ data.eligibility }}</td>
                    <td style="text-align: left;text-transform: uppercase">{{ data.competency }}</td>
                    <td style="text-align: left;text-transform: uppercase">{{ data.postingDate }}</td>
                    <td style="text-align: left;text-transform: uppercase">{{ data.offices }}</td>
                    <td style="text-align: left;text-transform: uppercase">
                      <div ng-repeat="sub in data.files">
                        <a href="{{ sub.imageSrc }}" target="_blank" style="color: blue">{{ sub.name }}</a><br>
                      </div>
                    </td>
                  </tr>
                  <tr ng-if="vacant_post == ''">
                    <td colspan="14" class="text-center">No data available.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="clearfix"></div>
        <hr>
        <div class="row">
          <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 col-xs-12"></div>
          <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-xs-12">
            <ul class="pagination" style="float: right;">
              <li class="pagination">
                <a href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate,limit : search.limit })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate,limit : search.limit })">&laquo;</a>
              </li>
              <li ng-repeat="page in pages | orderBy:sortKey:sortReverse" class="pagination-page {{ paginator.page == page.number ? 'active':''}} ">
                <a href="javascript:void(0)" class="text-center" id="pagenum" ng-click="load({ page: page.number, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate,limit : search.limit})">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate,limit : search.limit })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate,limit : search.limit })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
          </div>
          <div class="clearfix"></div>
          <div class="pull-right" ng-show="paginator.pageCount > 0">
            <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
          </div>
        </div>
      </div>
    </div>
  </div> -->

  <?php echo $this->element('angularjs') ?>
  <?php echo $this->element('scripts') ?>


</body>

</html>
<script>
  app.controller('JobOpportunityController', function($scope, PublicationVacantPosition, Select) {

    console.log('JobOpportunityController');

    $scope.today = Date.parse('today').toString('MM/dd/yyyy');

    $scope.loading = false;

    $('.datepicker').datepicker({

      format: 'mm/dd/yyyy',

      autoclose: true,

      todayHighlight: true

    });

    // load data

    $scope.load = function(options) {

      $scope.loading = true;

      options = typeof options !== 'undefined' ? options : {};

      options['online'] = true;

      PublicationVacantPosition.query(options, function(e) {

        console.log('API RESPONSE', e);
        console.log('Full API Response', e);

        if (e.ok) {

          $scope.vacant_post = e.data;

          $scope.conditionsPrint = e.conditionsPrint;

          //pagination

          $scope.paginator = e.paginator;

          $scope.pages = paginator($scope.paginator, 5);

          $scope.loading = false;
        }

      });

    }

    $scope.changeLimit = function(limit) {

      $scope.load({

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        limit: limit

      });

    }

    $scope.reload = function(options) {

      $scope.search = {};

      $scope.searchTxt = '';

      $scope.dateToday = null;

      $scope.startDate = null;

      $scope.endDate = null;

      $scope.load();

    }

    $scope.load();

    $scope.searchy = function(search) {

      search = typeof search !== 'undefined' ? search : '';

      $scope.searchTxts = search;

      if (search.length > 0) {

        $scope.load({

          search: search,

          date: $scope.dateToday,

          startDate: $scope.startDate,

          endDate: $scope.endDate

        });

      } else {

        $scope.load({

          date: $scope.dateToday,

          startDate: $scope.startDate,

          endDate: $scope.endDate

        });

      }

    }

    $scope.advanceSearch = false;

    $scope.advance_search = function() {

      $scope.search = {};

      $scope.advanceSearch = false;

      $('.monthpicker').datepicker({
        format: 'MM',
        autoclose: true,
        minViewMode: 'months',
        maxViewMode: 'months'
      });

      $('.input-daterange').datepicker({
        format: 'mm/dd/yyyy'
      });

      $('#advance-search-modal').modal('show');

    }

    $scope.searchFilter = function(search) {

      $scope.filter = false;

      $scope.advanceSearch = true;

      $scope.dateToday = null;

      $scope.startDate = null;

      $scope.endDate = null;

      if (search.filterBy == 'today') {

        $scope.dateToday = Date.parse($scope.today).toString('yyyy-MM-dd');

      } else if (search.filterBy == 'date') {

        $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');

      } else if (search.filterBy == 'month') {

        date = $('.monthpicker').datepicker('getDate');

        year = date.getFullYear();

        month = date.getMonth() + 1;

        lastDay = new Date(year, month, 0);

        if (month < 10) month = '0' + month;

        $scope.startDate = year + '-' + month + '-01';

        $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

      } else if (search.filterBy == 'this-month') {

        date = new Date();

        year = date.getFullYear();

        month = date.getMonth() + 1;

        lastDay = new Date(year, month, 0);

        if (month < 10) month = '0' + month;

        $scope.startDate = year + '-' + month + '-01';

        $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

      } else if (search.filterBy == 'custom-range') {

        $scope.startDate = Date.parse(search.startDate).toString('yyyy-MM-dd');

        $scope.endDate = Date.parse(search.endDate).toString('yyyy-MM-dd');

      }

      $scope.load({

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

      $('#advance-search-modal').modal('hide');

    }

    $scope.print = function() {

      date = "";

      if ($scope.conditionsPrint !== '') {


        printTable(base + 'print/publication_vacant_position?print=1' + $scope.conditionsPrint);

      } else {

        printTable(base + 'print/publication_vacant_position?print=1');

      }

    }

    // remove 

    $scope.remove = function(data) {

      bootbox.confirm('Are you sure you want to remove ' + data.offices + ' ?', function(c) {

        if (c) {

          PublicationVacantPosition.remove({
            id: data.id
          }, function(e) {

            if (e.ok) {

              $.gritter.add({

                title: 'Successful!',

                text: e.msg,

              });

              $scope.load();

            } else {

              $.gritter.add({

                title: 'Warning!',

                text: e.msg,

              });

              $scope.load();

            }

          });

        }

      });

    }

  });
</script>