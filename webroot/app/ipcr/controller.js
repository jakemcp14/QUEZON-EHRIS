app.controller('IpcrController', function($scope, Ipcr) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['per_employee'] = 1;

    Ipcr.query(options, function(e) {

      if (e.ok) {

        $scope.ipcrs = e.data;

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
    

      printTable(base + 'print/generation_ipcr?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/generation_ipcr?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        Ipcr.remove({ id: data.id }, function(e) {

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

app.controller('IpcrAddController', function($scope, Ipcr,Employee, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Ipcr : {

      date : $scope.today

    },

    IpcrRecord : [],

    IpcrRecordSub : [],

    IpcrSupport: [],

    IpcrSupportSub : [],

  };

  Select.get({ code: 'offices' },function(e){

    $scope.office = e.data;

  });

  $(document.body).on("keydown", this, function (event) { 

    if (event.keyCode == 116) { // F5 key 

      $scope.data = {

        Ipcr : {

          date : $scope.today

        },

        IpcrRecord : [],

        IpcrRecordSub : [],

        IpcrSupport: [],

        IpcrSupportSub : [],

      };

    }

  });

  $(document).ready(function() {

    $scope.data.Ipcr = localStorage.getItem('Ipcr') !== null ? JSON.parse(localStorage.getItem('Ipcr')) : {};

    $scope.data.IpcrRecord = localStorage.getItem('IpcrRecord') !== null ? JSON.parse(localStorage.getItem('IpcrRecord')) : [];

    $scope.data.IpcrRecordSub = localStorage.getItem('IpcrRecordSub') !== null ? JSON.parse(localStorage.getItem('IpcrRecordSub')) : [];

    $scope.data.IpcrSupport = localStorage.getItem('IpcrSupport') !== null ? JSON.parse(localStorage.getItem('IpcrSupport')) : [];

    $scope.data.IpcrSupportSub = localStorage.getItem('IpcrSupportSub') !== null ? JSON.parse(localStorage.getItem('IpcrSupportSub')) : [];

  });

  $(window).on('beforeunload',function() {

    localStorage.setItem("Ipcr",JSON.stringify($scope.data.Ipcr));

    localStorage.setItem("IpcrRecord",JSON.stringify($scope.data.IpcrRecord));

    localStorage.setItem("IpcrRecordSub",JSON.stringify($scope.data.IpcrRecordSub));

    localStorage.setItem("IpcrSupport",JSON.stringify($scope.data.IpcrSupport));

    localStorage.setItem("IpcrSupportSub",JSON.stringify($scope.data.IpcrSupportSub));

  });

  $scope.getOffice = function(id){

    if($scope.office.length > 0){

      $.each($scope.office,function(i,val){

        if(id == val.id){

          $scope.data.Ipcr.office_name = val.value;

        }

      });

    }

  }

  Select.get({code: 'competencies'}, function(e) {

    $scope.competencies = e.data;

  });

  $scope.getCompetency = function(id){

    if($scope.competencies.length > 0){

      $.each($scope.competencies, function(i,val){

        if(id == val.id){

          $scope.data.Ipcr.competency_name = val.competency;

        }

      });

    }

  }

  Select.get({code: 'ipcr-code'}, function(e) {

    $scope.data.Ipcr.code = e.data;

    Employee.get({ id: e.employeeId }, function(response) {

      $scope.data.Ipcr.employee_name = response.data.Employee.firstName + ' ' + response.data.Employee.lastName;

      $scope.data.Ipcr.employeeNumber = response.data.Employee.employeeNumber;

      $scope.data.Ipcr.office_id = response.data.Employee.officeId;

      $scope.data.Ipcr.office_name = response.data.PlantillaOffice.name; 

    });

  });

  //core functions

  $scope.addRecord = function() {

    $('#record-form').validationEngine('attach');
    
    $scope.record = {};

    $scope.data.IpcrRecordSub = [];

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record-form").validationEngine('validate');

    if(valid){

      if($scope.data.IpcrRecordSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.IpcrRecord.push({

          strategy       : data.strategy,

          IpcrRecordSub  : $scope.data.IpcrRecordSub

        }); 
        
        $('#add-record-modal').modal('hide');

      }

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');

    $scope.record = {

      index     : index,

      strategy  : data.strategy,

    };

    $scope.data.IpcrRecordSub = data.IpcrRecordSub;

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data, sub) {

    valid = $("#edit-record-form").validationEngine('validate');

    if(valid){

      if($scope.data.IpcrRecordSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.IpcrRecord[data.index] = {

          strategy       : data.strategy,

          IpcrRecordSub  : $scope.data.IpcrRecordSub

        }; 

        $('#edit-record-modal').modal('hide');

      }

    }

  }
  
  $scope.removeRecord = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {
    
      $scope.data.IpcrRecord.splice(index,1);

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

      $scope.data.IpcrRecordSub.push(data);
      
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

      $scope.data.IpcrRecordSub[data.index] = data;

      $('#edit-subs-modal').modal('hide');

    }

  }
  
  $scope.removeSubs = function(index) {

    $scope.data.IpcrRecordSub.splice(index,1);

  }

  //end subs

  //support functions

  $scope.addSupport = function() {

    $('#support-form').validationEngine('attach');
    
    $scope.support = {};

    $scope.data.IpcrSupportSub = [];

    $('#add-support-modal').modal('show');

  }
  
  $scope.saveSupport = function(data) {

    valid = $("#support-form").validationEngine('validate');

    if(valid){

      if($scope.data.IpcrSupportSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.IpcrSupport.push({

          strategy      : data.strategy,

          IpcrSupportSub  : $scope.data.IpcrSupportSub

        }); 
        
        $('#add-support-modal').modal('hide');

      }

    }

  }

  $scope.editSupport = function(index,data) {

    $('#edit-support-form').validationEngine('attach');

    $scope.support = {

      index      : index,

      strategy   : data.strategy

    };

    $scope.data.IpcrSupportSub = data.IpcrSupportSub;

    $('#edit-support-modal').modal('show');

  }
  
  $scope.updateSupport = function(data, sub) {

    valid = $("#edit-record-form").validationEngine('validate');

    if(valid){

      if($scope.data.IpcrSupportSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.IpcrSupport[data.index] = {

          strategy        : data.strategy,

          IpcrSupportSub  : $scope.data.IpcrSupportSub

        }; 

        $('#edit-support-modal').modal('hide');

      }

    }

  }
  
  $scope.removeSupport = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.IpcrSupport.splice(index,1);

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

      $scope.data.IpcrSupportSub.push(data);
      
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

      $scope.data.IpcrSupportSub[data.index] = data;

      $('#edit-supportSubs-modal').modal('hide');

    }

  }
  
  $scope.removeSupportSubs = function(index) {

    $scope.data.IpcrSupportSub.splice(index,1);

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

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({code: 'ipcr-code'}, function(e) {

        $scope.data.Ipcr.code = e.data;

        $('#save').attr('disabled', true);

        Ipcr.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            localStorage.setItem("Ipcr",JSON.stringify({}));

            localStorage.setItem("IpcrRecord",JSON.stringify({}));

            localStorage.setItem("IpcrRecordSub",JSON.stringify({}));

            localStorage.setItem("IpcrSupport",JSON.stringify({}));

            localStorage.setItem("IpcrSupportSub",JSON.stringify({}));

            window.location = '#/ipcr';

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

app.controller('IpcrViewController', function($scope, Ipcr, $routeParams) {

  $scope.data = {};

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    Ipcr.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        Ipcr.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/ipcr";

          }

        });

      }

    });

  } 

  $scope.print = function(){

    printTable(base + 'print/print_ipcr/' + $scope.id);

  }

});

app.controller('IpcrEditController', function($scope, Ipcr,Employee, $routeParams, Select) {
  
  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Ipcr : {

      date : $scope.today

    },

    IpcrRecord : [],

    IpcrRecordSub : [],

    IpcrSupport: [],

    IpcrSupportSub : [],

  };

  Select.get({ code: 'offices' },function(e){

    $scope.office = e.data;

  });

  // load 

  $scope.load = function() {

    Ipcr.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.getOffice = function(id){

    if($scope.office.length > 0){

      $.each($scope.office,function(i,val){

        if(id == val.id){

          $scope.data.Ipcr.office_name = val.value;

        }

      });

    }

  }

  Select.get({code: 'competencies'}, function(e) {

    $scope.competencies = e.data;

  });

  $scope.getCompetency = function(id){

    if($scope.competencies.length > 0){

      $.each($scope.competencies, function(i,val){

        if(id == val.id){

          $scope.data.Ipcr.competency_name = val.competency;

        }

      });

    }

  }

  //core functions

  $scope.addRecord = function() {

    $('#record-form').validationEngine('attach');
    
    $scope.record = {};

    $scope.data.IpcrRecordSub = [];

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record-form").validationEngine('validate');

    if(valid){

      if($scope.data.IpcrRecordSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.IpcrRecord.push({

          strategy       : data.strategy,

          IpcrRecordSub  : $scope.data.IpcrRecordSub

        }); 
        
        $('#add-record-modal').modal('hide');

      }

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');

    $scope.record = {

      index     : index,

      strategy  : data.strategy,

    };

    $scope.data.IpcrRecordSub = data.IpcrRecordSub;

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data, sub) {

    valid = $("#edit-record-form").validationEngine('validate');

    if(valid){

      if($scope.data.IpcrRecordSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.IpcrRecord[data.index] = {

          strategy       : data.strategy,

          IpcrRecordSub  : $scope.data.IpcrRecordSub

        }; 

        $('#edit-record-modal').modal('hide');

      }

    }

  }
  
  $scope.removeRecord = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {
    
      $scope.data.IpcrRecord.splice(index,1);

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

      $scope.data.IpcrRecordSub.push(data);
      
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

      $scope.data.IpcrRecordSub[data.index] = data;

      $('#edit-subs-modal').modal('hide');

    }

  }
  
  $scope.removeSubs = function(index) {

    $scope.data.IpcrRecordSub.splice(index,1);

  }

  //end subs

  //support functions

  $scope.addSupport = function() {

    $('#support-form').validationEngine('attach');
    
    $scope.support = {};

    $scope.data.IpcrSupportSub = [];

    $('#add-support-modal').modal('show');

  }
  
  $scope.saveSupport = function(data) {

    valid = $("#support-form").validationEngine('validate');

    if(valid){

      if($scope.data.IpcrSupportSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.IpcrSupport.push({

          strategy        : data.strategy,

          IpcrSupportSub  : $scope.data.IpcrSupportSub

        }); 
        
        $('#add-support-modal').modal('hide');

      }

    }

  }

  $scope.editSupport = function(index,data) {

    $('#edit-support-form').validationEngine('attach');

    $scope.support = {

      index     : index,

      strategy  : data.strategy

    };

    $scope.data.IpcrSupportSub = data.IpcrSupportSub;

    $('#edit-support-modal').modal('show');

  }
  
  $scope.updateSupport = function(data, sub) {

    valid = $("#edit-record-form").validationEngine('validate');

    if(valid){

      if($scope.data.IpcrSupportSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.IpcrSupport[data.index] = {

          strategy        : data.strategy,

          IpcrSupportSub  : $scope.data.IpcrSupportSub

        }; 

        $('#edit-support-modal').modal('hide');

      }

    }

  }
  
  $scope.removeSupport = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.IpcrSupport.splice(index,1);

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

      $scope.data.IpcrSupportSub.push(data);
      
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

      $scope.data.IpcrSupportSub[data.index] = data;

      $('#edit-supportSubs-modal').modal('hide');

    }

  }
  
  $scope.removeSupportSubs = function(index) {

    $scope.data.IpcrSupportSub.splice(index,1);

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

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      Ipcr.update({ id : $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/ipcr';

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





app.controller('AdminIpcrController', function($scope, Ipcr) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Ipcr.query(options, function(e) {

      if (e.ok) {

        $scope.ipcrs = e.data;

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
    

      printTable(base + 'print/generation_ipcr?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/generation_ipcr?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        Ipcr.remove({ id: data.id }, function(e) {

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

app.controller('AdminIpcrAddController', function($scope, Ipcr,Employee, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Ipcr : {

      date : $scope.today

    },

    IpcrRecord : [],

    IpcrRecordSub : [],

    IpcrSupport: [],

    IpcrSupportSub : [],

  };

  Select.get({code: 'ipcr-code'}, function(e) {

    $scope.data.Ipcr.code = e.data;

  });

  Select.get({ code: 'offices' },function(e){

    $scope.office = e.data;

  });

  $(document.body).on("keydown", this, function (event) { 

    if (event.keyCode == 116) { // F5 key 

      $scope.data = {

        Ipcr : {

          date : $scope.today

        },

        IpcrRecord : [],

        IpcrRecordSub : [],

        IpcrSupport: [],

        IpcrSupportSub : [],

      };

    }

  });

  $(document).ready(function() {

    $scope.data.Ipcr = localStorage.getItem('Ipcr') !== null ? JSON.parse(localStorage.getItem('Ipcr')) : {};

    $scope.data.IpcrRecord = localStorage.getItem('IpcrRecord') !== null ? JSON.parse(localStorage.getItem('IpcrRecord')) : [];

    $scope.data.IpcrRecordSub = localStorage.getItem('IpcrRecordSub') !== null ? JSON.parse(localStorage.getItem('IpcrRecordSub')) : [];

    $scope.data.IpcrSupport = localStorage.getItem('IpcrSupport') !== null ? JSON.parse(localStorage.getItem('IpcrSupport')) : [];

    $scope.data.IpcrSupportSub = localStorage.getItem('IpcrSupportSub') !== null ? JSON.parse(localStorage.getItem('IpcrSupportSub')) : [];

  });

  $(window).on('beforeunload',function() {

    localStorage.setItem("Ipcr",JSON.stringify($scope.data.Ipcr));

    localStorage.setItem("IpcrRecord",JSON.stringify($scope.data.IpcrRecord));

    localStorage.setItem("IpcrRecordSub",JSON.stringify($scope.data.IpcrRecordSub));

    localStorage.setItem("IpcrSupport",JSON.stringify($scope.data.IpcrSupport));

    localStorage.setItem("IpcrSupportSub",JSON.stringify($scope.data.IpcrSupportSub));

  });

  $scope.getOffice = function(id){

    if($scope.office.length > 0){

      $.each($scope.office,function(i,val){

        if(id == val.id){

          $scope.data.Ipcr.office_name = val.value;

        }

      });

    }

  }

  Select.get({code: 'competencies'}, function(e) {

    $scope.competencies = e.data;

  });

  $scope.getCompetency = function(id){

    if($scope.competencies.length > 0){

      $.each($scope.competencies, function(i,val){

        if(id == val.id){

          $scope.data.Ipcr.competency_name = val.competency;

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

    $scope.data.Ipcr.employee_id = $scope.employee.id;

    $scope.data.Ipcr.employee_name = $scope.employee.name;

    $scope.data.Ipcr.employeeNumber = $scope.employee.code;

  }

  //core functions

  $scope.addRecord = function() {

    $('#record-form').validationEngine('attach');
    
    $scope.record = {};

    $scope.data.IpcrRecordSub = [];

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record-form").validationEngine('validate');

    if(valid){

      if($scope.data.IpcrRecordSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.IpcrRecord.push({

          strategy       : data.strategy,

          IpcrRecordSub  : $scope.data.IpcrRecordSub

        }); 
        
        $('#add-record-modal').modal('hide');

      }

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');

    $scope.record = {

      index     : index,

      strategy  : data.strategy,

    };

    $scope.data.IpcrRecordSub = data.IpcrRecordSub;

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data, sub) {

    valid = $("#edit-record-form").validationEngine('validate');

    if(valid){

      if($scope.data.IpcrRecordSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.IpcrRecord[data.index] = {

          strategy       : data.strategy,

          IpcrRecordSub  : $scope.data.IpcrRecordSub

        }; 

        $('#edit-record-modal').modal('hide');

      }

    }

  }
  
  $scope.removeRecord = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {
    
      $scope.data.IpcrRecord.splice(index,1);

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

      $scope.data.IpcrRecordSub.push(data);
      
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

      $scope.data.IpcrRecordSub[data.index] = data;

      $('#edit-subs-modal').modal('hide');

    }

  }
  
  $scope.removeSubs = function(index) {

    $scope.data.IpcrRecordSub.splice(index,1);

  }

  //end subs

  //support functions

  $scope.addSupport = function() {

    $('#support-form').validationEngine('attach');
    
    $scope.support = {};

    $scope.data.IpcrSupportSub = [];

    $('#add-support-modal').modal('show');

  }
  
  $scope.saveSupport = function(data) {

    valid = $("#support-form").validationEngine('validate');

    if(valid){

      if($scope.data.IpcrSupportSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.IpcrSupport.push({

          strategy      : data.strategy,

          IpcrSupportSub  : $scope.data.IpcrSupportSub

        }); 
        
        $('#add-support-modal').modal('hide');

      }

    }

  }

  $scope.editSupport = function(index,data) {

    $('#edit-support-form').validationEngine('attach');

    $scope.support = {

      index      : index,

      strategy   : data.strategy

    };

    $scope.data.IpcrSupportSub = data.IpcrSupportSub;

    $('#edit-support-modal').modal('show');

  }
  
  $scope.updateSupport = function(data, sub) {

    valid = $("#edit-record-form").validationEngine('validate');

    if(valid){

      if($scope.data.IpcrSupportSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.IpcrSupport[data.index] = {

          strategy        : data.strategy,

          IpcrSupportSub  : $scope.data.IpcrSupportSub

        }; 

        $('#edit-support-modal').modal('hide');

      }

    }

  }
  
  $scope.removeSupport = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.IpcrSupport.splice(index,1);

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

      $scope.data.IpcrSupportSub.push(data);
      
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

      $scope.data.IpcrSupportSub[data.index] = data;

      $('#edit-supportSubs-modal').modal('hide');

    }

  }
  
  $scope.removeSupportSubs = function(index) {

    $scope.data.IpcrSupportSub.splice(index,1);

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

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({code: 'ipcr-code'}, function(e) {

        $scope.data.Ipcr.code = e.data;

        $('#save').attr('disabled', true);

        Ipcr.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            localStorage.setItem("Ipcr",JSON.stringify({}));

            localStorage.setItem("IpcrRecord",JSON.stringify({}));

            localStorage.setItem("IpcrRecordSub",JSON.stringify({}));

            localStorage.setItem("IpcrSupport",JSON.stringify({}));

            localStorage.setItem("IpcrSupportSub",JSON.stringify({}));

            window.location = '#/admin-ipcr';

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

app.controller('AdminIpcrViewController', function($scope, Ipcr, $routeParams) {

  $scope.data = {};

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    Ipcr.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        Ipcr.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/admin-ipcr";

          }

        });

      }

    });

  } 

  $scope.print = function(){

    printTable(base + 'print/print_ipcr/' + $scope.id);

  }

});

app.controller('AdminIpcrEditController', function($scope, Ipcr,Employee, $routeParams, Select) {
  
  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Ipcr : {

      date : $scope.today

    },

    IpcrRecord : [],

    IpcrRecordSub : [],

    IpcrSupport: [],

    IpcrSupportSub : [],

  };

  Select.get({ code: 'offices' },function(e){

    $scope.office = e.data;

  });

  // load 

  $scope.load = function() {

    Ipcr.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.getOffice = function(id){

    if($scope.office.length > 0){

      $.each($scope.office,function(i,val){

        if(id == val.id){

          $scope.data.Ipcr.office_name = val.value;

        }

      });

    }

  }

  Select.get({code: 'competencies'}, function(e) {

    $scope.competencies = e.data;

  });

  $scope.getCompetency = function(id){

    if($scope.competencies.length > 0){

      $.each($scope.competencies, function(i,val){

        if(id == val.id){

          $scope.data.Ipcr.competency_name = val.competency;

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

    $scope.data.Ipcr.employee_id = $scope.employee.id;

    $scope.data.Ipcr.employee_name = $scope.employee.name;

    $scope.data.Ipcr.employeeNumber = $scope.employee.code;

  }

  //core functions

  $scope.addRecord = function() {

    $('#record-form').validationEngine('attach');
    
    $scope.record = {};

    $scope.data.IpcrRecordSub = [];

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record-form").validationEngine('validate');

    if(valid){

      if($scope.data.IpcrRecordSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.IpcrRecord.push({

          strategy       : data.strategy,

          IpcrRecordSub  : $scope.data.IpcrRecordSub

        }); 
        
        $('#add-record-modal').modal('hide');

      }

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');

    $scope.record = {

      index     : index,

      strategy  : data.strategy,

    };

    $scope.data.IpcrRecordSub = data.IpcrRecordSub;

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data, sub) {

    valid = $("#edit-record-form").validationEngine('validate');

    if(valid){

      if($scope.data.IpcrRecordSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.IpcrRecord[data.index] = {

          strategy       : data.strategy,

          IpcrRecordSub  : $scope.data.IpcrRecordSub

        }; 

        $('#edit-record-modal').modal('hide');

      }

    }

  }
  
  $scope.removeRecord = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {
    
      $scope.data.IpcrRecord.splice(index,1);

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

      $scope.data.IpcrRecordSub.push(data);
      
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

      $scope.data.IpcrRecordSub[data.index] = data;

      $('#edit-subs-modal').modal('hide');

    }

  }
  
  $scope.removeSubs = function(index) {

    $scope.data.IpcrRecordSub.splice(index,1);

  }

  //end subs

  //support functions

  $scope.addSupport = function() {

    $('#support-form').validationEngine('attach');
    
    $scope.support = {};

    $scope.data.IpcrSupportSub = [];

    $('#add-support-modal').modal('show');

  }
  
  $scope.saveSupport = function(data) {

    valid = $("#support-form").validationEngine('validate');

    if(valid){

      if($scope.data.IpcrSupportSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.IpcrSupport.push({

          strategy        : data.strategy,

          IpcrSupportSub  : $scope.data.IpcrSupportSub

        }); 
        
        $('#add-support-modal').modal('hide');

      }

    }

  }

  $scope.editSupport = function(index,data) {

    $('#edit-support-form').validationEngine('attach');

    $scope.support = {

      index     : index,

      strategy  : data.strategy

    };

    $scope.data.IpcrSupportSub = data.IpcrSupportSub;

    $('#edit-support-modal').modal('show');

  }
  
  $scope.updateSupport = function(data, sub) {

    valid = $("#edit-record-form").validationEngine('validate');

    if(valid){

      if($scope.data.IpcrSupportSub.length <= 0){

        $.gritter.add({

          title: 'Warning!',

          text:  'Please fill out all fields.',

        });

      }else{

        $scope.data.IpcrSupport[data.index] = {

          strategy        : data.strategy,

          IpcrSupportSub  : $scope.data.IpcrSupportSub

        }; 

        $('#edit-support-modal').modal('hide');

      }

    }

  }
  
  $scope.removeSupport = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.IpcrSupport.splice(index,1);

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

      $scope.data.IpcrSupportSub.push(data);
      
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

      $scope.data.IpcrSupportSub[data.index] = data;

      $('#edit-supportSubs-modal').modal('hide');

    }

  }
  
  $scope.removeSupportSubs = function(index) {

    $scope.data.IpcrSupportSub.splice(index,1);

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

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      Ipcr.update({ id : $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/admin-ipcr';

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
