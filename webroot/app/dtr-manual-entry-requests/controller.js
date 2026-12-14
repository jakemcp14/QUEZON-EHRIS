app.controller('DtrManualEntryRequestController', function($scope, DtrManualEntryRequest) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.pending = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 0;

    options['per_employee'] = 1;

    DtrManualEntryRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrintPending = e.conditionsPrint;

        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.approved = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 1;

    options['per_employee'] = 1;

    DtrManualEntryRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datasApproved = e.data;

        $scope.conditionsPrintApproved = e.conditionsPrint;

        // paginator

        $scope.paginatorApproved  = e.paginator;

        $scope.pagesApproved = paginator($scope.paginatorApproved, 5);

      }

    });

  }

  $scope.confirmed = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 4;

    options['per_employee'] = 1;

    DtrManualEntryRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datasConfirmed = e.data;

        $scope.conditionsPrintConfirmed = e.conditionsPrint;

        // paginator

        $scope.paginatorConfirmed  = e.paginator;

        $scope.pagesConfirmed = paginator($scope.paginatorConfirmed, 5);

      }

    });

  }

  $scope.disapproved = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 2;

    options['per_employee'] = 1;

    DtrManualEntryRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datasDisapproved = e.data;

        $scope.conditionsPrintDispproved = e.conditionsPrint;

        // paginator

        $scope.paginatorDisapproved  = e.paginator;

        $scope.pagesDisapproved = paginator($scope.paginatorDisapproved, 5);

      }

    });

  }

  $scope.cancelled = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 3;

    options['per_employee'] = 1;

    DtrManualEntryRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datasCancelled = e.data;

        $scope.conditionsPrintCancelled = e.conditionsPrint;

        // paginator

        $scope.paginatorCancelled  = e.paginator;

        $scope.pagesCancelled = paginator($scope.paginatorCancelled, 5);

      }

    });

  }

  $scope.load = function(options) {

    $scope.pending(options);

    $scope.approved(options);

    $scope.confirmed(options);

    $scope.disapproved(options);

    $scope.cancelled(options);

  }

  $scope.load();

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.strSearch = '';

    $scope.load();

  }

  $scope.searching = function(search,type = null) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0){ 

      $scope.load({

        search: search,

        date : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate,

      });

    } else{

      $scope.load({

        date : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate,

      });

    }

  }

  $scope.advanceSearch = false;
  
  $scope.advance_search = function() {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $('.monthpicker').datepicker({format: 'MM', autoclose: true, minViewMode: 'months',maxViewMode:'months'});
 
    $('.input-daterange').datepicker({
 
      format: 'mm/dd/yyyy'

    });

    $('#advance-search-modal').modal('show');

  }

  $scope.searchFilter = function(search) {
  
    $scope.filter = false;
   
    $scope.advanceSearch = true;
   
    $scope.searchTxt = '';
   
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
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;

    }

    $scope.load({
    
      date : $scope.dateToday,
    
      startDate : $scope.startDate,
    
      endDate : $scope.endDate
    
    });

    $('#advance-search-modal').modal('hide');
  
  } 

  // remove

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.reference + '?', function(b) {

      if (b) {

        DtrManualEntryRequest.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            $scope.load();

          } else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    });
    
  }
  
  $scope.print = function(){

    if ($scope.conditionsPrintPending !== '') {
    
      printTable(base + 'print/dtr_manual_entry_requests?print=1' + $scope.conditionsPrintPending);

    }else{

      printTable(base + 'print/dtr_manual_entry_requests?print=1');

    }

  }

  $scope.printApproved = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/dtr_manual_entry_requests?print=1' + $scope.conditionsPrintApproved);

    }else{

      printTable(base + 'print/dtr_manual_entry_requests?print=1');

    }

  }

  $scope.printConfirmed = function(){

    if ($scope.conditionsPrintConfirmed !== '') {
    
      printTable(base + 'print/dtr_manual_entry_requests?print=1' + $scope.conditionsPrintConfirmed);

    }else{

      printTable(base + 'print/dtr_manual_entry_requests?print=1');

    }

  }

  $scope.printDisapproved = function(){

    if ($scope.conditionsPrintDispproved !== '') {
    
      printTable(base + 'print/dtr_manual_entry_requests?print=1' + $scope.conditionsPrintDispproved);

    }else{

      printTable(base + 'print/dtr_manual_entry_requests?print=1');

    }

  }

  $scope.printCancelled = function(){

    if ($scope.conditionsPrintCancelled !== '') {
    
      printTable(base + 'print/dtr_manual_entry_requests?print=1' + $scope.conditionsPrintCancelled);

    }else{

      printTable(base + 'print/dtr_manual_entry_requests?print=1');

    }

  }

});

app.controller('DtrManualEntryRequestAddController', function($scope, DtrManualEntryRequest, Employee, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

  }).datepicker('setDate', $scope.today);

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'left'

  });

  $scope.data = {

    DtrManualEntryRequest : {

      date_filed : $scope.today

    }

  };

  Select.get({code: 'plantilla_office'}, function(e) {

    $scope.office = e.data;

  });

  Select.get({ code: 'dtr-manual-ref' }, function(e) {
 
    $scope.data.DtrManualEntryRequest.reference = e.data;

    Employee.get({ id: e.employeeId }, function(response) {

      $scope.data.DtrManualEntryRequest.employee_name = response.data.Employee.full_name;

      $scope.data.DtrManualEntryRequest.emp_num = response.data.Employee.employeeNumber;

      $scope.data.DtrManualEntryRequest.position = response.data.PlantillaPosition.name;

      $scope.data.DtrManualEntryRequest.contact = response.data.Employee.contact_no; 

      $scope.data.DtrManualEntryRequest.designation = response.data.Employee.designation;

    });

  });

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      Select.get({ code: 'dtr-manual-ref' }, function(e) {
 
        $scope.data.DtrManualEntryRequest.reference = e.data;
    
        DtrManualEntryRequest.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/dtr-manual-entry-requests';

          } else {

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

app.controller('DtrManualEntryRequestViewController', function($scope, DtrManualEntryRequest, $routeParams) {

  $scope.id = $routeParams.id;

  $scope.load = function() {

    DtrManualEntryRequest.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.print = function(id){
  
    printTable(base + 'print/raw_manual_entry_request/'+id);

  }

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        DtrManualEntryRequest.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/dtr-manual-entry-requests";

          }

        });

      }

    });

  } 

 ;

});

app.controller('DtrManualEntryRequestEditController', function($scope, DtrManualEntryRequest, Select,Employee, $routeParams, Select) {

  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

  });

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'left'

  });

  $scope.data = {

    DtrManualEntryRequest : {}

  };

  Select.get({code: 'plantilla_office'}, function(e) {

    $scope.office = e.data;

  });

  $scope.load = function() {
 
    DtrManualEntryRequest.get({ id: $scope.id }, function(e) {
 
      $scope.data = e.data;
 
    });
 
  }
 
  $scope.load();

  $scope.save = function() {
 
    valid = $("#form").validationEngine('validate');
 
    if (valid) {
 
      DtrManualEntryRequest.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/dtr-manual-entry-requests';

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

app.controller('AdminDtrManualEntryRequestController', function($scope, DtrManualEntryRequest) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.pending = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 0;

    DtrManualEntryRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrintPending = e.conditionsPrint;

        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.approved = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 1;

    DtrManualEntryRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datasApproved = e.data;

        $scope.conditionsPrintApproved = e.conditionsPrint;

        // paginator

        $scope.paginatorApproved  = e.paginator;

        $scope.pagesApproved = paginator($scope.paginatorApproved, 5);

      }

    });

  }

  $scope.confirmed = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 4;

    DtrManualEntryRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datasConfirmed = e.data;

        $scope.conditionsPrintConfirmed = e.conditionsPrint;

        // paginator

        $scope.paginatorConfirmed  = e.paginator;

        $scope.pagesConfirmed = paginator($scope.paginatorConfirmed, 5);

      }

    });

  }

  $scope.disapproved = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 2;

    DtrManualEntryRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datasDisapproved = e.data;

        $scope.conditionsPrintDispproved = e.conditionsPrint;

        // paginator

        $scope.paginatorDisapproved  = e.paginator;

        $scope.pagesDisapproved = paginator($scope.paginatorDisapproved, 5);

      }

    });

  }

  $scope.cancelled = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 3;

    DtrManualEntryRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datasCancelled = e.data;

        $scope.conditionsPrintCancelled = e.conditionsPrint;

        // paginator

        $scope.paginatorCancelled  = e.paginator;

        $scope.pagesCancelled = paginator($scope.paginatorCancelled, 5);

      }

    });

  }

  $scope.load = function(options) {

    $scope.pending(options);

    $scope.approved(options);

    $scope.confirmed(options);

    $scope.disapproved(options);

    $scope.cancelled(options);

  }

  $scope.load();

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.strSearch = '';

    $scope.load();

  }

  $scope.searching = function(search,type = null) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0){ 

      $scope.load({

        search: search,

        date : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate,

      });

    } else{

      $scope.load({

        date : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate,

      });

    }

  }

  $scope.advanceSearch = false;
  
  $scope.advance_search = function() {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $('.monthpicker').datepicker({format: 'MM', autoclose: true, minViewMode: 'months',maxViewMode:'months'});
 
    $('.input-daterange').datepicker({
 
      format: 'mm/dd/yyyy'

    });

    $('#advance-search-modal').modal('show');

  }

  $scope.searchFilter = function(search) {
  
    $scope.filter = false;
   
    $scope.advanceSearch = true;
   
    $scope.searchTxt = '';
   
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
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;

    }

    $scope.load({
    
      date : $scope.dateToday,
    
      startDate : $scope.startDate,
    
      endDate : $scope.endDate
    
    });

    $('#advance-search-modal').modal('hide');
  
  } 

  // remove

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.reference + '?', function(b) {

      if (b) {

        DtrManualEntryRequest.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            $scope.load();

          } else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    });
    
  }
  
  $scope.print = function(){

    if ($scope.conditionsPrintPending !== '') {
    
      printTable(base + 'print/dtr_manual_entry_requests?print=1' + $scope.conditionsPrintPending);

    }else{

      printTable(base + 'print/dtr_manual_entry_requests?print=1');

    }

  }

  $scope.printApproved = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/dtr_manual_entry_requests?print=1' + $scope.conditionsPrintApproved);

    }else{

      printTable(base + 'print/dtr_manual_entry_requests?print=1');

    }

  }

  $scope.printConfirmed = function(){

    if ($scope.conditionsPrintConfirmed !== '') {
    
      printTable(base + 'print/dtr_manual_entry_requests?print=1' + $scope.conditionsPrintConfirmed);

    }else{

      printTable(base + 'print/dtr_manual_entry_requests?print=1');

    }

  }

  $scope.printDisapproved = function(){

    if ($scope.conditionsPrintDispproved !== '') {
    
      printTable(base + 'print/dtr_manual_entry_requests?print=1' + $scope.conditionsPrintDispproved);

    }else{

      printTable(base + 'print/dtr_manual_entry_requests?print=1');

    }

  }

  $scope.printCancelled = function(){

    if ($scope.conditionsPrintCancelled !== '') {
    
      printTable(base + 'print/dtr_manual_entry_requests?print=1' + $scope.conditionsPrintCancelled);

    }else{

      printTable(base + 'print/dtr_manual_entry_requests?print=1');

    }

  }

});

app.controller('AdminDtrManualEntryRequestAddController', function($scope, DtrManualEntryRequest, Employee, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

  }).datepicker('setDate', $scope.today);

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'left'

  });

  $scope.data = {

    DtrManualEntryRequest : {

      date_filed : $scope.today

    }

  };

  Select.get({ code: 'dtr-manual-ref' }, function(e) {
 
    $scope.data.DtrManualEntryRequest.reference = e.data;

  });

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

    $scope.data.DtrManualEntryRequest.employee_id = $scope.employee.id;

    $scope.data.DtrManualEntryRequest.employee_name = $scope.employee.name;

    $scope.data.DtrManualEntryRequest.emp_num = $scope.employee.code;

    Employee.get({ id: $scope.data.DtrManualEntryRequest.employee_id }, function(response) {

      $scope.data.DtrManualEntryRequest.contact = response.data.Employee.contact_no; 

      $scope.data.DtrManualEntryRequest.position = response.data.PlantillaPosition.name;

      $scope.data.DtrManualEntryRequest.designation = response.data.Employee.designation;

    });

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if($scope.data.DtrManualEntryRequest.employee_id == undefined || $scope.data.DtrManualEntryRequest.employee_id == null || $scope.data.DtrManualEntryRequest.employee_id == ''){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    }else if (valid) {

      Select.get({ code: 'dtr-manual-ref' }, function(e) {
 
        $scope.data.DtrManualEntryRequest.reference = e.data;
    
        DtrManualEntryRequest.save($scope.data, function(e) {


          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/admin-dtr-manual-entry-requests';

          } else {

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

app.controller('AdminDtrManualEntryRequestViewController', function($scope, DtrManualEntryRequest, $routeParams, DtrManualEntryRequestApprove, DtrManualEntryRequestConfirm, DtrManualEntryRequestDisapproved, DtrManualEntryRequestCancel) {

  $scope.id = $routeParams.id;

  $scope.load = function() {

    DtrManualEntryRequest.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approve application ' +  data.reference + '?', function(e){

      if(e) {

        DtrManualEntryRequestApprove.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'Biometric Raw Data Manual Entry Request has been endorsed.'

            });

          }

          window.location = "#/admin-dtr-manual-entry-requests";

        });

      }

    });

  }

  $scope.confirm = function(data){  

    bootbox.confirm('Are you sure you want to cancel application ' +  data.reference + '?', function(b){

      if(b) {

        DtrManualEntryRequestConfirm.get({id:data.id}, function(e){

          if(e.ok){

            $.gritter.add({

              title : 'Successful!',

              text : 'Biometric Raw Data Manual Entry Request has been approved.'

            });

            $scope.load();

            window.location = "#/admin-dtr-manual-entry-requests";

          }

        });

      }

    });

  }

  $scope.cancel = function(data){  

    bootbox.confirm('Are you sure you want to cancel application ' +  data.reference + '?', function(b){

      if(b) {

        bootbox.prompt('REASON ?', function(result){

          if(result){

            $scope.data = {

              explanation : result

            };

            DtrManualEntryRequestCancel.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Biometric Raw Data Manual Entry Request has been cancelled.'

                });

                $scope.load();

                window.location = "#/admin-dtr-manual-entry-requests";

              }

            });

          }

        });

      }

    });

  }

  $scope.disapprove = function(data){  

    bootbox.confirm('Are you sure you want to disapprove application ' +  data.reference + '?', function(b){

      if(b) {

        bootbox.prompt('REASON ?', function(result){

          if(result){

            $scope.data = {

              explanation : result

            };

            DtrManualEntryRequestDisapproved.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Biometric Raw Data Manual Entry Request has been disapproved.'

                });

                $scope.load();

                window.location = "#/admin-dtr-manual-entry-requests";

              }

            });

          }

        });

      }

    });

  }

  $scope.print = function(id){
  
    printTable(base + 'print/raw_manual_entry_request/'+id);

  }

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        DtrManualEntryRequest.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/admin-dtr-manual-entry-requests";

          }

        });

      }

    });

  } 

});

app.controller('AdminDtrManualEntryRequestEditController', function($scope, DtrManualEntryRequest, Select,Employee, $routeParams, Select) {

  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

  }).datepicker('setDate', $scope.today);

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'left'

  });

  $scope.data = {

    DtrManualEntryRequest : {}

  };

  $scope.load = function() {
 
    DtrManualEntryRequest.get({ id: $scope.id }, function(e) {
 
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

    $scope.data.DtrManualEntryRequest.employee_id = $scope.employee.id;

    $scope.data.DtrManualEntryRequest.employee_name = $scope.employee.name;

    $scope.data.DtrManualEntryRequest.emp_num = $scope.employee.code;

    Employee.get({ id: $scope.data.DtrManualEntryRequest.employee_id }, function(response) {

      $scope.data.DtrManualEntryRequest.contact = response.data.Employee.contact_no; 

      $scope.data.DtrManualEntryRequest.position = response.data.PlantillaPosition.name;

      $scope.data.DtrManualEntryRequest.designation = response.data.Employee.designation;

    });

  }
 
  $scope.save = function() {
 
    valid = $("#form").validationEngine('validate');
 
    if($scope.data.DtrManualEntryRequest.employee_id == undefined || $scope.data.DtrManualEntryRequest.employee_id == null || $scope.data.DtrManualEntryRequest.employee_id == ''){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    }else if (valid) {
 
      DtrManualEntryRequest.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/admin-dtr-manual-entry-requests';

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
