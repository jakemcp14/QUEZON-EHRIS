app.controller('SpmsCalendarController', function($scope, SpmsCalendar) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    SpmsCalendar.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.current_year = e.current_year;

        $scope.last_year = e.last_year;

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
    

      printTable(base + 'print/spms_calendar?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/spms_calendar?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.activity +' ?', function(c) {

      if (c) {

        SpmsCalendar.remove({ id: data.id }, function(e) {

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

app.controller('SpmsCalendarAddController', function($scope, SpmsCalendar,Employee, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.current_year = Date.parse('today').toString('yyyy');

  var year  = new Date($scope.today).getFullYear() - 1;

  $scope.last_year = year;

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    SpmsCalendar : {

      date : $scope.today

    },

    SpmsCalendarSub : [],

  };

  $(document.body).on("keydown", this, function (event) { 

    if (event.keyCode == 116) { // F5 key 

      $scope.data = {

        SpmsCalendar : {

          date : $scope.today

        },

        SpmsCalendarSub : [],

      };

    }

  });

  $(document).ready(function() {

    $scope.data.SpmsCalendar = localStorage.getItem('SpmsCalendar') !== null ? JSON.parse(localStorage.getItem('SpmsCalendar')) : {};

    $scope.data.SpmsCalendarSub = localStorage.getItem('SpmsCalendarSub') !== null ? JSON.parse(localStorage.getItem('SpmsCalendarSub')) : [];

  });

  $(window).on('beforeunload',function() {

    localStorage.setItem("SpmsCalendar",JSON.stringify($scope.data.SpmsCalendar));

    localStorage.setItem("SpmsCalendarSub",JSON.stringify($scope.data.SpmsCalendarSub));

  });

  //core functions

  $scope.addRecord = function() {

    $('#record_form').validationEngine('attach');
    
    $scope.record = {

      type : 'N/A'

    };

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record_form").validationEngine('validate');

    if(valid){

      $scope.data.SpmsCalendarSub.push(data); 
      
      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit_record_form').validationEngine('attach');

    $scope.record = {

      index      : index,

      activity   : data.activity,

      responsible   : data.responsible,

      submit_to   : data.submit_to,

      type   : data.type,

      ly_oct : data.ly_oct,

      ly_nov : data.ly_nov,

      ly_dec : data.ly_dec,

      cy_jan   : data.cy_jan,

      cy_feb   : data.cy_feb,

      cy_mar   : data.cy_mar,

      cy_apr   : data.cy_apr,

      cy_may   : data.cy_may,

      cy_jun   : data.cy_jun,

      cy_jul   : data.cy_jul,

      cy_aug   : data.cy_aug,

      cy_sep   : data.cy_sep,

      cy_oct   : data.cy_oct,

      cy_nov   : data.cy_nov,

      cy_dec   : data.cy_dec

    };

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data, sub) {

    valid = $("#edit_record_form").validationEngine('validate');

    if(valid){

      $scope.data.SpmsCalendarSub[data.index] = data; 

      $('#edit-record-modal').modal('hide');

    }

  }
  
  $scope.removeRecord = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {
    
      $scope.data.SpmsCalendarSub.splice(index,1);

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      SpmsCalendar.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          localStorage.setItem("SpmsCalendar",JSON.stringify({}));

          localStorage.setItem("SpmsCalendarSub",JSON.stringify({}));

          window.location = '#/spms-calendar';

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

app.controller('SpmsCalendarViewController', function($scope, SpmsCalendar, $routeParams) {

  $scope.data = {};

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    SpmsCalendar.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.print = function(){

    printTable(base + 'print/print_dpcr/' + $scope.id);

  }

  $scope.load();

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.activity +' ?', function(c) {

      if (c) {

        SpmsCalendar.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/spms-calendar";

          }

        });

      }

    });

  } 

});

app.controller('SpmsCalendarEditController', function($scope, SpmsCalendar,Employee, $routeParams, Select) {
  
  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.current_year = Date.parse('today').toString('yyyy');

  var year  = new Date($scope.today).getFullYear() - 1;

  $scope.last_year = year;

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    SpmsCalendar : {

      date : $scope.today

    },

    SpmsCalendarSub : [],

  };

  // load 

  $scope.load = function() {

    SpmsCalendar.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  //core functions

  $scope.addRecord = function() {

    $('#record_form').validationEngine('attach');
    
    $scope.record = {

      type : 'N/A'

    };

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record_form").validationEngine('validate');

    if(valid){

      $scope.data.SpmsCalendarSub.push(data); 
      
      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit_record_form').validationEngine('attach');

    $scope.record = {

      index      : index,

      activity   : data.activity,

      responsible   : data.responsible,

      submit_to   : data.submit_to,

      type   : data.type,

      ly_oct : data.ly_oct,

      ly_nov : data.ly_nov,

      ly_dec : data.ly_dec,

      cy_jan   : data.cy_jan,

      cy_feb   : data.cy_feb,

      cy_mar   : data.cy_mar,

      cy_apr   : data.cy_apr,

      cy_may   : data.cy_may,

      cy_jun   : data.cy_jun,

      cy_jul   : data.cy_jul,

      cy_aug   : data.cy_aug,

      cy_sep   : data.cy_sep,

      cy_oct   : data.cy_oct,

      cy_nov   : data.cy_nov,

      cy_dec   : data.cy_dec

    };

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data, sub) {

    valid = $("#edit_record_form").validationEngine('validate');

    if(valid){

      $scope.data.SpmsCalendarSub[data.index] = data; 

      $('#edit-record-modal').modal('hide');

    }

  }
  
  $scope.removeRecord = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {
    
      $scope.data.SpmsCalendarSub.splice(index,1);

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      SpmsCalendar.update({ id : $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/spms-calendar';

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
