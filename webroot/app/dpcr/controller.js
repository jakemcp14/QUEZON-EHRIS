app.controller('DpcrController', function($scope, Dpcr) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Dpcr.query(options, function(e) {

      if (e.ok) {

        $scope.opcrs = e.data;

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
    

      printTable(base + 'print/generation_dpcr?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/generation_dpcr?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        Dpcr.remove({ id: data.id }, function(e) {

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

app.controller('DpcrAddController', function($scope, Dpcr,Employee, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Dpcr : {

      date : $scope.today

    },

    DpcrStrategy : [],

    DpcrStrategySub : [],

  };

  Select.get({code: 'dpcr-code'}, function(e) {

    $scope.data.Dpcr.code = e.data;

  });

  Select.get({ code: 'offices' },function(e){

    $scope.office = e.data;

  });

  Select.get({ code: 'plantilla-positions' },function(e) {

    $scope.positions = e.data;

  });

  $(document.body).on("keydown", this, function (event) { 

    if (event.keyCode == 116) { // F5 key 

      $scope.data = {

        Dpcr : {

          date : $scope.today

        },

        DpcrStrategy : [],

        DpcrStrategySub : [],

      };

    }

  });

  $(document).ready(function() {

    $scope.data.Dpcr = localStorage.getItem('Dpcr') !== null ? JSON.parse(localStorage.getItem('Dpcr')) : {};

    $scope.data.DpcrStrategy = localStorage.getItem('DpcrStrategy') !== null ? JSON.parse(localStorage.getItem('DpcrStrategy')) : [];

    $scope.data.DpcrStrategySub = localStorage.getItem('DpcrStrategySub') !== null ? JSON.parse(localStorage.getItem('DpcrStrategySub')) : [];

  });

  $(window).on('beforeunload',function() {

    localStorage.setItem("Dpcr",JSON.stringify($scope.data.Dpcr));

    localStorage.setItem("DpcrStrategy",JSON.stringify($scope.data.DpcrStrategy));

    localStorage.setItem("DpcrStrategySub",JSON.stringify($scope.data.DpcrStrategySub));

  });

  $scope.getOffice = function(id){

    if($scope.office.length > 0){

      $.each($scope.office,function(i,val){

        if(id == val.id){

          $scope.data.Dpcr.office_name = val.value;

        }

      });

    }

  }

  $scope.searchEmployee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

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

    $scope.data.Dpcr.employee_id = $scope.employee.id;

    $scope.data.Dpcr.employee_name = $scope.employee.name;

    $scope.data.Dpcr.employeeNumber = $scope.employee.code;

  }

  //core functions

  $scope.addStrategy = function() {

    $('#strategy-form').validationEngine('attach');
    
    $scope.strategy = {};

    $scope.data.DpcrStrategySub = [];

    $('#add-strategy-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#strategy-form").validationEngine('validate');

    if(valid){

      if($scope.data.DpcrStrategySub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.DpcrStrategy.push({

          strategy         : data.strategy,

          DpcrStrategySub  : $scope.data.DpcrStrategySub

        }); 
        
        $('#add-strategy-modal').modal('hide');

      }

    }

  }

  $scope.editStrategy = function(index,data) {

    $('#edit-strategy-form').validationEngine('attach');

    $scope.strategy = {

      index      : index,

      strategy   : data.strategy

    };

    $scope.data.DpcrStrategySub = data.DpcrStrategySub;

    $('#edit-strategy-modal').modal('show');

  }
  
  $scope.updateStrategy = function(data, sub) {

    valid = $("#edit-strategy-form").validationEngine('validate');

    if(valid){

      if($scope.data.DpcrStrategySub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.DpcrStrategy[data.index] = {

          strategy         : data.strategy,

          DpcrStrategySub  : $scope.data.DpcrStrategySub

        }; 

        $('#edit-strategy-modal').modal('hide');

      }

    }

  }
  
  $scope.removeStrategy = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {
    
      $scope.data.DpcrStrategy.splice(index,1);

    }

  }

  //subs 

  $scope.addSubs = function() {

    $('#subs-form').validationEngine('attach');
    
    $scope.subs = {};

    $('#add-subs-modal').modal('show');

  }
  
  $scope.saveSubs = function(data) {

    valid = $("#subs-form").validationEngine('validate');

    if(valid){

      data.alloted_budget = number_format(data.alloted_budget, 2, '.', '');

      $scope.data.DpcrStrategySub.push(data);
      
      $('#add-subs-modal').modal('hide');

    }

  }

  $scope.editSubs = function(index,data) {

    $('#edit-subs-form').validationEngine('attach');

    $scope.subs = {

      index          : index,

      mfo            : data.mfo,

      target         : data.target,

      actual_accomplishment : data.actual_accomplishment,

      q2             : data.q2,

      e2             : data.e2,

      t3             : data.t3,

      a2             : data.a2,

      remarks        : data.remarks,

    };

    $('#edit-subs-modal').modal('show');

  }
  
  $scope.updateSubs = function(data) {

    valid = $("#edit-subs-form").validationEngine('validate');

    if(valid){

      data.alloted_budget = number_format(data.alloted_budget, 2, '.', '');

      $scope.data.DpcrStrategySub[data.index] = data;

      $('#edit-subs-modal').modal('hide');

    }

  }
  
  $scope.removeSubs = function(index) {

    $scope.data.DpcrStrategySub.splice(index,1);

  }

  //end subs

  $scope.Compute = function(){

    $scope.subs.a2 = (parseFloat($scope.subs.q2) + parseFloat($scope.subs.e2) + parseFloat($scope.subs.t3)) / 3;

    $scope.subs.a2 = $scope.subs.a2.toFixed(2);

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({code: 'dpcr-code'}, function(e) {

        $scope.data.Dpcr.code = e.data;

        $('#save').attr('disabled', true);

        Dpcr.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            localStorage.setItem("Dpcr",JSON.stringify({}));

            localStorage.setItem("DpcrStrategy",JSON.stringify({}));

            localStorage.setItem("DpcrStrategySub",JSON.stringify({}));

            window.location = '#/dpcr';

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

app.controller('DpcrViewController', function($scope, Dpcr, $routeParams) {

  $scope.data = {};

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    Dpcr.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.print = function(){

    printTable(base + 'print/print_dpcr/' + $scope.id);

  }

  $scope.load();

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        Dpcr.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/Dpcr";

          }

        });

      }

    });

  } 

});

app.controller('DpcrEditController', function($scope, Dpcr,Employee, $routeParams, Select) {
  
  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Dpcr : {

      date : $scope.today

    },

    DpcrStrategy : [],

    DpcrStrategySub : [],

  };

  Select.get({ code: 'offices' },function(e){

    $scope.office = e.data;

  });

  // load 

  $scope.load = function() {

    Dpcr.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.getOffice = function(id){

    if($scope.office.length > 0){

      $.each($scope.office,function(i,val){

        if(id == val.id){

          $scope.data.Dpcr.office_name = val.value;

        }

      });

    }

  }

  $scope.searchEmployee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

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

    $scope.data.Dpcr.employee_id = $scope.employee.id;

    $scope.data.Dpcr.employee_name = $scope.employee.name;

    $scope.data.Dpcr.employeeNumber = $scope.employee.code;

  }

  //core functions

  $scope.addStrategy = function() {

    $('#strategy-form').validationEngine('attach');
    
    $scope.strategy = {};

    $scope.data.DpcrStrategySub = [];

    $('#add-strategy-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#strategy-form").validationEngine('validate');

    if(valid){

      if($scope.data.DpcrStrategySub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.DpcrStrategy.push({

          strategy         : data.strategy,

          DpcrStrategySub  : $scope.data.DpcrStrategySub

        }); 
        
        $('#add-strategy-modal').modal('hide');

      }

    }

  }

  $scope.editStrategy = function(index,data) {

    $('#edit-strategy-form').validationEngine('attach');

    $scope.strategy = {

      index      : index,

      strategy   : data.strategy

    };

    $scope.data.DpcrStrategySub = data.DpcrStrategySub;

    $('#edit-strategy-modal').modal('show');

  }
  
  $scope.updateStrategy = function(data, sub) {

    valid = $("#edit-strategy-form").validationEngine('validate');

    if(valid){

      if($scope.data.DpcrStrategySub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.DpcrStrategy[data.index] = {

          strategy         : data.strategy,

          DpcrStrategySub  : $scope.data.DpcrStrategySub

        }; 

        $('#edit-strategy-modal').modal('hide');

      }

    }

  }
  
  $scope.removeStrategy = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {
    
      $scope.data.DpcrStrategy.splice(index,1);

    }

  }

  //subs 

  $scope.addSubs = function() {

    $('#subs-form').validationEngine('attach');
    
    $scope.subs = {};

    $('#add-subs-modal').modal('show');

  }
  
  $scope.saveSubs = function(data) {

    valid = $("#subs-form").validationEngine('validate');

    if(valid){

      data.alloted_budget = number_format(data.alloted_budget, 2, '.', '');

      $scope.data.DpcrStrategySub.push(data);
      
      $('#add-subs-modal').modal('hide');

    }

  }

  $scope.editSubs = function(index,data) {

    $('#edit-subs-form').validationEngine('attach');

    $scope.subs = {

      index          : index,

      mfo            : data.mfo,

      target         : data.target,

      actual_accomplishment : data.actual_accomplishment,

      q2             : data.q2,

      e2             : data.e2,

      t3             : data.t3,

      a2             : data.a2,

      remarks        : data.remarks,

    };

    $('#edit-subs-modal').modal('show');

  }
  
  $scope.updateSubs = function(data) {

    valid = $("#edit-subs-form").validationEngine('validate');

    if(valid){

      data.alloted_budget = number_format(data.alloted_budget, 2, '.', '');

      $scope.data.DpcrStrategySub[data.index] = data;

      $('#edit-subs-modal').modal('hide');

    }

  }
  
  $scope.removeSubs = function(index) {

    $scope.data.DpcrStrategySub.splice(index,1);

  }

  //end subs

  $scope.Compute = function(){

    $scope.subs.a2 = (parseFloat($scope.subs.q2) + parseFloat($scope.subs.e2) + parseFloat($scope.subs.t3)) / 3;

    $scope.subs.a2 = $scope.subs.a2.toFixed(2);

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      Dpcr.update({ id : $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/dpcr';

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
