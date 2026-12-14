app.controller('OfficePerformanceMonitoringController', function($scope, OfficePerformance) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    OfficePerformance.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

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
    

      printTable(base + 'print/office_performance_indicator?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/office_performance_indicator?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.mfo +' ?', function(c) {

      if (c) {

        OfficePerformance.remove({ id: data.id }, function(e) {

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

});

app.controller('OfficePerformanceMonitoringAddController', function($scope, OfficePerformance, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    OfficePerformance : {

      date : $scope.today

    },

    OfficePerformanceSub : []

  };

  $(document.body).on("keydown", this, function (event) { 

    if (event.keyCode == 116) { // F5 key 

      $scope.data = {

        OfficePerformance : {

          date : $scope.today

        },

        OfficePerformanceSub : []

      };

    }

  });

  $(document).ready(function() {

    $scope.data.OfficePerformance = localStorage.getItem('OfficePerformance') !== null ? JSON.parse(localStorage.getItem('OfficePerformance')) : {};

    $scope.data.OfficePerformanceSub = localStorage.getItem('OfficePerformanceSub') !== null ? JSON.parse(localStorage.getItem('OfficePerformanceSub')) : [];

  });

  $(window).on('beforeunload',function() {

    localStorage.setItem("OfficePerformance",JSON.stringify($scope.data.OfficePerformance));

    localStorage.setItem("OfficePerformanceSub",JSON.stringify($scope.data.OfficePerformanceSub));

  });

  // add record

  $scope.addRecord = function() {

    $('#record_form').validationEngine('attach');
    
    $scope.record = {};

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record_form").validationEngine('validate');

    if(valid){

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.OfficePerformanceSub.push(data);
      
      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit_record_form').validationEngine('attach');
    
    data.index = index;

    $scope.record = {

      index               : index,

      performance_measure : data.performance_measure,

      success_indicators  : data.success_indicators,
      
      division            : data.division,
      
      outcome             : data.outcome

    };

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data) {

    valid = $("#edit_record_form").validationEngine('validate');

    if(valid){

      $scope.data.OfficePerformanceSub[data.index] = data;
      
      $('#edit-record-modal').modal('hide');

    }

  }
  
  $scope.removeRecord = function(index) {

    $scope.data.OfficePerformanceSub.splice(index,1);

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      OfficePerformance.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          localStorage.setItem("OfficePerformance",JSON.stringify({}));

          localStorage.setItem("OfficePerformanceSub",JSON.stringify({}));

          window.location = '#/office-performance-indicator';

        } else {

          $('#save').attr('disabled', false);

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,

          });

        }

      });

    }

  }

});

app.controller('OfficePerformanceMonitoringViewController', function($scope, OfficePerformance, $routeParams) {

  $scope.data = {};

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    OfficePerformance.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.mfo +' ?', function(c) {

      if (c) {

        OfficePerformance.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/office-performance-indicator";

          }

        });

      }

    });

  } 

});

app.controller('OfficePerformanceMonitoringEditController', function($scope, OfficePerformance, $routeParams, Select) {
  
  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    OfficePerformance : {

      date : $scope.today

    },

    OfficePerformanceSub : []

  };

  // load 

  $scope.load = function() {

    OfficePerformance.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  // add record

  $scope.addRecord = function() {

    $('#record_form').validationEngine('attach');
    
    $scope.record = {};

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record_form").validationEngine('validate');

    if(valid){

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.OfficePerformanceSub.push(data);
      
      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit_record_form').validationEngine('attach');
    
    data.index = index;

    $scope.record = {

      index               : index,

      performance_measure : data.performance_measure,

      success_indicators  : data.success_indicators,
      
      division            : data.division,
      
      outcome             : data.outcome

    };

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data) {

    valid = $("#edit_record_form").validationEngine('validate');

    if(valid){

      $scope.data.OfficePerformanceSub[data.index] = data;
      
      $('#edit-record-modal').modal('hide');

    }

  }
  
  $scope.removeRecord = function(index) {

    $scope.data.OfficePerformanceSub.splice(index,1);

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      OfficePerformance.update({ id : $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/office-performance-indicator';

        } else {

          $('#save').attr('disabled', false);

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,

          });

        }

      });

    }

  }

}); 
