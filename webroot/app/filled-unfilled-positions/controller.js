app.controller('FilledUnfilledPositionsController', function($scope, FilledUnfilledPosition, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({ code: 'plantilla-position'}, function (e){

    $scope.plantilla_positions = e.data;

  });

  Select.get({ code: 'plantilla-office'}, function (e){

    $scope.plantilla_offices = e.data;

  });

  // load data

  $scope.filled_positions = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 1;

    FilledUnfilledPosition.query(options, function(e) {

      if (e.ok) {

        $scope.filled_data = e.data;

        $scope.conditionsPrintFilled = e.conditionsPrint;

        //pagination

        $scope.filled_paginator = e.paginator;

        $scope.filled_pages = paginator($scope.filled_paginator, 5);

      }

    });

  }

  $scope.unfilled_positions = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 0;

    FilledUnfilledPosition.query(options, function(e) {

      if (e.ok) {

        $scope.unfilled_data = e.data;

        $scope.conditionsPrintUnfilled = e.conditionsPrint;

        //pagination

        $scope.unfilled_paginator = e.paginator;

        $scope.unfilled_pages = paginator($scope.unfilled_paginator, 5);

      }

    });

  }

  $scope.load = function(options){

    options = typeof options !== 'undefined' ?  options : {};

    $scope.filled_positions(options);

    $scope.unfilled_positions(options);

  };

  $scope.load();

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';
   
    $scope.dateToday = null;
   
    $scope.startDate = null;
   
    $scope.endDate = null;

    $scope.load();

  }

  $scope.searchy = function(search) {
    
    search = typeof search !== 'undefined' ?  search : '';

    $scope.searchTxts = search;

    if (search.length > 0){

      $scope.load({

        search    : search,

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate,

        office_id : $scope.office_id,

        position_id : $scope.position_id,

      });

    }else{

      $scope.load({

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate,

        office_id : $scope.office_id,

        position_id : $scope.position_id,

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

    $scope.office_id = null;

    $scope.position_id = null;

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

    if($scope.search.office_id != undefined || $scope.search.office_id != '' || $scope.search.office_id != null){

      $scope.office_id = $scope.search.office_id;

    }

    if($scope.search.position_id != undefined || $scope.search.position_id != '' || $scope.search.position_id != null){

      $scope.position_id = $scope.search.position_id;

    }

    $scope.load({

      date : $scope.dateToday,

      startDate : $scope.startDate,

      endDate : $scope.endDate,

      office_id : $scope.office_id,

      position_id : $scope.position_id,

    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.printFilled = function(){

    date = "";
    
    if ($scope.conditionsPrintFilled !== '') {
    

      printTable(base + 'print/filled?print=1' + $scope.conditionsPrintFilled);

    }else{

      printTable(base + 'print/filled?print=1');

    }

  }

  $scope.printUnfilled = function(){

    date = "";
    
    if ($scope.conditionsPrintUnfilled !== '') {
    

      printTable(base + 'print/unfilled?print=1' + $scope.conditionsPrintUnfilled);

    }else{

      printTable(base + 'print/unfilled?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        Allowance.remove({ id: data.id }, function(e) {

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

app.controller('AllowanceAddController', function($scope, Allowance, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Allowance : {

      date : $scope.today

    },

    AllowanceSub : []

  };

  Select.get({code: 'allowance-code'}, function(e) {

    $scope.data.Allowance.code = e.data;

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

      name : employee.code + ' - ' + employee.name + ' - ('+ employee.type +')'

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.data.Allowance.employee_id = $scope.employee.id;

    $scope.data.Allowance.employeeNumber = $scope.employee.code;

    $scope.data.Allowance.employee_name = $scope.employee.name;

  }


  // add allowance

  $scope.addAllowance = function() {

    $('#allowance_form').validationEngine('attach');
    
    $scope.allowance = {};

    $('#add-allowance-modal').modal('show');

  }
  
  $scope.saveAllowance = function(data) {

    valid = $("#allowance_form").validationEngine('validate');

    if(valid){

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.AllowanceSub.push(data);
      
      $('#add-allowance-modal').modal('hide');

    }

  }

  $scope.editAllowance = function(index,data) {

    $('#edit_allowance_form').validationEngine('attach');
    
    data.index = index;

    $scope.allowance = data;

    $('#edit-allowance-modal').modal('show');

  }
  
  $scope.updateAllowance = function(data) {

    valid = $("#edit_allowance_form").validationEngine('validate');

    if(valid){

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.AllowanceSub[data.index] = data;
      
      $('#edit-allowance-modal').modal('hide');

    }

  }
  
  $scope.removeAllowance = function(index) {

    $scope.data.AllowanceSub.splice(index,1);

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({code: 'allowance-code'}, function(e) {

        $scope.data.Allowance.code = e.data;

        $('#save').attr('disabled', true);

        Allowance.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/allowances';

          } else {

            $('#save').attr('disabled', false);

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

          }

        });

      });

    }

  }

});

app.controller('AllowanceViewController', function($scope, Allowance, $routeParams) {

  $scope.data = {};

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    Allowance.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        Allowance.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/allowances";

          }

        });

      }

    });

  } 

});

app.controller('AllowanceEditController', function($scope, Allowance, $routeParams, Select) {
  
  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Allowance : {

      date : $scope.today

    },

    AllowanceSub : []

  };

  // load 

  $scope.load = function() {

    Allowance.get({ id: $scope.id }, function(e) {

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

      name : employee.code + ' - ' + employee.name + ' - ('+ employee.type +')'

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.data.Allowance.employee_id = $scope.employee.id;

    $scope.data.Allowance.employeeNumber = $scope.employee.code;

    $scope.data.Allowance.employee_name = $scope.employee.name;

  }


  // add allowance

  $scope.addAllowance = function() {

    $('#allowance_form').validationEngine('attach');
    
    $scope.allowance = {};

    $('#add-allowance-modal').modal('show');

  }
  
  $scope.saveAllowance = function(data) {

    valid = $("#allowance_form").validationEngine('validate');

    if(valid){

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.AllowanceSub.push(data);
      
      $('#add-allowance-modal').modal('hide');

    }

  }

  $scope.editAllowance = function(index,data) {

    $('#edit_allowance_form').validationEngine('attach');
    
    data.index = index;

    $scope.allowance = data;

    $('#edit-allowance-modal').modal('show');

  }
  
  $scope.updateAllowance = function(data) {

    valid = $("#edit_allowance_form").validationEngine('validate');

    if(valid){

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.AllowanceSub[data.index] = data;
      
      $('#edit-allowance-modal').modal('hide');

    }

  }
  
  $scope.removeAllowance = function(index) {

    $scope.data.AllowanceSub.splice(index,1);

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      Allowance.update({ id : $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/allowances';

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
