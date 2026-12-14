app.controller('TrainingEvaluationController', function($scope, TrainingEvaluation, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    TrainingEvaluation.query(options, function(e) {

      if (e.ok) {

        $scope.attendances = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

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
    

      printTable(base + 'print/training_evaluation?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/training_evaluation?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        TrainingEvaluation.remove({ id: data.id }, function(e) {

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

app.controller('TrainingEvaluationAddController', function($scope, TrainingEvaluation,TrainingRecomendation, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    TrainingEvaluation: {

      date : $scope.today

    },

    TrainingEvaluationSub : []

  };
  
  Select.get({ code: 'training-recommendations' }, function(e) {

    $scope.training_recommendations = e.data;

  });

  $(document.body).on("keydown", this, function (event) { 

    if (event.keyCode == 116) { // F5 key 

      $scope.data = {

        TrainingEvaluation: {

          date : $scope.today

        },

        TrainingEvaluationSub : []

      };

    }

  });

  $(document).ready(function() {

    $scope.data.TrainingEvaluation = localStorage.getItem('TrainingEvaluation') !== null ? JSON.parse(localStorage.getItem('TrainingEvaluation')) : {};

    $scope.data.TrainingEvaluationSub = localStorage.getItem('TrainingEvaluationSub') !== null ? JSON.parse(localStorage.getItem('TrainingEvaluationSub')) : [];

  });

  $(window).on('beforeunload',function() {

    localStorage.setItem("TrainingEvaluation",JSON.stringify($scope.data.TrainingEvaluation));

    localStorage.setItem("TrainingEvaluationSub",JSON.stringify($scope.data.TrainingEvaluationSub));

  });

  $scope.getTraining = function(id){

    if(id !== undefined && id !== null && id !== ""){

      TrainingRecomendation.get({ id: id }, function(e) {

        $scope.data.TrainingEvaluation.reference = e.data.TrainingRecomendation.reference;

      });

    }

  }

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

    $scope.data.TrainingEvaluation.employee_id = $scope.employee.id;

    $scope.data.TrainingEvaluation.employeeNumber = $scope.employee.code;

    $scope.data.TrainingEvaluation.employee_name = $scope.employee.name;

  }

  $scope.addRecord = function() {

    $('#add-record-form').validationEngine('attach');

    $scope.record = {};

    $('#add-record-modal').modal('show');

  } 

  $scope.saveRecord = function (data) {

    valid = $("#add-record-form").validationEngine('validate');

    if (valid) {

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.TrainingEvaluationSub.push(data);

      $('#add-record-modal').modal('hide');
      
    }

  }  

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');

    $scope.record = {

      index : index,

      date  : data.date,

      venue : data.venue

    };

    $('#edit-record-modal').modal('show');

  } 

  $scope.updateRecord = function (data) {

    valid = $("#edit-record-form").validationEngine('validate');

    if (valid) {

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.TrainingEvaluationSub[data.index] = data;

      $('#edit-record-modal').modal('hide');
    
    }

  }  

  $scope.removeRecord = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.TrainingEvaluationSub.splice(index,1);

    }

  }      

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      // Select.get({ code: 'training-evaluation-code' }, function(e) {

      //   $scope.data.TrainingEvaluation.reference = e.data;

        $('#save').attr('disabled', true);

        TrainingEvaluation.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/training-evaluation';

          } else {

            $('#save').attr('disabled', false);

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

          }

        });

      // });

    }

  }

});

app.controller('TrainingEvaluationViewController', function($scope, TrainingEvaluation,TrainingRecomendation, $routeParams) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 

  $scope.load = function() {

    TrainingEvaluation.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        TrainingEvaluation.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/training-attendance";

          }

        });

      }

    });

  } 

  $scope.print = function(){

    printTable(base + 'print/print_evaluation/' + $scope.id);

  }

});

app.controller('TrainingEvaluationEditController', function($scope, TrainingEvaluation,TrainingRecomendation, $routeParams, Select) {

  $('#form').validationEngine('attach');

  modalMaxHeight();

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    TrainingEvaluation: {

      date : $scope.today

    },

    TrainingEvaluationSub : []

  };

  Select.get({ code: 'training-recommendations' }, function(e) {

    $scope.training_recommendations = e.data;

  });

  $scope.load = function() {

    TrainingEvaluation.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.getTraining = function(id){

    if(id !== undefined && id !== null && id !== ""){

      TrainingRecomendation.get({ id: id }, function(e) {

        $scope.data.TrainingEvaluation.reference = e.data.TrainingRecomendation.reference;

      });

    }

  }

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

    $scope.data.TrainingEvaluation.employee_id = $scope.employee.id;

    $scope.data.TrainingEvaluation.employeeNumber = $scope.employee.code;

    $scope.data.TrainingEvaluation.employee_name = $scope.employee.name;

  }

  $scope.addRecord = function() {

    $('#add-record-form').validationEngine('attach');

    $scope.record = {};

    $('#add-record-modal').modal('show');

  } 

  $scope.saveRecord = function (data) {

    valid = $("#add-record-form").validationEngine('validate');

    if (valid) {

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.TrainingEvaluationSub.push(data);

      $('#add-record-modal').modal('hide');
      
    }

  }  

  $scope.editRecord = function(index,data) {

    $('#edit-record-form').validationEngine('attach');

    $scope.record = {

      index : index,

      date  : data.date,

      venue : data.venue

    };

    $('#edit-record-modal').modal('show');

  } 

  $scope.updateRecord = function (data) {

    valid = $("#edit-record-form").validationEngine('validate');

    if (valid) {

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.TrainingEvaluationSub[data.index] = data;

      $('#edit-record-modal').modal('hide');
    
    }

  }  

  $scope.removeRecord = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.TrainingEvaluationSub.splice(index,1);

    }

  }      

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      TrainingEvaluation.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/training-evaluation';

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