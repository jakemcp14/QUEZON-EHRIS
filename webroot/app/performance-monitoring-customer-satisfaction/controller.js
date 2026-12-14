app.controller('PerformanceMonitoringCustomerSatisfactionController', function($scope, PerformanceMonitoringCustomerSatisfaction) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PerformanceMonitoringCustomerSatisfaction.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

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
    

      printTable(base + 'print/customer_satisfaction?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/customer_satisfaction?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.competency +' ?', function(c) {

      if (c) {

        PerformanceMonitoringCustomerSatisfaction.remove({ id: data.id }, function(e) {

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

app.controller('PerformanceMonitoringCustomerSatisfactionAddController', function($scope, PerformanceMonitoringCustomerSatisfaction, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    PerformanceMonitoringCustomerSatisfaction : {

      date_from : $scope.today,

      date_to : $scope.today

    },

    PerformanceMonitoringCustomerSatisfactionBehaviour: []

  };

  $scope.addBehaviour = function() {

    $('#formModal').validationEngine('attach');

    $scope.behaviour = {};

    $('#add-behavior-modal').modal('show');

  }


    //save
  $scope.saveBehaviour = function(adata){
   
    valid = $("#formModal").validationEngine('validate');

    if(valid){

      $scope.data.PerformanceMonitoringCustomerSatisfactionBehaviour.push(adata);

      $('#add-behavior-modal').modal('hide');  

    }

  }

  $scope.editBehaviour = function(index, data){

    $('#editformModal').validationEngine('attach');

    data.index = index;

    $scope.behaviour = data;

    $('#edit-behavior-modal').modal('show');

  }

  //save edit

  $scope.updateBehaviour = function(data, index) {

    valid = $('#editformModal').validationEngine('validate');

    if(valid){

      $scope.data.PerformanceMonitoringCustomerSatisfactionBehaviour[data.index] = data;

      $('#edit-behavior-modal').modal('hide');  

    }

  }

  $scope.removeBehaviour = function(index){

    $scope.data.PerformanceMonitoringCustomerSatisfactionBehaviour.splice(index,1);

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      PerformanceMonitoringCustomerSatisfaction.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/performance-monitoring-customer-satisfaction';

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

app.controller('PerformanceMonitoringCustomerSatisfactionViewController', function($scope, PerformanceMonitoringCustomerSatisfaction, $routeParams) {

  $scope.data = {};

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    PerformanceMonitoringCustomerSatisfaction.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.competency +' ?', function(c) {

      if (c) {

        PerformanceMonitoringCustomerSatisfaction.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/performance-monitoring-customer-satisfaction";

          }

        });

      }

    });

  } 

});

app.controller('PerformanceMonitoringCustomerSatisfactionEditController', function($scope, PerformanceMonitoringCustomerSatisfaction, $routeParams, Select) {
  
  $scope.id = $routeParams.id;

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    PerformanceMonitoringCustomerSatisfaction : {

      date : $scope.today

    },

    PerformanceMonitoringCustomerSatisfactionBehaviour: []

  };

  // load 

  $scope.load = function() {

    PerformanceMonitoringCustomerSatisfaction.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.addBehaviour = function() {

    $('#formModal').validationEngine('attach');

    $scope.behaviour = {};

    $('#add-behavior-modal').modal('show');

  }


    //save
  $scope.saveBehaviour = function(adata){
   
    valid = $("#formModal").validationEngine('validate');

    if(valid){

      $scope.data.PerformanceMonitoringCustomerSatisfactionBehaviour.push(adata);

      $('#add-behavior-modal').modal('hide');  

    }

  }

  $scope.editBehaviour = function(index, data){

    $('#editformModal').validationEngine('attach');

    data.index = index;

    $scope.behaviour = data;

    $('#edit-behavior-modal').modal('show');

  }

  //save edit

  $scope.updateBehaviour = function(data, index) {

    valid = $('#editformModal').validationEngine('validate');

    if(valid){

      $scope.data.PerformanceMonitoringCustomerSatisfactionBehaviour[data.index] = data;

      $('#edit-behavior-modal').modal('hide');  

    }

  }

  $scope.removeBehaviour = function(index){

    $scope.data.PerformanceMonitoringCustomerSatisfactionBehaviour.splice(index,1);

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      PerformanceMonitoringCustomerSatisfaction.update({ id : $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/performance-monitoring-customer-satisfaction';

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
