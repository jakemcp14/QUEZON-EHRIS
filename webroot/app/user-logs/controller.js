app.controller('UserLogController', function($scope, UserLog, Select) {

  $('.monthpicker').datepicker({format: "yyyy-mm", minViewMode: "months", pickTime: false});

  $('.yearpicker').datepicker({format: "yyyy",minViewMode: "years",pickTime: false});

  $('.input-daterange').each(function() {$(this).datepicker("clearDates",{format: 'yyyy-mm-dd',autoclose: true,todayHighlight: true});});

  // load settings

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    UserLog.query(options, function(e) {

      if (e.ok) {

        $scope.logs = e.data;

        $scope.conditionsPrint = e.conditionsPrint;     

        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();

  $scope.view = function(data) {
    
    if(data.accounting_entry_id != null){

      Select.get({ code: 'view-entry-user-logs', entry_id : data.accounting_entry_id }, function(e) { 

        $scope.data_entry = e.data[0]; 

      });

      $('#view-entry-modal').modal('show');

    }else if(data.member_id != null){

      printTable(base + 'print/memberlog?memberId=' + data.member_id);

    }

  }

  $scope.updateValue = function(data) {

    UserLog.save({id:data.id}, data, function(e){

      if(e.response){

        $.gritter.add({text: 'Successfully updated!'});

        $scope.load();

      }

    });

  }
   
  $scope.advanceSearch = false;
  
  $scope.advance_search = function() {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $('.monthpicker').datepicker({format: 'MM', autoclose: true, minViewMode: 'months',maxViewMode:'months'});
 
    $('.input-daterange').datepicker({
 
      format: 'mm/dd/yyyy'

    });

    $('#sale-search-modal').modal('show');

  }

  $scope.search_By = function(search) {
  
    $scope.filter = false;
   
    $scope.advanceSearch = true;
   
    $scope.searchTxt = '';
   
    $scope.dateToday = null;
   
    $scope.startDate = null;
   
    $scope.endDate = null;

    $scope.year = null;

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
    
    }else if (search.filterBy == 'thisMonth') {
      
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
    
    }else if (search.filterBy == 'year') {
    
      $scope.year = search.year;
    
    }

    $scope.load({
     
      date       : $scope.dateToday,
     
      startDate  : $scope.startDate,
     
      endDate    : $scope.endDate,

      year       : $scope.year
    
    });

    $('#sale-search-modal').modal('hide');
  
  }

  $scope.print = function(){

    if ($scope.conditionsPrint !== ''){

      printTable(base + 'print/logs?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/logs');

    }

  }
  
});