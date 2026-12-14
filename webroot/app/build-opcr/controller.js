app.controller('BuildOpcrController', function($scope, BuildOpcr) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    BuildOpcr.query(options, function(e) {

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
    

      printTable(base + 'print/build_opcr?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/build_opcr?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        BuildOpcr.remove({ id: data.id }, function(e) {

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

app.controller('BuildOpcrAddController', function($scope, BuildOpcr, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    BuildOpcr : {

      date : $scope.today

    },

    BuildOpcrStrategy: [],

    BuildOpcrRecord : [],

    BuildOpcrSupport: [],

  };

  Select.get({code: 'build-opcr-code'}, function(e) {

    $scope.data.BuildOpcr.code = e.data;

  });

  $scope.searchHead = function(options) {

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

  $scope.selectedHead = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataHead = function(id) {

    $scope.data.BuildOpcr.head_agency_id = $scope.employee.id;

    $scope.data.BuildOpcr.head_agency = $scope.employee.name;

  }

  $scope.searchDept = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee1-modal").modal('show');

    });

  }

  $scope.selectedDept = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataDept = function(id) {

    $scope.data.BuildOpcr.dept_head_id = $scope.employee.id;

    $scope.data.BuildOpcr.dept_head = $scope.employee.name;

  }


  // add strategy

  $scope.addStrategy = function() {

    $('#strategy-form').validationEngine('attach');
    
    $scope.strategy = {};

    $('#add-strategy-modal').modal('show');

  }
  
  $scope.saveStrategy = function(data) {

    valid = $("#strategy-form").validationEngine('validate');

    if(valid){

      $scope.data.BuildOpcrStrategy.push(data);
      
      $('#add-strategy-modal').modal('hide');

    }

  }

  $scope.editStrategy = function(index,data) {

    $('#edit-strategy-form').validationEngine('attach');
    
    data.index = index;

    $scope.strategy = {

      index : index,

      strategy : data.strategy

    };

    $('#edit-strategy-modal').modal('show');

  }
  
  $scope.updateStrategy = function(data) {

    valid = $("#edit-strategy-form").validationEngine('validate');

    if(valid){

      $scope.data.BuildOpcrStrategy[data.index] = data;

      $('#edit-strategy-modal').modal('hide');

    }

  }
  
  $scope.removeStrategy = function(index) {

    $scope.data.BuildOpcrStrategy.splice(index,1);

  }

  $scope.addRecord = function() {

    $('#record-form').validationEngine('attach');
    
    $scope.record = {};

    $scope.data.BuildOpcrSub = [];

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record-form").validationEngine('validate');

    if(valid){

      $scope.data.BuildOpcrRecord.push(data); 
      
      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');
    
    data.index = index;

    $scope.record = {

      index : index,

      mfo   : data.mfo,

      target   : data.target,

      alloted_budget   : data.alloted_budget,

      division   : data.division,

    };

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data) {

    valid = $("#edit-record-form").validationEngine('validate');

    if(valid){

      $scope.data.BuildOpcrRecord[data.index] = data;

      $('#edit-record-modal').modal('hide');

    }

  }
  
  $scope.removeRecord = function(index) {

    $scope.data.BuildOpcrRecord.splice(index,1);

  }

  //support functions

  $scope.addSupport = function() {

    $('#support-form').validationEngine('attach');
    
    $scope.support = {};

    $('#add-support-modal').modal('show');

  }
  
  $scope.saveSupport = function(data) {

    valid = $("#support-form").validationEngine('validate');

    if(valid){

      $scope.data.BuildOpcrSupport.push(data); 
      
      $('#add-support-modal').modal('hide');

    }

  }

  $scope.editSupport = function(index,data) {

    $('#edit-support-form').validationEngine('attach');

    data.index = index;

    $scope.support = {

      index : index,

      mfo   : data.mfo,

      target   : data.target,

      alloted_budget   : data.alloted_budget,

      division   : data.division,

    };

    $('#edit-support-modal').modal('show');

  }
  
  $scope.updateSupport = function(data, sub) {

    valid = $("#edit-support-form").validationEngine('validate');

    if(valid){

      $scope.data.BuildOpcrSupport[data.index] = data;

      $('#edit-support-modal').modal('hide');

    }

  }
  
  $scope.removeSupport = function(index) {

    $scope.data.BuildOpcrSupport.splice(index,1);

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({code: 'build-opcr-code'}, function(e) {

        $scope.data.BuildOpcr.code = e.data;

        $('#save').attr('disabled', true);

        BuildOpcr.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/build-opcr';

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

app.controller('BuildOpcrViewController', function($scope, BuildOpcr, $routeParams) {

  $scope.data = {};

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    BuildOpcr.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.print = function(){

    printTable(base + 'print/print_build_opcr/' + $scope.id);

  }

  $scope.load();

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        BuildOpcr.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/BuildOpcr";

          }

        });

      }

    });

  } 

});

app.controller('BuildOpcrEditController', function($scope, BuildOpcr, $routeParams, Select) {
  
  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    BuildOpcr : {

      date : $scope.today

    },

    BuildOpcrStrategy: [],

    BuildOpcrRecord : [],

    BuildOpcrSupport: [],

  };
  // load 

  $scope.load = function() {

    BuildOpcr.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.searchHead = function(options) {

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

  $scope.selectedHead = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataHead = function(id) {

    $scope.data.BuildOpcr.head_agency_id = $scope.employee.id;

    $scope.data.BuildOpcr.head_agency = $scope.employee.name;

  }

  $scope.searchDept = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee1-modal").modal('show');

    });

  }

  $scope.selectedDept = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataDept = function(id) {

    $scope.data.BuildOpcr.dept_head_id = $scope.employee.id;

    $scope.data.BuildOpcr.dept_head = $scope.employee.name;

  }


  // add strategy

  $scope.addStrategy = function() {

    $('#strategy-form').validationEngine('attach');
    
    $scope.strategy = {};

    $('#add-strategy-modal').modal('show');

  }
  
  $scope.saveStrategy = function(data) {

    valid = $("#strategy-form").validationEngine('validate');

    if(valid){

      $scope.data.BuildOpcrStrategy.push(data);
      
      $('#add-strategy-modal').modal('hide');

    }

  }

  $scope.editStrategy = function(index,data) {

    $('#edit-strategy-form').validationEngine('attach');
    
    data.index = index;

    $scope.strategy = {

      index : index,

      strategy : data.strategy

    };

    $('#edit-strategy-modal').modal('show');

  }
  
  $scope.updateStrategy = function(data) {

    valid = $("#edit-strategy-form").validationEngine('validate');

    if(valid){

      $scope.data.BuildOpcrStrategy[data.index] = data;

      $('#edit-strategy-modal').modal('hide');

    }

  }
  
  $scope.removeStrategy = function(index) {

    $scope.data.BuildOpcrStrategy.splice(index,1);

  }

  $scope.addRecord = function() {

    $('#record-form').validationEngine('attach');
    
    $scope.record = {};

    $scope.data.BuildOpcrSub = [];

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record-form").validationEngine('validate');

    if(valid){

      $scope.data.BuildOpcrRecord.push(data); 
      
      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');
    
    data.index = index;

    $scope.record = {

      index : index,

      mfo   : data.mfo,

      target   : data.target,

      alloted_budget   : data.alloted_budget,

      division   : data.division,

    };

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data) {

    valid = $("#edit-record-form").validationEngine('validate');

    if(valid){

      $scope.data.BuildOpcrRecord[data.index] = data;

      $('#edit-record-modal').modal('hide');

    }

  }
  
  $scope.removeRecord = function(index) {

    $scope.data.BuildOpcrRecord.splice(index,1);

  }

  //support functions

  $scope.addSupport = function() {

    $('#support-form').validationEngine('attach');
    
    $scope.support = {};

    $('#add-support-modal').modal('show');

  }
  
  $scope.saveSupport = function(data) {

    valid = $("#support-form").validationEngine('validate');

    if(valid){

      $scope.data.BuildOpcrSupport.push(data); 
      
      $('#add-support-modal').modal('hide');

    }

  }

  $scope.editSupport = function(index,data) {

    $('#edit-support-form').validationEngine('attach');

    data.index = index;

    $scope.support = {

      index : index,

      mfo   : data.mfo,

      target   : data.target,

      alloted_budget   : data.alloted_budget,

      division   : data.division,

    };

    $('#edit-support-modal').modal('show');

  }
  
  $scope.updateSupport = function(data, sub) {

    valid = $("#edit-support-form").validationEngine('validate');

    if(valid){

      $scope.data.BuildOpcrSupport[data.index] = data;

      $('#edit-support-modal').modal('hide');

    }

  }
  
  $scope.removeSupport = function(index) {

    $scope.data.BuildOpcrSupport.splice(index,1);

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      BuildOpcr.update({ id : $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/build-opcr';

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
