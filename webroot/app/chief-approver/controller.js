app.controller('ChiefApproverController', function($scope, ChiefApprover) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    ChiefApprover.query(options, function(e) {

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
    

      printTable(base + 'print/overtimes?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/overtimes?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        ChiefApprover.remove({ id: data.id }, function(e) {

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

app.controller('ChiefApproverAddController', function($scope, ChiefApprover, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'left'

  });

  $scope.data = {

    ChiefApprover : {}

  };

  Select.get({code: 'chief-approver-code'}, function(e) {

    $scope.data.ChiefApprover.code = e.data;

  });

  $scope.searchChief = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.chiefs = e.data.result;

      $scope.chief = {};
      
      // paginator

      $scope.paginatorChief  = e.data.paginator;

      $scope.pagesChief = paginator($scope.paginatorChief, 10);

      $("#searched-chief-modal").modal('show');

    });

  }

  $scope.selectedChief = function(employee) { 

    $scope.chief = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    }; 

  }

  $scope.chiefData = function(id) {

    $scope.data.ChiefApprover.chief_id = $scope.chief.id;

    $scope.data.ChiefApprover.chief_name = $scope.chief.name;

  }

  $scope.searchApprover = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.approvers = e.data.result;

      $scope.approver = {};
      
      // paginator

      $scope.paginatorApprover  = e.data.paginator;

      $scope.pagesApprover = paginator($scope.paginatorApprover, 10);

      $("#searched-approver-modal").modal('show');

    });

  }

  $scope.selectedApprover = function(employee) { 

    $scope.approver = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    }; 

  }

  $scope.approverData = function(id) {

    $scope.data.ChiefApprover.approver_id = $scope.approver.id;

    $scope.data.ChiefApprover.approver_name = $scope.approver.name;

  }

  $scope.searchConfirmee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.confirmees = e.data.result;

      $scope.confirmee = {};
      
      // paginator

      $scope.paginatorConfirmee  = e.data.paginator;

      $scope.pagesConfirmee = paginator($scope.paginatorConfirmee, 10);

      $("#searched-confirmee-modal").modal('show');

    });

  }

  $scope.selectedConfirmee = function(employee) { 

    $scope.confirmee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    }; 

  }

  $scope.confirmeeData = function(id) {

    $scope.data.ChiefApprover.confirmee_id = $scope.confirmee.id;

    $scope.data.ChiefApprover.confirmee_name = $scope.confirmee.name;

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      ChiefApprover.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/chief-approver';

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

app.controller('ChiefApproverEditController', function($scope, ChiefApprover, $routeParams, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'left'

  });

  $scope.data = {

    ChiefApprover : {}

  };

  $scope.load = function() {

    ChiefApprover.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.searchChief = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.chiefs = e.data.result;

      $scope.chief = {};
      
      // paginator

      $scope.paginatorChief  = e.data.paginator;

      $scope.pagesChief = paginator($scope.paginatorChief, 10);

      $("#searched-chief-modal").modal('show');

    });

  }

  $scope.selectedChief = function(employee) { 

    $scope.chief = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    }; 

  }

  $scope.chiefData = function(id) {

    $scope.data.ChiefApprover.chief_id = $scope.chief.id;

    $scope.data.ChiefApprover.chief_name = $scope.chief.name;

  }

  $scope.searchApprover = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.approvers = e.data.result;

      $scope.approver = {};
      
      // paginator

      $scope.paginatorApprover  = e.data.paginator;

      $scope.pagesApprover = paginator($scope.paginatorApprover, 10);

      $("#searched-approver-modal").modal('show');

    });

  }

  $scope.selectedApprover = function(employee) { 

    $scope.approver = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    }; 

  }

  $scope.approverData = function(id) {

    $scope.data.ChiefApprover.approver_id = $scope.approver.id;

    $scope.data.ChiefApprover.approver_name = $scope.approver.name;

  }

  $scope.searchConfirmee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.confirmees = e.data.result;

      $scope.confirmee = {};
      
      // paginator

      $scope.paginatorConfirmee  = e.data.paginator;

      $scope.pagesConfirmee = paginator($scope.paginatorConfirmee, 10);

      $("#searched-confirmee-modal").modal('show');

    });

  }

  $scope.selectedConfirmee = function(employee) { 

    $scope.confirmee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    }; 

  }

  $scope.confirmeeData = function(id) {

    $scope.data.ChiefApprover.confirmee_id = $scope.confirmee.id;

    $scope.data.ChiefApprover.confirmee_name = $scope.confirmee.name;

  }

  $scope.save = function() {
 
    valid = $("#form").validationEngine('validate');
 
    if (valid) {

      ChiefApprover.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/chief-approver';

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