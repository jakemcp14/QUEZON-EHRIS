app.controller('EmployeeIncentivesController', function($scope, EmployeeIncentive) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    EmployeeIncentive.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.strSearch = '';
   
    $scope.dateToday = null;
   
    $scope.startDate = null;
   
    $scope.endDate = null;

    $scope.load();

  }

  $scope.load();

  $scope.searchy = function(search) {
    
    search = typeof search !== 'undefined' ?  search : '';

    $scope.strSearch = search;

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
    

      printTable(base + 'print/employee_incentives?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/employee_incentives?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        EmployeeIncentive.remove({ id: data.id }, function(e) {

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

app.controller('EmployeeIncentivesAddController', function($scope, EmployeeIncentive, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    EmployeeIncentive : {

      date : $scope.today

    },

    EmployeeIncentiveSub : []

  };

  Select.get({code: 'employee-incentive-code'}, function(e) {

    $scope.data.EmployeeIncentive.code = e.data;

  });

  Select.get({code: 'incentive'}, function(e) {

    $scope.types = e.data;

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

    $scope.data.EmployeeIncentive.employee_id = $scope.employee.id;

    $scope.data.EmployeeIncentive.employee_name = $scope.employee.name;

  }

  $scope.getType = function(id){

    if($scope.types.length > 0){

      $.each($scope.types,function(i,val){

        if(id == val.id){

          $scope.incentive.incentive = val.value;

        }

      });

    }

  }

  // add incentive

  $scope.addIncentive = function() {

    $('#bonus_form').validationEngine('attach');
    
    $scope.incentive = {};

    $('#add-incentive-modal').modal('show');

  }
  
  $scope.saveIncentive = function(data) {

    valid = $("#incentive_form").validationEngine('validate');

    if(valid){

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.EmployeeIncentiveSub.push(data);
      
      $('#add-incentive-modal').modal('hide');

    }

  }

  $scope.editIncentive = function(index,data) {

    $('#edit_incentive_form').validationEngine('attach');
    
    data.index = index;

    $scope.incentive = data;

    $('#edit-incentive-modal').modal('show');

  }
  
  $scope.updateIncentive = function(data) {

    valid = $("#edit_incentive_form").validationEngine('validate');

    if(valid){

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.EmployeeIncentiveSub[data.index] = data;
      
      $('#edit-incentive-modal').modal('hide');

    }

  }
  
  $scope.removeIncentive = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.EmployeeIncentiveSub.splice(index,1);

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      $('#save').attr('disabled', true);

      EmployeeIncentive.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/employee-incentive';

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

app.controller('EmployeeIncentivesViewController', function($scope, EmployeeIncentive, $routeParams) {

  $scope.id = $routeParams.id;

  // load 
  $scope.load = function() {

    EmployeeIncentive.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        EmployeeIncentive.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/employee-incentive";

          }

        });

      }

    });

  } 

});

app.controller('EmployeeIncentivesEditController', function($scope, EmployeeIncentive, $routeParams, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    EmployeeIncentive : {

      date : $scope.today

    },

    EmployeeIncentiveSub : []

  };

  Select.get({code: 'incentive'}, function(e) {

    $scope.types = e.data;

  });

  // load 
  $scope.load = function() {

    EmployeeIncentive.get({ id: $scope.id }, function(e) {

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

    $scope.data.EmployeeIncentive.employee_id = $scope.employee.id;

    $scope.data.EmployeeIncentive.employee_name = $scope.employee.name;

  }

  $scope.getType = function(id){

    if($scope.types.length > 0){

      $.each($scope.types,function(i,val){

        if(id == val.id){

          $scope.incentive.incentive = val.value;

        }

      });

    }

  }

  // add incentive

  $scope.addIncentive = function() {

    $('#bonus_form').validationEngine('attach');
    
    $scope.incentive = {};

    $('#add-incentive-modal').modal('show');

  }
  
  $scope.saveIncentive = function(data) {

    valid = $("#incentive_form").validationEngine('validate');

    if(valid){

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.EmployeeIncentiveSub.push(data);
      
      $('#add-incentive-modal').modal('hide');

    }

  }

  $scope.editIncentive = function(index,data) {

    $('#edit_incentive_form').validationEngine('attach');
    
    data.index = index;

    $scope.incentive = data;

    $('#edit-incentive-modal').modal('show');

  }
  
  $scope.updateIncentive = function(data) {

    valid = $("#edit_incentive_form").validationEngine('validate');

    if(valid){

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.EmployeeIncentiveSub[data.index] = data;
      
      $('#edit-incentive-modal').modal('hide');

    }

  }
  
  $scope.removeIncentive = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.EmployeeIncentiveSub.splice(index,1);

    }

  }

  $scope.save = function() {
 
    valid = $("#form").validationEngine('validate');
 
    if (valid) {

      $('#save').attr('disabled', true);

      EmployeeIncentive.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/employee-incentive';

        } else {

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,

          });
        }

      }); 
 
    }
 
  }

}); 

app.controller('EmployeeIncentivesAddMultipleController', function($scope, EmployeeIncentiveMultiple, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    EmployeeIncentive : {

      date : $scope.today

    },

    EmployeeIncentiveSub : [],

    EmployeeIncentiveEmployee : []

  };

  Select.get({code: 'incentive'}, function(e) {

    $scope.types = e.data;

  });

  Select.get({code: 'employee-list-incentive'}, function(e) {

    $scope.data.EmployeeIncentiveEmployee = e.data;

  });

  $scope.selectall = function() {

    if ($scope.selectAll) {

      bool = true;

    } else {

      bool = false;

    }

    for (i in $scope.data.EmployeeIncentiveEmployee) {

      $scope.data.EmployeeIncentiveEmployee[i].selected = bool;

    }

  }

  $scope.getType = function(id){

    if($scope.types.length > 0){

      $.each($scope.types,function(i,val){

        if(id == val.id){

          $scope.incentive.incentive = val.value;

        }

      });

    }

  }

  // add incentive

  $scope.addIncentive = function() {

    $('#bonus_form').validationEngine('attach');
    
    $scope.incentive = {};

    $('#add-incentive-modal').modal('show');

  }
  
  $scope.saveIncentive = function(data) {

    valid = $("#incentive_form").validationEngine('validate');

    if(valid){

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.EmployeeIncentiveSub.push(data);
      
      $('#add-incentive-modal').modal('hide');

    }

  }

  $scope.editIncentive = function(index,data) {

    $('#edit_incentive_form').validationEngine('attach');
    
    data.index = index;

    $scope.incentive = data;

    $('#edit-incentive-modal').modal('show');

  }
  
  $scope.updateIncentive = function(data) {

    valid = $("#edit_incentive_form").validationEngine('validate');

    if(valid){

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.EmployeeIncentiveSub[data.index] = data;
      
      $('#edit-incentive-modal').modal('hide');

    }

  }
  
  $scope.removeIncentive = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.EmployeeIncentiveSub.splice(index,1);

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      let text = "Are you sure you want save to this record ?";

      if (confirm(text) == true) {

        EmployeeIncentiveMultiple.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/employee-incentive';

          } else {

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

          }

        });

      }

    }

  }

});