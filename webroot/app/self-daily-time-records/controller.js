app.controller('SelfDailyTimeRecordController', function($scope, SelfDailyTimeRecord, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    SelfDailyTimeRecord.query(options, function(e) {

      if (e.ok) {

        $scope.dtrs = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        //pagination

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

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

  $scope.advanceSearch = false;
  
  $scope.advance_search = function() {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $('.monthpicker').datepicker({format: 'MM', autoclose: true, minViewMode: 'months',maxViewMode:'months'});
 
    $('.input-daterange').datepicker({format: 'mm/dd/yyyy'});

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
    
      $scope.startDate = Date.parse(search.startDate).toString('yyyy-MM-dd');

      $scope.endDate = Date.parse(search.endDate).toString('yyyy-MM-dd');
    
    }

    $scope.load({

      date : $scope.dateToday,

      startDate : $scope.startDate,

      endDate : $scope.endDate

    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/self_daily_time_record?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/self_time_record?print=1');

    }

  }
  
});

app.controller('SelfDailyTimeRecordViewController', function($scope, $routeParams, Select, SelfDailyTimeRecord, DailyTimeRecordSub,DailyTimeRecordSync) {
  
  $scope.id = $routeParams.id;

  //Date Picker

  $('.datepicker').datepicker({

    format : 'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });  

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'bottom',

  });

  // load settings
     
  $scope.load = function(callback) {

    SelfDailyTimeRecord.get({ id: $scope.id }, function(e){

      $scope.data = e.data;
      $scope.data.Holidays = e.holidays || [];

      //pagination

      $scope.paginator = e.paginator;

      $scope.pages = paginator($scope.paginator, 5);

      if (typeof callback === 'function') {
        callback();
      }

    });

  }

  $scope.load();

  $scope.viewDetails = function(data){

    $scope.data.DailyTimeRecordSub = data.DailyTimeRecordSub;
    $scope.currentDetailEmployeeId = data.id;

    $('#view-dtr-modal').modal('show');

  }

  $scope.editRecord = function(id,index){

    $('#employee-dtr-record-edit-single').modal('show');

    DailyTimeRecordSub.get({ id: id }, function(e) {

      $scope.index = index;

      $scope.dtr = e.data;

    });

  }

  $scope.saveSingle = function(dtr){
    var saveData = {
      DailyTimeRecordSub: dtr
    };

    DailyTimeRecordSub.save({id : dtr.id}, saveData, function(e) {
      if (e.ok && e.data && e.data.DailyTimeRecordSub) {
        $.gritter.add({
          title: 'Successful!',
          text:  e.msg,
        });

        if ($scope.data && Array.isArray($scope.data.DailyTimeRecordSub)) {
          $scope.data.DailyTimeRecordSub[$scope.index] = angular.extend({}, $scope.data.DailyTimeRecordSub[$scope.index] || {}, e.data.DailyTimeRecordSub);
        }

        DailyTimeRecordSub.get({ id: dtr.id }, function (refresh) {
          if (refresh && refresh.data && refresh.data.DailyTimeRecordSub) {
            $scope.data.DailyTimeRecordSub[$scope.index] = refresh.data.DailyTimeRecordSub;
          }
        });

        $('#employee-dtr-record-edit-single').modal('hide');
      } else {
        $.gritter.add({
          title: 'Warning!',
          text:  e.msg || 'Error saving record',
        });
      }
    }, function(error) {
      $.gritter.add({
        title: 'Error!',
        text: 'Failed to save record.',
      });
      console.error('DailyTimeRecordSub.save error:', error);
    });
  }

  // remove dtr

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + $scope.name + '?', function(b) {

      if (b) {

        DailyTimeRecord.remove({ id: $scope.data.DailyTimeRecord.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            window.location = '#/daily-time-records';

            $scope.load({

              page: $scope.paginator.page,

              search: $scope.searchTxt

            });

          }

        });

      }

    });

  }

  $scope.sync = function(data) {

    bootbox.confirm('Are you sure you want sync this attendance ?', function(c) {

      if (c) {

        DailyTimeRecordSync.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

          }else{

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  } 

  $scope.import = function (id) {

    printTable(base + 'print/import_dtr/'+$scope.id);

  }

  $scope.print = function (id) {

    printTable(base + 'print/print_dtr/'+$scope.id);

  }

  $scope.print_per_dtr = function (data) {

    printTable(base + 'print/print_per_dtr/'+ $scope.id +'?employee_id='+data.employee_id);

  }

});