app.controller('PtwarKrasKpisController', function($scope, PtwarKrasKpi) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PtwarKrasKpi.query(options, function(e) {

      if (e.ok) {

        $scope.ptwars = e.data;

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
    

      printTable(base + 'print/ptwar_kras_kpis?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/ptwar_kras_kpis?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        PtwarKrasKpis.remove({ id: data.id }, function(e) {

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

app.controller('PtwarKrasKpisAddController', function($scope, PtwarKrasKpi, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    PtwarKrasKpi : {

      date : $scope.today

    },

    PtwarKrasKpiRecord : []

  };

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  $scope.searchEmployee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};
      
      // paginator

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.data.PtwarKrasKpi.employee_id = $scope.employee.id;

    $scope.data.PtwarKrasKpi.employee_name = $scope.employee.name;

  }

  $scope.addRecord = function() {

    $('#record-form').validationEngine('attach');
    
    $scope.record = {};

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record-form").validationEngine('validate');

    if(valid){

      $scope.data.PtwarKrasKpiRecord.push(data); 
      
      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');

    $scope.record = {

      index : index,

      weight : data.weight,

      key_results : data.key_results

    };

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data, sub) {

    valid = $("#edit-record-form").validationEngine('validate');

    if(valid){

      $scope.data.PtwarKrasKpiRecord[data.index] = data;

      $('#edit-record-modal').modal('hide');

    }

  }
  
  $scope.removeRecord = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.PtwarKrasKpiRecord.splice(index,1);

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      PtwarKrasKpi.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/ptwar-kras-kpis';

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

app.controller('PtwarKrasKpisViewController', function($scope, PtwarKrasKpi, $routeParams) {

  $scope.data = {};

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    PtwarKrasKpi.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.print = function(){

    printTable(base + 'print/ptwar_kras_kpis_view/' + $scope.id);

  }

  $scope.load();

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        PtwarKrasKpi.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/ptwar-kras-kpis";

          }

        });

      }

    });

  } 

});

app.controller('PtwarKrasKpisEditController', function($scope, PtwarKrasKpi, $routeParams, Select) {
  
  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    PtwarKrasKpi : {

      date : $scope.today

    },

    PtwarKrasKpiRecord : []

  };

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  // load 

  $scope.load = function() {

    PtwarKrasKpi.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.searchEmployee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};
      
      // paginator

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.data.PtwarKrasKpi.employee_id = $scope.employee.id;

    $scope.data.PtwarKrasKpi.employee_name = $scope.employee.name;

  }

  $scope.addRecord = function() {

    $('#record-form').validationEngine('attach');
    
    $scope.record = {};

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record-form").validationEngine('validate');

    if(valid){

      $scope.data.PtwarKrasKpiRecord.push(data); 
      
      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');

    $scope.record = {

      index : index,

      weight : data.weight,

      key_results : data.key_results

    };

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data, sub) {

    valid = $("#edit-record-form").validationEngine('validate');

    if(valid){

      $scope.data.PtwarKrasKpiRecord[data.index] = data;

      $('#edit-record-modal').modal('hide');

    }

  }
  
  $scope.removeRecord = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.PtwarKrasKpiRecord.splice(index,1);

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      PtwarKrasKpi.update({ id : $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/ptwar-kras-kpis';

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
