app.controller('ExpiredContractsController', function($scope, Casual,JobOrder,ContractService, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({code: 'offices'}, function (e){

    $scope.offices = e.data;

  });
  
  $scope.casual = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['appointment_status'] = 'CASUAL';

    options['expired'] = true;

    Casual.query(options, function(e) {

      if (e.ok) {

        $scope.casuals = e.data;

        $scope.conditionPrintCasual = e.conditionPrint;

        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.jobOrder = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['appointment_status'] = 'JOB ORDER';

    options['expired'] = true;

    JobOrder.query(options, function(e) {

      if (e.ok) {

        $scope.jos = e.data;

        $scope.conditionPrintJo = e.conditionPrint;

        // paginator

        $scope.paginatorJo  = e.paginator;

        $scope.pagesJo = paginator($scope.paginatorJo, 5);

      }

    });

  }

  $scope.contractService = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['appointment_status'] = 'CONTRACT OF SERVICE';

    options['expired'] = true;

    ContractService.query(options, function(e) {

      if (e.ok) {

        $scope.cos = e.data;

        $scope.conditionPrintCos = e.conditionPrint;

        // paginator

        $scope.paginatorJo  = e.paginator;

        $scope.pagesJo = paginator($scope.paginatorJo, 5);

      }

    });

  }

  $scope.load = function(options) {

    $scope.casual(options);

    $scope.jobOrder(options);

    $scope.contractService(options);

  }

  $scope.load();

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $scope.position_id = null;
 
    $scope.office_id = null;

    $scope.strSearch = '';

    $scope.load();

  }
 
  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search: search

      });

    }else{

      $scope.load();
    
    }

  }

  $scope.advance_search = function() {

    $scope.search = {};

    $scope.advanceSearch = false;
 
    $scope.position_id = null;
 
    $scope.office_id = null;

    $('.monthpicker').datepicker({

      format: 'MM',

      autoclose: true,

      minViewMode: 'months',

      maxViewMode: 'months'

    });

    $('.input-daterange').datepicker({

      format: 'yyyy-mm-dd'

    });

    $('.datepicker').datepicker('setDate', '');

    $('.monthpicker').datepicker('setDate', '');

    $('.input-daterange').datepicker('setDate', '');

    $('#advance-search-modal').modal('show');

  }

  $scope.searchFilter = function(search) {

    $scope.filter = false;

    $scope.advanceSearch = true;

    $scope.searchTxt = '';

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

    if (search.filterBy == 'today') {

      $scope.dateToday = Date.parse('today').toString('yyyy-MM-dd');

      $scope.today = Date.parse('today').toString('yyyy-MM-dd');


      $scope.dateToday = $scope.today;

      $scope.load({

        date: $scope.dateToday

      });

    }else if (search.filterBy == 'date') {

      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');

      $scope.load({

        date: $scope.dateToday

      });

    }else if (search.filterBy == 'month') {

      date = $('.monthpicker').datepicker('getDate');

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;

      $scope.startDate = year + '-' + month + '-01';

      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

      $scope.load({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    }else if (search.filterBy == 'this-month') {

      date = new Date();

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;

      $scope.startDate = year + '-' + month + '-01';

      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

      $scope.load({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    }else if (search.filterBy == 'custom') {

      $scope.startDate = Date.parse(search.startDate).toString('yyyy-MM-dd');

      $scope.endDate =  Date.parse(search.endDate).toString('yyyy-MM-dd');


    }

    if(search.office_id !== null && search.office_id !== '' && search.office_id !== undefined){

      $scope.office_id = search.office_id;

    }

    if(search.position_id !== null && search.position_id !== '' && search.position_id !== undefined){

      $scope.position_id = search.position_id;

    }

    $scope.load({

      date        : $scope.dateToday,

      startDate   : $scope.startDate,

      endDate     : $scope.endDate,

      position_id : $scope.position_id,

      office_id   : $scope.office_id

    });

    $('#advance-search-modal').modal('hide');

  }

  $scope.print = function(){

    if($scope.conditionPrintCasual !== '' && $scope.conditionPrintCasual !== null){

      printTable(base + 'print/casuals?print=1' + $scope.conditionPrintCasual);

    }else{

      printTable(base + 'print/casuals?print=1');

    }


  } 

  $scope.printJo = function(){

    if($scope.conditionPrintJo !== '' && $scope.conditionPrintJo !== null){

      printTable(base + 'print/job_orders?print=1' + $scope.conditionPrintJo);

    }else{

      printTable(base + 'print/job_orders?print=1');

    }

  }

  $scope.printCos = function(){

    if($scope.conditionPrintCos !== '' && $scope.conditionPrintCos !== null){

      printTable(base + 'print/contract_of_service?print=1' + $scope.conditionPrintCos);

    }else{

      printTable(base + 'print/contract_of_service?print=1');

    }


  } 
  
});
  