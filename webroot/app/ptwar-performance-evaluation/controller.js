app.controller('PtwarPerformanceEvaluationController', function($scope, PtwarPerformanceEvaluation) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PtwarPerformanceEvaluation.query(options, function(e) {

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
    

      printTable(base + 'print/generation_PtwarPerformanceEvaluation?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/generation_PtwarPerformanceEvaluation?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        PtwarPerformanceEvaluation.remove({ id: data.id }, function(e) {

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

app.controller('PtwarPerformanceEvaluationAddController', function($scope, PtwarPerformanceEvaluation,PtwarKrasKpi,Employee, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    PtwarPerformanceEvaluation : {

      date : $scope.today

    },

    PtwarPerformanceEvaluationRecord : [],

    PtwarPerformanceEvaluationJob : []

  };

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  Select.get({ code: 'ptwar-data' },function(e) {

    $scope.ptwars = e.data;

  });

  // Select.get({ code: 'job-perforamance-data' },function(e) {

  //   $scope.data.PtwarPerformanceEvaluationJob = e.data;

  // });

  Select.get({ code: 'job-perforamance-data' },function(e) {

    $scope.data.PtwarPerformanceEvaluationJob = e.data;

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

    $scope.data.PtwarPerformanceEvaluation.employee_id = $scope.employee.id;

    $scope.data.PtwarPerformanceEvaluation.employee_name = $scope.employee.name;

  }

  $scope.addRecord = function() {

    $('#record-form').validationEngine('attach');
    
    $scope.record = {};

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record-form").validationEngine('validate');

    if(valid){

      $scope.data.PtwarPerformanceEvaluationRecord.push(data); 
      
      $scope.ComputeAll();

      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');

    $scope.record = {

      index : index,

      key_result_id : data.key_result_id,

      key_results : data.key_results,

      weight : data.weight,

      actual : data.actual,

      rating : data.rating,

      score : data.score

    };

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data, sub) {

    valid = $("#edit-record-form").validationEngine('validate');

    if(valid){

      $scope.data.PtwarPerformanceEvaluationRecord[data.index] = data;

      $scope.ComputeAll();

      $('#edit-record-modal').modal('hide');

    }

  }
  
  $scope.removeRecord = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.PtwarPerformanceEvaluationRecord.splice(index,1);

      $scope.ComputeAll();

    }

  }

  $scope.getPtwar = function(id){

    $scope.key_results = [];

    if(id !== undefined && id !== null && id !== ''){

      PtwarKrasKpi.get({ id: id }, function(e) {

        if(e.data.PtwarKrasKpiRecord){

          $.each(e.data.PtwarKrasKpiRecord,function(i,value){

            $scope.key_results.push({

              id          : value.id,

              key_results : value.key_results,

              weight      : value.weight

            });

          });

        }

      });

    }

  }

  $scope.getSubData = function(id){

    if(id !== undefined && id !== null && id !== ''){

      if($scope.key_results){

        $.each($scope.key_results,function(i,value){

          if(value.id == id){

            $scope.record.key_results = value.key_results;

            $scope.record.weight = value.weight;

          }

        });

      }

    }

  }

  $scope.Compute = function(){

    weight = 0;

    if($scope.record.weight){

      weight = parseFloat($scope.record.weight);

    }

    rating = 0;

    if($scope.record.rating){

      rating = parseFloat($scope.record.rating);

    }

    $scope.record.score = (weight / 100) * rating;

    $scope.record.score = $scope.record.score.toFixed(2);

  }

  $scope.ComputeJob = function(){

    rating = 0;

    count = 0;

    if($scope.data.PtwarPerformanceEvaluationJob.length > 0){

      $.each($scope.data.PtwarPerformanceEvaluationJob,function(i,value){

        if(value.rating > 0){

          rating += parseFloat(value.rating);

          count ++;

        }

      });

    }

    $scope.data.PtwarPerformanceEvaluation.tps_job = rating.toFixed(2);

    $scope.data.PtwarPerformanceEvaluation.aps = (rating / count).toFixed(2);

    $scope.data.PtwarPerformanceEvaluation.eps_job = ($scope.data.PtwarPerformanceEvaluation.aps * 0.40).toFixed(2);

  }

  $scope.ComputeAll = function(){

    tps = 0;

    if($scope.data.PtwarPerformanceEvaluationRecord.length > 0){

      $.each($scope.data.PtwarPerformanceEvaluationRecord,function(i,value){

        tps += parseFloat(value.score);

      });

    }

    $scope.data.PtwarPerformanceEvaluation.tps = tps.toFixed(2);

    $scope.data.PtwarPerformanceEvaluation.eps = (tps * 0.60).toFixed(2);

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      PtwarPerformanceEvaluation.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/ptwar-performance-evaluation';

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

app.controller('PtwarPerformanceEvaluationViewController', function($scope, PtwarPerformanceEvaluation, $routeParams) {

  $scope.data = {};

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    PtwarPerformanceEvaluation.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        PtwarPerformanceEvaluation.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/PtwarPerformanceEvaluation";

          }

        });

      }

    });

  } 

  $scope.print = function(){

    printTable(base + 'print/ptwar_pe_view/' + $scope.id);

  }

});

app.controller('PtwarPerformanceEvaluationEditController', function($scope, PtwarPerformanceEvaluation,PtwarKrasKpi,Employee, $routeParams, Select) {
  
  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    PtwarPerformanceEvaluation : {

      date : $scope.today

    },

    PtwarPerformanceEvaluationRecord : []

  };

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  Select.get({ code: 'ptwar-data' },function(e) {

    $scope.ptwars = e.data;

  });

  // load 

  $scope.load = function() {

    PtwarPerformanceEvaluation.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.getPtwar($scope.data.PtwarPerformanceEvaluation.ptwar_id);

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

    $scope.data.PtwarPerformanceEvaluation.employee_id = $scope.employee.id;

    $scope.data.PtwarPerformanceEvaluation.employee_name = $scope.employee.name;

  }

  $scope.addRecord = function() {

    $('#record-form').validationEngine('attach');
    
    $scope.record = {};

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record-form").validationEngine('validate');

    if(valid){

      $scope.data.PtwarPerformanceEvaluationRecord.push(data); 
      
      $scope.ComputeAll();

      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');

    $scope.record = {

      index : index,

      key_result_id : data.key_result_id,

      key_results : data.key_results,

      weight : data.weight,

      actual : data.actual,

      rating : data.rating,

      score : data.score

    };

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data, sub) {

    valid = $("#edit-record-form").validationEngine('validate');

    if(valid){

      $scope.data.PtwarPerformanceEvaluationRecord[data.index] = data;

      $scope.ComputeAll();

      $('#edit-record-modal').modal('hide');

    }

  }
  
  $scope.removeRecord = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.PtwarPerformanceEvaluationRecord.splice(index,1);

      $scope.ComputeAll();

    }

  }

  $scope.getPtwar = function(id){

    $scope.key_results = [];

    if(id !== undefined && id !== null && id !== ''){

      PtwarKrasKpi.get({ id: id }, function(e) {

        if(e.data.PtwarKrasKpiRecord){

          $.each(e.data.PtwarKrasKpiRecord,function(i,value){

            $scope.key_results.push({

              id          : value.id,

              key_results : value.key_results,

              weight      : value.weight

            });

          });

        }

      });

    }

  }

  $scope.getSubData = function(id){

    if(id !== undefined && id !== null && id !== ''){

      if($scope.key_results){

        $.each($scope.key_results,function(i,value){

          if(value.id == id){

            $scope.record.key_results = value.key_results;

            $scope.record.weight = value.weight;

          }

        });

      }

    }

  }

  $scope.Compute = function(){

    weight = 0;

    if($scope.record.weight){

      weight = parseFloat($scope.record.weight);

    }

    rating = 0;

    if($scope.record.rating){

      rating = parseFloat($scope.record.rating);

    }

    $scope.record.score = (weight / 100) * rating;

    $scope.record.score = $scope.record.score.toFixed(2);

  }

  $scope.ComputeJob = function(){

    rating = 0;

    count = 0;

    if($scope.data.PtwarPerformanceEvaluationJob.length > 0){

      $.each($scope.data.PtwarPerformanceEvaluationJob,function(i,value){

        if(value.rating > 0){

          rating += parseFloat(value.rating);

          count ++;

        }

      });

    }

    $scope.data.PtwarPerformanceEvaluation.tps_job = rating.toFixed(2);

    $scope.data.PtwarPerformanceEvaluation.aps = (rating / count).toFixed(2);

    $scope.data.PtwarPerformanceEvaluation.eps_job = ($scope.data.PtwarPerformanceEvaluation.aps * 0.40).toFixed(2);

  }

  $scope.ComputeAll = function(){

    tps = 0;

    if($scope.data.PtwarPerformanceEvaluationRecord.length > 0){

      $.each($scope.data.PtwarPerformanceEvaluationRecord,function(i,value){

        tps += parseFloat(value.score);

      });

    }

    $scope.data.PtwarPerformanceEvaluation.tps = tps.toFixed(2);

    $scope.data.PtwarPerformanceEvaluation.eps = (tps * 0.60).toFixed(2);

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      PtwarPerformanceEvaluation.update({ id : $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/ptwar-performance-evaluation';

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
