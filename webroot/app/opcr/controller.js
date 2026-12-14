app.controller('OpcrController', function($scope, Opcr) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Opcr.query(options, function(e) {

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
    

      printTable(base + 'print/generation_opcr?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/generation_opcr?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        Opcr.remove({ id: data.id }, function(e) {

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

app.controller('OpcrAddController', function($scope, Opcr,Employee, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Opcr : {

      date : $scope.today

    },

    OpcrRecord : [],

    OpcrRecordSub : [],

    OpcrSupport: [],

    OpcrSupportSub : [],

    OpcrStrategy : [],

    OpcrStrategySub : [],

  };

  Select.get({code: 'opcr-code'}, function(e) {

    $scope.data.Opcr.code = e.data;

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

        Opcr : {

          date : $scope.today

        },

        OpcrRecord : [],

        OpcrRecordSub : [],

        OpcrSupport: [],

        OpcrSupportSub : [],

        OpcrStrategy : [],

        OpcrStrategySub : [],

      };

    }

  });

  $(document).ready(function() {

    $scope.data.Opcr = localStorage.getItem('Opcr') !== null ? JSON.parse(localStorage.getItem('Opcr')) : {};

    $scope.data.OpcrRecord = localStorage.getItem('OpcrRecord') !== null ? JSON.parse(localStorage.getItem('OpcrRecord')) : [];

    $scope.data.OpcrRecordSub = localStorage.getItem('OpcrRecordSub') !== null ? JSON.parse(localStorage.getItem('OpcrRecordSub')) : [];

    $scope.data.OpcrSupport = localStorage.getItem('OpcrSupport') !== null ? JSON.parse(localStorage.getItem('OpcrSupport')) : [];

    $scope.data.OpcrSupportSub = localStorage.getItem('OpcrSupportSub') !== null ? JSON.parse(localStorage.getItem('OpcrSupportSub')) : [];

    $scope.data.OpcrStrategy = localStorage.getItem('OpcrStrategy') !== null ? JSON.parse(localStorage.getItem('OpcrStrategy')) : [];

    $scope.data.OpcrStrategySub = localStorage.getItem('OpcrStrategySub') !== null ? JSON.parse(localStorage.getItem('OpcrStrategySub')) : [];

  });

  $(window).on('beforeunload',function() {

    localStorage.setItem("Opcr",JSON.stringify($scope.data.Opcr));

    localStorage.setItem("OpcrRecord",JSON.stringify($scope.data.OpcrRecord));

    localStorage.setItem("OpcrRecordSub",JSON.stringify($scope.data.OpcrRecordSub));

    localStorage.setItem("OpcrSupport",JSON.stringify($scope.data.OpcrSupport));

    localStorage.setItem("OpcrSupportSub",JSON.stringify($scope.data.OpcrSupportSub));

    localStorage.setItem("OpcrStrategy",JSON.stringify($scope.data.OpcrStrategy));

    localStorage.setItem("OpcrStrategySub",JSON.stringify($scope.data.OpcrStrategySub));

  });

  $scope.getOffice = function(id){

    if($scope.office.length > 0){

      $.each($scope.office,function(i,val){

        if(id == val.id){

          $scope.data.Opcr.office_name = val.value;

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

    $scope.data.Opcr.employee_id = $scope.employee.id;

    $scope.data.Opcr.employee_name = $scope.employee.name;

    $scope.data.Opcr.employeeNumber = $scope.employee.code;

  }

  //core functions

  $scope.addRecord = function() {

    $('#record-form').validationEngine('attach');
    
    $scope.record = {};

    $scope.data.OpcrRecordSub = [];

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record-form").validationEngine('validate');

    if(valid){

      if($scope.data.OpcrRecordSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.OpcrRecord.push({

          mfo      : data.mfo,

          OpcrRecordSub  : $scope.data.OpcrRecordSub

        }); 
        
        $('#add-record-modal').modal('hide');

      }

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');

    $scope.record = {

      index   : index,

      mfo     : data.mfo,

      OpcrRecordSub : data.OpcrRecordSub

    };

    $scope.data.OpcrRecordSub = data.OpcrRecordSub;

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data, sub) {

    valid = $("#edit-record-form").validationEngine('validate');

    if(valid){

      if($scope.data.OpcrRecordSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.OpcrRecord[data.index] = {

          mfo      : data.mfo,

          OpcrRecordSub  : $scope.data.OpcrRecordSub

        }; 

        $('#edit-record-modal').modal('hide');

      }

    }

  }
  
  $scope.removeRecord = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {
    
      $scope.data.OpcrRecord.splice(index,1);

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

      $scope.data.OpcrRecordSub.push(data);
      
      $('#add-subs-modal').modal('hide');

    }

  }

  $scope.editSubs = function(index,data) {

    $('#edit-subs-form').validationEngine('attach');

    $scope.subs = {

      index          : index,

      target         : data.target,

      alloted_budget : data.alloted_budget,

      division       : data.division,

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

      $scope.data.OpcrRecordSub[data.index] = data;

      $('#edit-subs-modal').modal('hide');

    }

  }
  
  $scope.removeSubs = function(index) {

    $scope.data.OpcrRecordSub.splice(index,1);

  }

  //end subs

  //support functions

  $scope.addSupport = function() {

    $('#support-form').validationEngine('attach');
    
    $scope.support = {};

    $scope.data.OpcrSupportSub = [];

    $('#add-support-modal').modal('show');

  }
  
  $scope.saveSupport = function(data) {

    valid = $("#support-form").validationEngine('validate');

    if(valid){

      if($scope.data.OpcrSupportSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.OpcrSupport.push({

          mfo      : data.mfo,

          OpcrSupportSub  : $scope.data.OpcrSupportSub

        }); 
        
        $('#add-support-modal').modal('hide');

      }

    }

  }

  $scope.editSupport = function(index,data) {

    $('#edit-support-form').validationEngine('attach');

    $scope.support = {

      index   : index,

      mfo     : data.mfo

    };

    $scope.data.OpcrSupportSub = data.OpcrSupportSub;

    $('#edit-support-modal').modal('show');

  }
  
  $scope.updateSupport = function(data, sub) {

    valid = $("#edit-record-form").validationEngine('validate');

    if(valid){

      if($scope.data.OpcrSupportSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.OpcrSupport[data.index] = {

          mfo             : data.mfo,

          OpcrSupportSub  : $scope.data.OpcrSupportSub

        }; 

        $('#edit-support-modal').modal('hide');

      }

    }

  }
  
  $scope.removeSupport = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.OpcrSupport.splice(index,1);

    }

  }

  //end support functions

  //support subs 

  $scope.addSupportSubs = function() {

    $('#supportSubs-form').validationEngine('attach');
    
    $scope.supportSubs = {};

    $('#add-supportSubs-modal').modal('show');

  }
  
  $scope.saveSupportSubs = function(data) {

    valid = $("#supportSubs-form").validationEngine('validate');

    if(valid){

      data.alloted_budget = number_format(data.alloted_budget, 2, '.', '');

      $scope.data.OpcrSupportSub.push(data);
      
      $('#add-supportSubs-modal').modal('hide');

    }

  }

  $scope.editSupportSubs = function(index,data) {

    $('#edit-supportSubs-form').validationEngine('attach');

    $scope.supportSubs = {

      index          : index,

      target         : data.target,

      alloted_budget : data.alloted_budget,

      division       : data.division,

      actual_accomplishment : data.actual_accomplishment,

      q2             : data.q2,

      e2             : data.e2,

      t3             : data.t3,

      a2             : data.a2,

      remarks        : data.remarks,

    };


    $('#edit-supportSubs-modal').modal('show');

  }
  
  $scope.updateSupportSubs = function(data) {

    valid = $("#edit-supportSubs-form").validationEngine('validate');

    if(valid){

      data.alloted_budget = number_format(data.alloted_budget, 2, '.', '');

      $scope.data.OpcrSupportSub[data.index] = data;

      $('#edit-supportSubs-modal').modal('hide');

    }

  }
  
  $scope.removeSupportSubs = function(index) {

    $scope.data.OpcrSupportSub.splice(index,1);

  }

  //end support subs

  $scope.Compute = function(){

    $scope.subs.a2 = (parseFloat($scope.subs.q2) + parseFloat($scope.subs.e2) + parseFloat($scope.subs.t3)) / 3;

    $scope.subs.a2 = $scope.subs.a2.toFixed(2);

  }

  $scope.ComputeSupport = function(){

    $scope.supportSubs.a2 = (parseFloat($scope.supportSubs.q2) + parseFloat($scope.supportSubs.e2) + parseFloat($scope.supportSubs.t3)) / 3;

    $scope.supportSubs.a2 = $scope.supportSubs.a2.toFixed(2);

  }


  //STRATEGY

  $scope.addStrategy = function() {

    $('#strategy-form').validationEngine('attach');
    
    $scope.strategy = {};

    $scope.data.OpcrStrategySub = [];

    $('#add-strategy-modal').modal('show');

  }
  
  $scope.saveStrategy = function(data) {

    valid = $("#strategy-form").validationEngine('validate');

    if(valid){

      if($scope.data.OpcrStrategySub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.OpcrStrategy.push({

          strategy      : data.strategy,

          OpcrStrategySub  : $scope.data.OpcrStrategySub

        }); 
        
        $('#add-strategy-modal').modal('hide');

      }

    }

  }

  $scope.editStrategy = function(index,data) {

    $('#edit-strategy-form').validationEngine('attach');

    $scope.strategy = {

      index   : index,

      strategy     : data.strategy

    };

    $scope.data.OpcrStrategySub = data.OpcrStrategySub;

    $('#edit-strategy-modal').modal('show');

  }
  
  $scope.updateStrategy = function(data, sub) {

    valid = $("#edit-strategy-form").validationEngine('validate');

    if(valid){

      if($scope.data.OpcrStrategySub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.OpcrStrategy[data.index] = {

          strategy      : data.strategy,

          OpcrStrategySub  : $scope.data.OpcrStrategySub

        }; 

        $('#edit-strategy-modal').modal('hide');

      }

    }

  }
  
  $scope.removeStrategy = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {
    
      $scope.data.OpcrStrategy.splice(index,1);

    }

  }

  //subs 

  $scope.addStrategySubs = function() {

    $('#strategy-subs-form').validationEngine('attach');
    
    $scope.subs = {};

    $('#add-strategy-subs-modal').modal('show');

  }
  
  $scope.saveStrategySubs = function(data) {

    valid = $("#strategy-subs-form").validationEngine('validate');

    if(valid){

      $scope.data.OpcrStrategySub.push(data);
      
      $('#add-strategy-subs-modal').modal('hide');

    }

  }

  $scope.editStrategySubs = function(index,data) {

    $('#edit-strategy-subs-form').validationEngine('attach');

    $scope.subs = {

      index          : index,

      strategy_no    : data.strategy_no,

      objective      : data.objective,

    };

    $('#edit-strategy-subs-modal').modal('show');

  }
  
  $scope.updateStrategySubs = function(data) {

    valid = $("#edit-strategy-subs-form").validationEngine('validate');

    if(valid){

      $scope.data.OpcrStrategySub[data.index] = data;

      $('#edit-strategy-subs-modal').modal('hide');

    }

  }
  
  $scope.removeStrategySubs = function(index) {

    $scope.data.OpcrStrategySub.splice(index,1);

  }

  //end subs

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({code: 'opcr-code'}, function(e) {

        $scope.data.Opcr.code = e.data;

        $('#save').attr('disabled', true);

        Opcr.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            localStorage.setItem("Opcr",JSON.stringify({}));

            localStorage.setItem("OpcrRecord",JSON.stringify({}));

            localStorage.setItem("OpcrRecordSub",JSON.stringify({}));

            localStorage.setItem("OpcrSupport",JSON.stringify({}));

            localStorage.setItem("OpcrSupportSub",JSON.stringify({}));

            localStorage.setItem("OpcrStrategy",JSON.stringify({}));

            localStorage.setItem("OpcrStrategySub",JSON.stringify({}));

            window.location = '#/opcr';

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

app.controller('OpcrViewController', function($scope, Opcr, $routeParams) {

  $scope.data = {};

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    Opcr.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.print = function(){

    printTable(base + 'print/print_opcr/' + $scope.id);

  }

  $scope.load();

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        Opcr.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/opcr";

          }

        });

      }

    });

  } 

});

app.controller('OpcrEditController', function($scope, Opcr,Employee, $routeParams, Select) {
  
  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Opcr : {

      date : $scope.today

    },

    OpcrRecord : [],

    OpcrRecordSub  : [],

    OpcrSupport: [],

    OpcrSupportSub : [],

    OpcrStrategy : [],

    OpcrStrategySub : [],

  };

  Select.get({ code: 'offices' },function(e){

    $scope.office = e.data;

  });

  // load 

  $scope.load = function() {

    Opcr.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.getOffice = function(id){

    if($scope.office.length > 0){

      $.each($scope.office,function(i,val){

        if(id == val.id){

          $scope.data.Opcr.office_name = val.value;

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

    $scope.data.Opcr.employee_id = $scope.employee.id;

    $scope.data.Opcr.employee_name = $scope.employee.name;

    $scope.data.Opcr.employeeNumber = $scope.employee.code;

  }

  //core functions

  $scope.addRecord = function() {

    $('#record-form').validationEngine('attach');
    
    $scope.record = {};

    $scope.data.OpcrRecordSub = [];

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record-form").validationEngine('validate');

    if(valid){

      if($scope.data.OpcrRecordSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.OpcrRecord.push({

          mfo      : data.mfo,

          OpcrRecordSub  : $scope.data.OpcrRecordSub

        }); 
        
        $('#add-record-modal').modal('hide');

      }

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');

    $scope.record = {

      index   : index,

      mfo     : data.mfo,

      OpcrRecordSub : data.OpcrRecordSub

    };

    $scope.data.OpcrRecordSub = data.OpcrRecordSub;

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data, sub) {

    valid = $("#edit-record-form").validationEngine('validate');

    if(valid){

      if($scope.data.OpcrRecordSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.OpcrRecord[data.index] = {

          mfo      : data.mfo,

          OpcrRecordSub  : $scope.data.OpcrRecordSub

        }; 

        $('#edit-record-modal').modal('hide');

      }

    }

  }
  
  $scope.removeRecord = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {
    
      $scope.data.OpcrRecord.splice(index,1);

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

      $scope.data.OpcrRecordSub.push(data);
      
      $('#add-subs-modal').modal('hide');

    }

  }

  $scope.editSubs = function(index,data) {

    $('#edit-subs-form').validationEngine('attach');

    $scope.subs = {

      index          : index,

      target         : data.target,

      alloted_budget : data.alloted_budget,

      division       : data.division,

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

      $scope.data.OpcrRecordSub[data.index] = data;

      $('#edit-subs-modal').modal('hide');

    }

  }
  
  $scope.removeSubs = function(index) {

    $scope.data.OpcrRecordSub.splice(index,1);

  }

  //end subs

  //support functions

  $scope.addSupport = function() {

    $('#support-form').validationEngine('attach');
    
    $scope.support = {};

    $scope.data.OpcrSupportSub = [];

    $('#add-support-modal').modal('show');

  }
  
  $scope.saveSupport = function(data) {

    valid = $("#support-form").validationEngine('validate');

    if(valid){

      if($scope.data.OpcrSupportSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.OpcrSupport.push({

          mfo      : data.mfo,

          OpcrSupportSub  : $scope.data.OpcrSupportSub

        }); 
        
        $('#add-support-modal').modal('hide');

      }

    }

  }

  $scope.editSupport = function(index,data) {

    $('#edit-support-form').validationEngine('attach');

    $scope.support = {

      index   : index,

      mfo     : data.mfo

    };

    $scope.data.OpcrSupportSub = data.OpcrSupportSub;

    $('#edit-support-modal').modal('show');

  }
  
  $scope.updateSupport = function(data, sub) {

    valid = $("#edit-record-form").validationEngine('validate');

    if(valid){

      if($scope.data.OpcrSupportSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.OpcrSupport[data.index] = {

          mfo             : data.mfo,

          OpcrSupportSub  : $scope.data.OpcrSupportSub

        }; 

        $('#edit-support-modal').modal('hide');

      }

    }

  }
  
  $scope.removeSupport = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.OpcrSupport.splice(index,1);

    }

  }

  //end support functions

  //support subs 

  $scope.addSupportSubs = function() {

    $('#supportSubs-form').validationEngine('attach');
    
    $scope.supportSubs = {};

    $('#add-supportSubs-modal').modal('show');

  }
  
  $scope.saveSupportSubs = function(data) {

    valid = $("#supportSubs-form").validationEngine('validate');

    if(valid){

      data.alloted_budget = number_format(data.alloted_budget, 2, '.', '');

      $scope.data.OpcrSupportSub.push(data);
      
      $('#add-supportSubs-modal').modal('hide');

    }

  }

  $scope.editSupportSubs = function(index,data) {

    $('#edit-supportSubs-form').validationEngine('attach');

    $scope.supportSubs = {

      index          : index,

      target         : data.target,

      alloted_budget : data.alloted_budget,

      division       : data.division,

      actual_accomplishment : data.actual_accomplishment,

      q2             : data.q2,

      e2             : data.e2,

      t3             : data.t3,

      a2             : data.a2,

      remarks        : data.remarks,

    };


    $('#edit-supportSubs-modal').modal('show');

  }
  
  $scope.updateSupportSubs = function(data) {

    valid = $("#edit-supportSubs-form").validationEngine('validate');

    if(valid){

      data.alloted_budget = number_format(data.alloted_budget, 2, '.', '');

      $scope.data.OpcrSupportSub[data.index] = data;

      $('#edit-supportSubs-modal').modal('hide');

    }

  }
  
  $scope.removeSupportSubs = function(index) {

    $scope.data.OpcrSupportSub.splice(index,1);

  }

  //end support subs

  //STRATEGY

  $scope.addStrategy = function() {

    $('#strategy-form').validationEngine('attach');
    
    $scope.strategy = {};

    $scope.data.OpcrStrategySub = [];

    $('#add-strategy-modal').modal('show');

  }
  
  $scope.saveStrategy = function(data) {

    valid = $("#strategy-form").validationEngine('validate');

    if(valid){

      if($scope.data.OpcrStrategySub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.OpcrStrategy.push({

          strategy      : data.strategy,

          OpcrStrategySub  : $scope.data.OpcrStrategySub

        }); 
        
        $('#add-strategy-modal').modal('hide');

      }

    }

  }

  $scope.editStrategy = function(index,data) {

    $('#edit-strategy-form').validationEngine('attach');

    $scope.strategy = {

      index   : index,

      strategy     : data.strategy

    };

    $scope.data.OpcrStrategySub = data.OpcrStrategySub;

    $('#edit-strategy-modal').modal('show');

  }
  
  $scope.updateStrategy = function(data, sub) {

    valid = $("#edit-strategy-form").validationEngine('validate');

    if(valid){

      if($scope.data.OpcrStrategySub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.OpcrStrategy[data.index] = {

          strategy      : data.strategy,

          OpcrStrategySub  : $scope.data.OpcrStrategySub

        }; 

        $('#edit-strategy-modal').modal('hide');

      }

    }

  }
  
  $scope.removeStrategy = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {
    
      $scope.data.OpcrStrategy.splice(index,1);

    }

  }

  //subs 

  $scope.addStrategySubs = function() {

    $('#strategy-subs-form').validationEngine('attach');
    
    $scope.subs = {};

    $('#add-strategy-subs-modal').modal('show');

  }
  
  $scope.saveStrategySubs = function(data) {

    valid = $("#strategy-subs-form").validationEngine('validate');

    if(valid){

      $scope.data.OpcrStrategySub.push(data);
      
      $('#add-strategy-subs-modal').modal('hide');

    }

  }

  $scope.editStrategySubs = function(index,data) {

    $('#edit-strategy-subs-form').validationEngine('attach');

    $scope.subs = {

      index          : index,

      strategy_no    : data.strategy_no,

      objective      : data.objective,

    };

    $('#edit-strategy-subs-modal').modal('show');

  }
  
  $scope.updateStrategySubs = function(data) {

    valid = $("#edit-strategy-subs-form").validationEngine('validate');

    if(valid){

      $scope.data.OpcrStrategySub[data.index] = data;

      $('#edit-strategy-subs-modal').modal('hide');

    }

  }
  
  $scope.removeStrategySubs = function(index) {

    $scope.data.OpcrStrategySub.splice(index,1);

  }

  //end subs
  
  $scope.Compute = function(){

    $scope.subs.a2 = (parseFloat($scope.subs.q2) + parseFloat($scope.subs.e2) + parseFloat($scope.subs.t3)) / 3;

    $scope.subs.a2 = $scope.subs.a2.toFixed(2);

  }

  $scope.ComputeSupport = function(){

    $scope.supportSubs.a2 = (parseFloat($scope.supportSubs.q2) + parseFloat($scope.supportSubs.e2) + parseFloat($scope.supportSubs.t3)) / 3;

    $scope.supportSubs.a2 = $scope.supportSubs.a2.toFixed(2);

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      Opcr.update({ id : $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/opcr';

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
