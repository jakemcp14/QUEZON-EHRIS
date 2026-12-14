app.controller('PayrollCertificationController', function($scope, PayrollCertification, PayrollRecord) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });
  
  $scope.data = {

    PayrollRecord : {}
  
  }

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PayrollCertification.query(options, function(e) {

      if (e.ok) {

        $scope.employees = e.data;
     
        $scope.conditionsPrint = e.conditionsPrint;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/payroll_certification?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/payroll_certification?print=1');

    }

  }

  $scope.searchy = function(search) {
  
    search = typeof search !== 'undefined' ?  search : '';

    $scope.searchTxts = search;

    if (search.length > 0){

      $scope.load({

        search    : search,

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate

      });

    }else{

      $scope.load({

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate

      });
    
    }
  
  }

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.searchTxt = '';

    $scope.load();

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
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;

      $scope.load({
       
        startDate: $scope.startDate,
       
        endDate: $scope.endDate
      
      });
    
    }

    $('#advance-search-modal').modal('hide');
  
  } 
    
  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.name +' ?', function(c) {

      if (c) {

        PayrollCertification.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  } 
});

app.controller('PayrollCertificationViewController', function($scope, PayrollCertification, $routeParams) {

  $scope.id = $routeParams.id;

  $scope.load = function() {

    PayrollCertification.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  // $scope.print_payslip = function(data) {

  //   console.log(data);

  //   date  = new Date();

  //   year  = date.getFullYear();

  //   month = date.getMonth();

  //   lastDay = new Date(year, month, 0);

  //   printTable(base + 'print/payslip/' + $scope.id + '/'+data.PayrollRecordSub.id + '?period=' + $scope.data.PayrollRecord.period + '&month=' + month + '&type=staff');

  // }

  $scope.print_payslip = function(data) {

    date  = new Date();

    year  = date.getFullYear();

    month = date.getMonth();

    lastDay = new Date(year, month, 0);

    printTable(base + 'print/payslip/' + $scope.id + '?employee_id='+data.employee_id);

  }

  $scope.print = function(){

    printTable(base + 'print/self_payroll_record/'+$routeParams.id); 

  } 

  

  $scope.viewDetails = function(data){

    $scope.sub = data;

    $('#view-payroll-modal').modal('show');

  }

});
