app.controller('GenerationIdpController', function($scope, IndividualPlan) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    IndividualPlan.query(options, function(e) {

      if (e.ok) {

        $scope.plans = e.data;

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
    

      printTable(base + 'print/generation_idp?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/generation_idp?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        IndividualPlan.remove({ id: data.id }, function(e) {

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

app.controller('GenerationIdpAddController', function($scope, IndividualPlan,Employee, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    IndividualPlan : {

      date : $scope.today

    },

    IndividualPlanGoal: [],

    IndividualPlanObjective : []

  };

  Select.get({code: 'idp-code'}, function(e) {

    $scope.data.IndividualPlan.code = e.data;

  });

  Select.get({ code: 'plantilla-positions' },function(e) {

    $scope.positions = e.data;

  });

  Select.get({ code: 'competencies' },function(e) {

    $scope.data.IndividualPlanSub = e.data;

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

    $scope.data.IndividualPlan.employee_id = $scope.employee.id;

    $scope.data.IndividualPlan.employee_name = $scope.employee.name;

    Employee.get({ id: $scope.data.IndividualPlan.employee_id }, function(response) {

      $scope.data.IndividualPlan.position_id = response.data.Employee.PlantillaPositionId;

      $scope.getPosition($scope.data.IndividualPlan.position_id);

      $scope.data.IndividualPlan.contact_no = response.data.Employee.contact_no; 

      $scope.data.IndividualPlan.email = response.data.Employee.personal_email;

    });

  }

  // add goal

  $scope.addGoal = function() {

    $('#goal-form').validationEngine('attach');
    
    $scope.goal = {};

    $('#add-goal-modal').modal('show');

  }
  
  $scope.saveGoal = function(data) {

    valid = $("#goal-form").validationEngine('validate');

    if(valid){

      $scope.data.IndividualPlanGoal.push(data);
      
      $('#add-goal-modal').modal('hide');

    }

  }

  $scope.editGoal = function(index,data) {

    $('#edit-goal-form').validationEngine('attach');
    
    data.index = index;

    $scope.goal = data;

    $('#edit-goal-modal').modal('show');

  }
  
  $scope.updateGoal = function(data) {

    valid = $("#edit-goal-form").validationEngine('validate');

    if(valid){

      $scope.data.IndividualPlanGoal[data.index] = data;

      $('#edit-goal-modal').modal('hide');

    }

  }
  
  $scope.removeGoal = function(index) {

    $scope.data.IndividualPlanGoal.splice(index,1);

  }

  // add development plan

  $scope.addDevelopment = function() {

    $('#development-form').validationEngine('attach');
    
    $scope.development = {};

    $('#add-development-modal').modal('show');

  }
  
  $scope.saveDevelopment = function(data) {

    valid = $("#development-form").validationEngine('validate');

    if(valid){

      data.estimated_cost = number_format(data.estimated_cost, 2, '.', '');

      $scope.data.IndividualPlanObjective.push(data);
      
      $('#add-development-modal').modal('hide');

    }

  }

  $scope.editDevelopment = function(index,data) {

    $('#edit-development-form').validationEngine('attach');
    
    data.index = index;

    $scope.development = data;

    $('#edit-development-modal').modal('show');

  }
  
  $scope.updateDevelopment = function(data) {

    valid = $("#edit-development-form").validationEngine('validate');

    if(valid){

      data.estimated_cost = number_format(data.estimated_cost, 2, '.', '');

      $scope.data.IndividualPlanObjective[data.index] = data;

      $('#edit-development-modal').modal('hide');

    }

  }
  
  $scope.removeDevelopment = function(index) {

    $scope.data.IndividualPlanObjective.splice(index,1);

  }

  $scope.getPosition = function(id){

    if(id !== undefined){

      $.each($scope.positions,function(i,value){

        if(value.id == id){

          $scope.data.IndividualPlan.position_name = value.value;

        }

      });

    }

  }

  $scope.getPositionSup = function(id){

    if(id !== undefined){

      $.each($scope.positions,function(i,value){

        if(value.id == id){

          $scope.data.IndividualPlan.sup_position_name = value.value;

        }

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({code: 'idp-code'}, function(e) {

        $scope.data.IndividualPlan.code = e.data;

        $('#save').attr('disabled', true);

        IndividualPlan.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/generation-idp';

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

app.controller('GenerationIdpViewController', function($scope, IndividualPlan, $routeParams) {

  $scope.data = {};

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    IndividualPlan.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        IndividualPlan.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/generation-idp";

          }

        });

      }

    });

  } 

});

app.controller('GenerationIdpEditController', function($scope, IndividualPlan,Employee, $routeParams, Select) {
  
  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    IndividualPlan : {

      date : $scope.today

    },

    IndividualPlanGoal: [],

    IndividualPlanObjective : []

  };

  Select.get({ code: 'plantilla-positions' },function(e) {

    $scope.positions = e.data;

  });

  // load 

  $scope.load = function() {

    IndividualPlan.get({ id: $scope.id }, function(e) {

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

    $scope.data.IndividualPlan.employee_id = $scope.employee.id;

    $scope.data.IndividualPlan.employee_name = $scope.employee.name;

    Employee.get({ id: $scope.data.IndividualPlan.employee_id }, function(response) {

      $scope.data.IndividualPlan.position_id = response.data.Employee.PlantillaPositionId;

      $scope.getPosition($scope.data.IndividualPlan.position_id);

      $scope.data.IndividualPlan.contact_no = response.data.Employee.contact_no; 

      $scope.data.IndividualPlan.email = response.data.Employee.personal_email;

    });

  }

  // add goal

  $scope.addGoal = function() {

    $('#goal-form').validationEngine('attach');
    
    $scope.goal = {};

    $('#add-goal-modal').modal('show');

  }
  
  $scope.saveGoal = function(data) {

    valid = $("#goal-form").validationEngine('validate');

    if(valid){

      $scope.data.IndividualPlanGoal.push(data);
      
      $('#add-goal-modal').modal('hide');

    }

  }

  $scope.editGoal = function(index,data) {

    $('#edit-goal-form').validationEngine('attach');
    
    data.index = index;

    $scope.goal = data;

    $('#edit-goal-modal').modal('show');

  }
  
  $scope.updateGoal = function(data) {

    valid = $("#edit-goal-form").validationEngine('validate');

    if(valid){

      $scope.data.IndividualPlanGoal[data.index] = data;

      $('#edit-goal-modal').modal('hide');

    }

  }
  
  $scope.removeGoal = function(index) {

    $scope.data.IndividualPlanGoal.splice(index,1);

  }

  // add development plan

  $scope.addDevelopment = function() {

    $('#development-form').validationEngine('attach');
    
    $scope.development = {};

    $('#add-development-modal').modal('show');

  }
  
  $scope.saveDevelopment = function(data) {

    valid = $("#development-form").validationEngine('validate');

    if(valid){

      data.estimated_cost = number_format(data.estimated_cost, 2, '.', '');
      
      $scope.data.IndividualPlanObjective.push(data);
      
      $('#add-development-modal').modal('hide');

    }

  }

  $scope.editDevelopment = function(index,data) {

    $('#edit-development-form').validationEngine('attach');
    
    data.index = index;

    $scope.development = data;

    $('#edit-development-modal').modal('show');

  }
  
  $scope.updateDevelopment = function(data) {

    valid = $("#edit-development-form").validationEngine('validate');

    if(valid){

      data.estimated_cost = number_format(data.estimated_cost, 2, '.', '');

      $scope.data.IndividualPlanObjective[data.index] = data;

      $('#edit-development-modal').modal('hide');

    }

  }
  
  $scope.removeDevelopment = function(index) {

    $scope.data.IndividualPlanObjective.splice(index,1);

  }

  $scope.getPosition = function(id){

    if(id !== undefined){

      $.each($scope.positions,function(i,value){

        if(value.id == id){

          $scope.data.IndividualPlan.position_name = value.value;

        }

      });

    }

  }

  $scope.getPositionSup = function(id){

    if(id !== undefined){

      $.each($scope.positions,function(i,value){

        if(value.id == id){

          $scope.data.IndividualPlan.sup_position_name = value.value;

        }

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      IndividualPlan.update({ id : $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/generation-idp';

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
