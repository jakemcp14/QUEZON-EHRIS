app.controller('HdmfContributionController', function($scope, Contribution, PagibigPayable, Select) {
  
  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.loadContribution = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    // options['employeeStatus'] = 5;

    Contribution.query(options, function(e) {

      if (e.ok) {

        $scope.contribution = e.data;

        $scope.contribution_total = e.total;

        $scope.month = e.month

        $scope.contribution_printCondition = e.printCondition;

        // paginator

        $scope.contribution_paginator  = e.paginator;

        $scope.contribution_pages = paginator($scope.contribution_paginator, 5);

      }

    });

  }

  $scope.loadPayable = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    // options['employeeStatus'] = 6;

    PagibigPayable.query(options, function(e) {

      if (e.ok) {

        $scope.payable = e.data;

        $scope.payable_total = e.total;

        $scope.payable_printCondition = e.printCondition;

        // paginator

        $scope.payable_paginator  = e.paginator;

        $scope.payable_pages = paginator($scope.payable_paginator, 5);

      }

    });

  }

  $scope.load = function(options) {

    $scope.loadContribution(options);

    $scope.loadPayable(options);

  }

  $scope.load();

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.searchTxt = '';

    $scope.load();

  }

  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search: search,

        dateToday : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate

      });

    }else{

      $scope.load({

        dateToday : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate

      });

    }

  }
  
  $scope.advanceSearch = false;
  
  $scope.advance_search = function() {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $('.monthpicker').datepicker({format: 'MM', autoclose: true, minViewMode: 'months',maxViewMode:'months'});
 
    $('.input-daterange').datepicker({
 
      format: 'mm/dd/yyyy'

    });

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
     
      $scope.dateToday = Date.parse($scope.today).toString('yyyy-MM-dd');
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;
    
    }

    $scope.load({

      date        : $scope.dateToday,

      startDate   : $scope.startDate,

      endDate     : $scope.endDate,

    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.print = function() {

    if($scope.contribution_printCondition != null && $scope.contribution_printCondition != '' && $scope.contribution_printCondition != undefined) {

      printTable(base + 'print/hdmf_contributions?print=1' + $scope.contribution_printCondition);
     
    }else{

      printTable(base + 'print/hdmf_contributions?print=1');

    }
    
  }

  $scope.printContractual = function() {

    if($scope.payable_printCondition != null && $scope.payable_printCondition != '' && $scope.payable_printCondition != undefined) {

      printTable(base + 'print/hdmf_payable?print=1' + $scope.payable_printCondition);
     
    }else{

      printTable(base + 'print/hdmf_payable?print=1');

    }
    
  }

});

app.controller('PhilhealthContributionController', function($scope, PhilhealthContribution, Select) {
  
  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.loadContribution = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    // options['employeeStatus'] = 5;

    PhilhealthContribution.query(options, function(e) {

      if (e.ok) {

        $scope.contribution = e.data;

        $scope.contribution_total = e.total;

        $scope.month = e.month

        $scope.contribution_printCondition = e.printCondition;

        // paginator

        $scope.contribution_paginator  = e.paginator;

        $scope.contribution_pages = paginator($scope.contribution_paginator, 5);

      }

    });

  }

  $scope.load = function(options) {

    $scope.loadContribution(options);

  }

  $scope.load();

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.searchTxt = '';

    $scope.load();

  }

  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search: search,

        dateToday : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate

      });

    }else{

      $scope.load({

        dateToday : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate

      });

    }

  }
  
  $scope.advanceSearch = false;
  
  $scope.advance_search = function() {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $('.monthpicker').datepicker({format: 'MM', autoclose: true, minViewMode: 'months',maxViewMode:'months'});
 
    $('.input-daterange').datepicker({
 
      format: 'mm/dd/yyyy'

    });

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
     
      $scope.dateToday = Date.parse($scope.today).toString('yyyy-MM-dd');
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;
    
    }

    $scope.load({

      date        : $scope.dateToday,

      startDate   : $scope.startDate,

      endDate     : $scope.endDate,

    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.print = function() {

    if($scope.contribution_printCondition != null && $scope.contribution_printCondition != '' && $scope.contribution_printCondition != undefined) {

      printTable(base + 'print/philhealth_contributions?print=1' + $scope.contribution_printCondition);
     
    }else{

      printTable(base + 'print/philhealth_contributions?print=1');

    }
    
  }

});

app.controller('SssContributionController', function($scope, SssContribution,SssPayable, Select) {
  
  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.loadContribution = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    // options['employeeStatus'] = 5;

    SssContribution.query(options, function(e) {

      if (e.ok) {

        $scope.contribution = e.data;

        $scope.contribution_total = e.total;

        $scope.month = e.month

        $scope.first_cutOff = e.first_cutOff

        $scope.second_cutOff = e.second_cutOff

        $scope.contribution_printCondition = e.printCondition;

        // paginator

        $scope.contribution_paginator  = e.paginator;

        $scope.contribution_pages = paginator($scope.contribution_paginator, 5);

      }

    });

  }

  $scope.loadPayable = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    // options['employeeStatus'] = 6;

    SssPayable.query(options, function(e) {

      if (e.ok) {

        $scope.payable = e.data;

        $scope.payable_total = e.total;

        $scope.payable_printCondition = e.printCondition;

        // paginator

        $scope.payable_paginator  = e.paginator;

        $scope.payable_pages = paginator($scope.payable_paginator, 5);

      }

    });

  }

  $scope.load = function(options) {

    $scope.loadContribution(options);

    $scope.loadPayable(options);

  }

  $scope.load();

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.searchTxt = '';

    $scope.load();

  }

  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search: search,

        dateToday : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate

      });

    }else{

      $scope.load({

        dateToday : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate

      });

    }

  }
  
  $scope.advanceSearch = false;
  
  $scope.advance_search = function() {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $('.monthpicker').datepicker({format: 'MM', autoclose: true, minViewMode: 'months',maxViewMode:'months'});
 
    $('.input-daterange').datepicker({
 
      format: 'mm/dd/yyyy'

    });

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
     
      $scope.dateToday = Date.parse($scope.today).toString('yyyy-MM-dd');
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;
    
    }

    $scope.load({

      date        : $scope.dateToday,

      startDate   : $scope.startDate,

      endDate     : $scope.endDate,

    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.print = function() {

    if($scope.contribution_printCondition != null && $scope.contribution_printCondition != '' && $scope.contribution_printCondition != undefined) {

      printTable(base + 'print/sss_contribution?print=1' + $scope.contribution_printCondition);
     
    }else{

      printTable(base + 'print/sss_contribution?print=1');

    }
    
  }

  $scope.printContractual = function() {

    if($scope.payable_printCondition != null && $scope.payable_printCondition != '' && $scope.payable_printCondition != undefined) {

      printTable(base + 'print/sss_payable?print=1' + $scope.payable_printCondition);
     
    }else{

      printTable(base + 'print/sss_payable?print=1');

    }
    
  }

});