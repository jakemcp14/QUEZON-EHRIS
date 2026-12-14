app.controller('PropertyCardController', function($scope, Select,PurchaseManagement) {

  $scope.today     = Date.parse('today').toString('mm-dd-yyyy');

  $('.datepicker').datepicker({format: 'mm-dd-yyyy', autoclose: true});

  $scope.get_office = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 1;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.office = e.data;

        // paginator

        $scope.office_paginator  = e.paginator;

        $scope.office_pages = paginator($scope.office_paginator, 5);

      }

    });

  }

  $scope.get_office_load = function(options) {

    $scope.searchTxtOffice = '';

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 1;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.office = e.data;

        // paginator

        $scope.office_paginator  = e.paginator;

        $scope.office_pages = paginator($scope.office_paginator, 5);

      }

    });

  }
  
  $scope.get_equipment = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 2;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.equipment = e.data;

        // paginator

        $scope.equipment_paginator  = e.paginator;

        $scope.equipment_pages = paginator($scope.equipment_paginator, 5);

      }

    });

  }

  $scope.get_equipment_load = function(options) {

    $scope.searchTxtEquipment = '';

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 2;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.equipment = e.data;

        // paginator

        $scope.equipment_paginator  = e.paginator;

        $scope.equipment_pages = paginator($scope.equipment_paginator, 5);

      }

    });

  }

  $scope.get_fixture = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 3;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.fixture = e.data;

        // paginator

        $scope.fixture_paginator  = e.paginator;

        $scope.fixture_pages = paginator($scope.fixture_paginator, 5);

      }

    });

  }

  $scope.get_fixture_load = function(options) {

    $scope.searchTxtFixture = '';

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 3;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.fixture = e.data;

        // paginator

        $scope.fixture_paginator  = e.paginator;

        $scope.fixture_pages = paginator($scope.fixture_paginator, 5);

      }

    });

  }

  $scope.get_repair = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 4;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.repair = e.data;

        // paginator

        $scope.repair_paginator  = e.paginator;

        $scope.repair_pages = paginator($scope.repair_paginator, 5);

      }

    });

  }

  $scope.get_repair_load = function(options) {

    $scope.searchTxtMarketing = '';

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 4;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.repair = e.data;

        // paginator

        $scope.repair_paginator  = e.paginator;

        $scope.repair_pages = paginator($scope.repair_paginator, 5);

      }

    });

  }

  $scope.get_benefit = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 6;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.benefit = e.data;

        // paginator

        $scope.benefit_paginator  = e.paginator;

        $scope.benefit_pages = paginator($scope.benefit_paginator, 5);

      }

    });

  }

  $scope.get_benefit_load = function(options) {

    $scope.searchTxtBenefit = '';

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 6;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.benefit = e.data;

        // paginator

        $scope.benefit_paginator  = e.paginator;

        $scope.benefit_pages = paginator($scope.benefit_paginator, 5);

      }

    });

  }

  $scope.get_production = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 7;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.production = e.data;

        // paginator

        $scope.production_paginator  = e.paginator;

        $scope.production_pages = paginator($scope.production_paginator, 5);
      }

    });

  }

  $scope.get_production_load = function(options) {

    $scope.searchTxtProduction = '';

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 7;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.production = e.data;

        // paginator

        $scope.production_paginator  = e.paginator;

        $scope.production_pages = paginator($scope.production_paginator, 5);
      }

    });

  }

  $scope.get_vehicle = function(options) {

    options = typeof options !== 'undefined' ?  options : {};
    
    options['type'] = 5;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.vehicle = e.data;

        // paginator

        $scope.vehicle_paginator  = e.paginator;

        $scope.vehicle_pages = paginator($scope.vehicle_paginator, 5);

      }

    });

  }

  $scope.load = function(){

    $scope.get_office();

    $scope.get_equipment();

    $scope.get_fixture();

    $scope.get_repair();

    $scope.get_benefit();

    $scope.get_production();

    $scope.get_vehicle();

  }

  $scope.advanceSearchLoad = function(options){

    if($scope.tabType == 1) $scope.get_office(options);

    if($scope.tabType == 2) $scope.get_equipment(options);

    if($scope.tabType == 3) $scope.get_fixture(options);

    if($scope.tabType == 4) $scope.get_repair(options);

    if($scope.tabType == 6) $scope.get_benefit(options);

    if($scope.tabType == 7) $scope.get_production(options);

    if($scope.tabType == 5) $scope.get_vehicle(options);

  }

  $scope.paginationLoad = function(options){

    if(options['tabType'] == 1 && 
      $scope.office_paginator.prevPage) 
      $scope.get_office(options);

    if(options['tabType'] == 1 && 
      $scope.office_paginator.nextPage) 
      $scope.get_office(options);

    if(options['tabType'] == 2 && 
      $scope.equipment_paginator.prevPage) 
      $scope.get_equipment(options);

    if(options['tabType'] == 2 && 
      $scope.equipment_paginator.nextPage) 
      $scope.get_equipment(options);

    if(options['tabType'] == 3 && 
      $scope.fixture_paginator.prevPage) 
      $scope.get_fixture(options);

    if(options['tabType'] == 3 && 
      $scope.fixture_paginator.nextPage) 
      $scope.get_fixture(options);

    if(options['tabType'] == 4 && 
      $scope.repair_paginator.prevPage) 
      $scope.get_repair(options);

    if(options['tabType'] == 4 && 
      $scope.repair_paginator.nextPage) 
      $scope.get_repair(options);

    if(options['tabType'] == 6 && 
      $scope.benefit_paginator.prevPage)  
      $scope.get_benefit(options);

    if(options['tabType'] == 6 && 
      $scope.benefit_paginator.nextPage) 
      $scope.get_benefit(options);

    if(options['tabType'] == 7 && 
      $scope.production_paginator.prevPage)  
      $scope.get_production(options);

    if(options['tabType'] == 7 && 
      $scope.production_paginator.nextPage)  
      $scope.get_production(options);

    if(options['tabType'] == 5 && 
      $scope.vehicle_paginator.prevPage)  
      $scope.get_vehicle(options);

    if(options['tabType'] == 5 && 
      $scope.vehicle_paginator.nextPage)  
      $scope.get_vehicle(options);

  }



  $scope.load();

  // Advance Search

  $scope.advanceSearch = false;

  $scope.advance_search = function(type) {

    // $scope.search = {};

    $scope.tabType = type;

    $scope.advanceSearch = false;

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

    $scope.searchTxtOffice = '';

    $scope.searchTxtEquipment = '';

    $scope.searchTxtFixture = '';

    $scope.searchTxtMarketing = '';

    $scope.searchTxtVehicle = '';

    $scope.searchTxtBenefit = '';

    $scope.searchTxtProduction = '';

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

    if (search.filterBy == 'today') {

      $scope.dateToday = Date.parse($scope.today).toString('yyyy-MM-dd');

      $scope.advanceSearchLoad({

        date: $scope.dateToday

      });

    }

    else if (search.filterBy == 'date') {

      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');

      $scope.advanceSearchLoad({

        date: $scope.dateToday

      });

    }

    else if (search.filterBy == 'month') {

      date = $('.monthpicker').datepicker('getDate');

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);



      if (month < 10) month = '0' + month;

      $scope.startDate = year + '-' + month + '-01';

      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();



      $scope.advanceSearchLoad({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    }

    else if (search.filterBy == 'this-month') {

      date = new Date();

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);



      if (month < 10) month = '0' + month;

      $scope.startDate = year + '-' + month + '-01';

      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();



      $scope.advanceSearchLoad({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    }

    else if (search.filterBy == 'custom-range') {

      $scope.startDate = search.startDate;

      $scope.endDate = search.endDate;

      $scope.advanceSearchLoad({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    } 

    $('#advance-search-modal').modal('hide');

  }

  $scope.search = function(search) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0){

      $scope.advanceSearch = false;

      $scope.get_office({

        search: search

      });

    }else{

      $scope.get_office();
    
    }

  }

  $scope.search_equipment = function(search) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0){

      $scope.advanceSearch = false;

      $scope.get_equipment({

        search: search

      });

    }else{

      $scope.get_equipment();
    
    }

  }

  $scope.search_fixture = function(search) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0){

      $scope.advanceSearch = false;

      $scope.get_fixture({

        search: search

      });

    }else{

      $scope.get_fixture();
    
    }

  }

  $scope.search_repair = function(search) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0){

      $scope.advanceSearch = false;

      $scope.get_repair({

        search: search

      });

    }else{

      $scope.get_repair();
    
    }

  }

  $scope.search_benefit = function(search) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0){

      $scope.advanceSearch = false;

      $scope.get_benefit({

        search: search

      });

    }else{

      $scope.get_benefit();
    
    }

  }

  $scope.search_production = function(search) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0){

      $scope.advanceSearch = false;

      $scope.get_production({

        search: search

      });

    }else{

      $scope.get_production();
    
    }

  }

  $scope.search_vehicle = function(search) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0){

      $scope.advanceSearch = false;

      $scope.get_vehicle({

        search: search

      });

    }else{

      $scope.get_vehicle();
    
    }

  }

  $scope.print = function(){

    date = '';

    dates = '';

    if($scope.advanceSearch){

      if ($scope.search.filterBy == 'today') {

        dates="&date="+$scope.dateToday;

      }else if ($scope.search.filterBy == 'date') {

        dates="&date="+$scope.dateToday;

      }else if ($scope.search.filterBy == 'month') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }else if ($scope.search.filterBy == 'this-month') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }else if ($scope.search.filterBy == 'custom-range') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }

    }

    if ($scope.searchTxtOffice !== undefined && $scope.searchTxtOffice != null){

      printTable(base + 'print/property_card?search='+$scope.searchTxtOffice + '&type=1'+dates);
    
    }else{

      printTable(base + 'print/property_card?type=1'+date);

    }

  }

  $scope.print_equipment = function(){

    date = '';

    dates = '';

    if($scope.advanceSearch){

      if ($scope.search.filterBy == 'today') {

        dates="&date="+$scope.dateToday;

      }else if ($scope.search.filterBy == 'date') {

        dates="&date="+$scope.dateToday;

      }else if ($scope.search.filterBy == 'month') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }else if ($scope.search.filterBy == 'this-month') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }else if ($scope.search.filterBy == 'custom-range') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }

    }

    if ($scope.searchTxtEquipment !== undefined && $scope.searchTxtEquipment !== null){

      printTable(base + 'print/property_card?search='+$scope.searchTxtEquipment + '&type=2'+dates);
    
    }else{

      printTable(base + 'print/property_card?type=2'+date);

    }

  }

  $scope.print_fixture = function(){

    date = '';

    dates = '';

    if($scope.advanceSearch){

      if ($scope.search.filterBy == 'today') {

        dates="&date="+$scope.dateToday;

      }else if ($scope.search.filterBy == 'date') {

        dates="&date="+$scope.dateToday;

      }else if ($scope.search.filterBy == 'month') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }else if ($scope.search.filterBy == 'this-month') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }else if ($scope.search.filterBy == 'custom-range') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }

    }

    if ($scope.searchTxtFixture !== undefined && $scope.searchTxtFixture !== null){

      printTable(base + 'print/property_card?search='+$scope.searchTxtFixture + '&type=3'+dates);
    
    }else{

      printTable(base + 'print/property_card?type=3'+date);

    }
  
  }

  $scope.print_repair = function(){

    date = '';

    dates = '';

    if($scope.advanceSearch){

      if ($scope.search.filterBy == 'today') {

        dates="&date="+$scope.dateToday;

      }else if ($scope.search.filterBy == 'date') {

        dates="&date="+$scope.dateToday;

      }else if ($scope.search.filterBy == 'month') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }else if ($scope.search.filterBy == 'this-month') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }else if ($scope.search.filterBy == 'custom-range') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }

    }

    if ($scope.searchTxtMarketing !== undefined && $scope.searchTxtMarketing !== null){

      printTable(base + 'print/property_card?search='+$scope.searchTxtMarketing + '&type=4'+dates);
    
    }else{

      printTable(base + 'print/property_card?type=4'+date);

    }

  }

  $scope.print_vehicle = function(){

    date = '';

    dates = '';

    if($scope.advanceSearch){

      if ($scope.search.filterBy == 'today') {

        dates="&date="+$scope.dateToday;

      }else if ($scope.search.filterBy == 'date') {

        dates="&date="+$scope.dateToday;

      }else if ($scope.search.filterBy == 'month') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }else if ($scope.search.filterBy == 'this-month') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }else if ($scope.search.filterBy == 'custom-range') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }

    }

    if ($scope.searchTxtVehicle !== undefined && $scope.searchTxtVehicle !== null){

      printTable(base + 'print/property_card?search='+$scope.searchTxtVehicle + '&type=5'+dates);
    
    }else{

      printTable(base + 'print/property_card?type=5'+date);

    }

  }

  $scope.print_benefit = function(){

    date = '';

    dates = '';

    if($scope.advanceSearch){

      if ($scope.search.filterBy == 'today') {

        dates="&date="+$scope.dateToday;

      }else if ($scope.search.filterBy == 'date') {

        dates="&date="+$scope.dateToday;

      }else if ($scope.search.filterBy == 'month') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }else if ($scope.search.filterBy == 'this-month') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }else if ($scope.search.filterBy == 'custom-range') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }

    }

    if ($scope.searchTxtBenefit !== undefined && $scope.searchTxtBenefit !== null){

      printTable(base + 'print/property_card?search='+$scope.searchTxtBenefit + '&type=6'+dates);
    
    }else{

      printTable(base + 'print/property_card?type=6'+date);

    }

  }

  $scope.print_production = function(){

    date = '';

    dates = '';

    if($scope.advanceSearch){

      if ($scope.search.filterBy == 'today') {

        dates="&date="+$scope.dateToday;

      }else if ($scope.search.filterBy == 'date') {

        dates="&date="+$scope.dateToday;

      }else if ($scope.search.filterBy == 'month') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }else if ($scope.search.filterBy == 'this-month') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }else if ($scope.search.filterBy == 'custom-range') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }

    }

    if ($scope.searchTxtProduction !== undefined && $scope.searchTxtProduction !== null){

      printTable(base + 'print/property_card?search='+$scope.searchTxtProduction + '&type=7'+dates);
    
    }else{

      printTable(base + 'print/property_card?type=7'+date);

    }

  }

});

app.controller('PropertyCardViewController', function($scope, $routeParams, PurchaseManagement,EditPurchaseManagement, Select) {
  
  $scope.id = $routeParams.id;

  // load inventories

  $scope.load = function() {

    $scope.isProperty = $routeParams.property !== undefined ? true : false;

    PurchaseManagement.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.mgmt = true;

    });

  }

  $scope.load();

  $scope.print = function(stock) {

    printTable(base + 'print/property_card_view/'+ $scope.id + '?stock_id=' + stock.id);

  }

  $scope.updateData = function(id,value){
    
    EditPurchaseManagement.update({id: id}, value, function(e){ 

      if (e.ok) {

        $.gritter.add({

          title: 'Successful',

          text : e.msg

        });

      }else{

        $.gritter.add({

          title: 'Warning',

          text : 'Failed to update'

        });

      }
          
    });

  }

});