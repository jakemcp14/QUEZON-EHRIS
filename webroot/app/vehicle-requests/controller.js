app.controller('VehicleRequestController', function($scope, VehicleRequest) {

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

    VehicleRequest.query(options, function(e) {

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

    VehicleRequest.query(options, function(e) {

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

    VehicleRequest.query(options, function(e) {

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

    VehicleRequest.query(options, function(e) {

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

    VehicleRequest.query(options, function(e) {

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

    bootbox.confirm('Are you sure you want to delete ' + data.control_no + '?', function(b) {

      if (b) {

        VehicleRequest.remove({ id: data.id }, function(e) {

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
    
      printTable(base + 'print/vehicle_requests?print=1' + $scope.conditionsPrintPending);

    }else{

      printTable(base + 'print/vehicle_requests?print=1');

    }

  }

  $scope.printApproved = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/vehicle_requests?print=1' + $scope.conditionsPrintApproved);

    }else{

      printTable(base + 'print/vehicle_requests?print=1');

    }

  }

  $scope.printConfirmed = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/vehicle_requests?print=1' + $scope.conditionsPrintConfirmed);

    }else{

      printTable(base + 'print/vehicle_requests?print=1');

    }

  }

  $scope.printDisapproved = function(){

    if ($scope.conditionsPrintDispproved !== '') {
    
      printTable(base + 'print/vehicle_requests?print=1' + $scope.conditionsPrintDispproved);

    }else{

      printTable(base + 'print/vehicle_requests?print=1');

    }

  }

  $scope.printCancelled = function(){

    if ($scope.conditionsPrintCancelled !== '') {
    
      printTable(base + 'print/vehicle_requests?print=1' + $scope.conditionsPrintCancelled);

    }else{

      printTable(base + 'print/vehicle_requests?print=1');

    }

  }

});

app.controller('VehicleRequestAddController', function($scope, VehicleRequest,Employee, Select) {

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'left'

  })

  $scope.data = {

    VehicleRequest : {}

  }

  Select.get({ code: 'vehicle-request-no' }, function(e) {
 
    $scope.data.VehicleRequest.control_no = e.data;

    Employee.get({ id: e.employeeId }, function(response) {

      $scope.data.VehicleRequest.employee_name = response.data.Employee.full_name;

      $scope.data.VehicleRequest.emp_num = response.data.Employee.employeeNumber;

      $scope.data.VehicleRequest.position = response.data.PlantillaPosition.name;

      $scope.data.VehicleRequest.contact = response.data.Employee.contact_no; 

      $scope.data.VehicleRequest.designation = response.data.Employee.designation;

    });

  });

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      Select.get({ code: 'vehicle-request-no' }, function(e) {
     
        $scope.data.VehicleRequest.control_no = e.data;

        VehicleRequest.save($scope.data, function(e) {

          if (e.ok) {
      
            $('#save').attr('disabled', true);

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/vehicle-requests';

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

app.controller('VehicleRequestViewController', function($scope, $routeParams, DeleteSelected, VehicleRequest, Select) {

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    VehicleRequest.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;
 
    });

  }

  $scope.load(); 

  $scope.print = function(id){
  
    printTable(base + 'print/vehicle_requests_view/'+id);

  } 

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.control_no +' ?', function(c) {

      if (c) {

        VehicleRequest.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/vehicle-requests";

          }

        });

      }

    });

  } 

});

app.controller('VehicleRequestEditController', function($scope, $routeParams, VehicleRequest,Employee, Select) {

  $scope.id = $routeParams.id;

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'left'

  })

  $scope.data = {

    VehicleRequest : {}

  }

  // load

  $scope.load = function() {

    VehicleRequest.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      VehicleRequest.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });
      
          $('#save').attr('disabled', true);

          window.location = '#/vehicle-requests';

        } else {

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,
            
          });
      
          $('#save').attr('disabled', false);

        }

      }); 
    
    }

  }

});

app.controller('AdminVehicleRequestController', function($scope, VehicleRequest) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.pending = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 0;

    VehicleRequest.query(options, function(e) {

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

    VehicleRequest.query(options, function(e) {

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

    VehicleRequest.query(options, function(e) {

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

    VehicleRequest.query(options, function(e) {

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

    VehicleRequest.query(options, function(e) {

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

    bootbox.confirm('Are you sure you want to delete ' + data.control_no + '?', function(b) {

      if (b) {

        VehicleRequest.remove({ id: data.id }, function(e) {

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
    
      printTable(base + 'print/vehicle_requests?print=1' + $scope.conditionsPrintPending);

    }else{

      printTable(base + 'print/vehicle_requests?print=1');

    }

  }

  $scope.printApproved = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/vehicle_requests?print=1' + $scope.conditionsPrintApproved);

    }else{

      printTable(base + 'print/vehicle_requests?print=1');

    }

  }

  $scope.printConfirmed = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/vehicle_requests?print=1' + $scope.conditionsPrintConfirmed);

    }else{

      printTable(base + 'print/vehicle_requests?print=1');

    }

  }

  $scope.printDisapproved = function(){

    if ($scope.conditionsPrintDispproved !== '') {
    
      printTable(base + 'print/vehicle_requests?print=1' + $scope.conditionsPrintDispproved);

    }else{

      printTable(base + 'print/vehicle_requests?print=1');

    }

  }

  $scope.printCancelled = function(){

    if ($scope.conditionsPrintCancelled !== '') {
    
      printTable(base + 'print/vehicle_requests?print=1' + $scope.conditionsPrintCancelled);

    }else{

      printTable(base + 'print/vehicle_requests?print=1');

    }

  }

});

app.controller('AdminVehicleRequestAddController', function($scope, VehicleRequest,Employee, Select) {

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'left'

  })

  $scope.data = {

    VehicleRequest : {}

  }

  Select.get({ code: 'vehicle-request-no' }, function(e) {
 
    $scope.data.VehicleRequest.control_no = e.data;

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

    $scope.data.VehicleRequest.employee_id = $scope.employee.id;

    $scope.data.VehicleRequest.employee_name = $scope.employee.name;

    $scope.data.VehicleRequest.emp_num = $scope.employee.code;

    Employee.get({ id: $scope.data.VehicleRequest.employee_id }, function(response) {

      $scope.data.VehicleRequest.contact = response.data.Employee.contact_no; 

      $scope.data.VehicleRequest.position = response.data.PlantillaPosition.name;

      $scope.data.VehicleRequest.designation = response.data.Employee.designation;

    });

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if($scope.data.VehicleRequest.employee_id == undefined || $scope.data.VehicleRequest.employee_id == null || $scope.data.VehicleRequest.employee_id == ''){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    } else if (valid) {

      Select.get({ code: 'vehicle-request-no' }, function(e) {
     
        $scope.data.VehicleRequest.control_no = e.data;

        VehicleRequest.save($scope.data, function(e) {

          if (e.ok) {
      
            $('#save').attr('disabled', true);

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/admin-vehicle-requests';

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

app.controller('AdminVehicleRequestViewController', function($scope, $routeParams, DeleteSelected, VehicleRequest, Select, VehicleRequestApprove, VehicleRequestConfirm, VehicleRequestDisapproved,VehicleRequestCancel) {

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    VehicleRequest.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;
 
    });

  }

  $scope.load(); 

  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approve application ' +  data.control_no + '?', function(e){

      if(e) {

        VehicleRequestApprove.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'Request for vehicle has been endorsed!'

            });

          }

          window.location = "#/admin-vehicle-requests";

        });

      }

    });

  }

  $scope.confirm = function(data){  

    bootbox.confirm('Are you sure you want to cancel application ' +  data.control_no + '?', function(b){

      if(b) {

        bootbox.prompt('VEHICLE TO USE ?', function(result){

          if(result){

            $scope.data = {

              explanation : result

            };

            VehicleRequestConfirm.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Request for vehicle has been approved!'

                });

                $scope.load();

                window.location = "#/admin-vehicle-requests";

              }

            });

          }

        });

      }

    });

  }

  $scope.cancel = function(data){  

    bootbox.confirm('Are you sure you want to cancel application ' +  data.control_no + '?', function(b){

      if(b) {

        bootbox.prompt('REASON ?', function(result){

          if(result){

            $scope.data = {

              explanation : result

            };

            VehicleRequestCancel.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Request for vehicle has been cancelled.'

                });

                $scope.load();

                window.location = "#/admin-vehicle-requests";

              }

            });

          }

        });

      }

    });

  }

  $scope.disapprove = function(data){  

    bootbox.confirm('Are you sure you want to disapprove application ' +  data.control_no + '?', function(b){

      if(b) {

        bootbox.prompt('REASON ?', function(result){

          if(result){

            $scope.data = {

              explanation : result

            };

            VehicleRequestDisapproved.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Request for vehicle has been disapproved.'

                });

                $scope.load();

                window.location = "#/admin-vehicle-requests";

              }

            });

          }

        });

      }

    });

  }

  $scope.print = function(id){
  
    printTable(base + 'print/vehicle_requests_view/'+id);

  } 

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.control_no +' ?', function(c) {

      if (c) {

        VehicleRequest.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/admin-vehicle-requests";

          }

        });

      }

    });

  } 

});

app.controller('AdminVehicleRequestEditController', function($scope, $routeParams, VehicleRequest,Employee, Select) {

  $scope.id = $routeParams.id;

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'left'

  })

  $scope.data = {

    VehicleRequest : {}

  }

  // load

  $scope.load = function() {

    VehicleRequest.get({ id: $scope.id }, function(e) {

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

    $scope.data.VehicleRequest.employee_id = $scope.employee.id;

    $scope.data.VehicleRequest.employee_name = $scope.employee.name;

    $scope.data.VehicleRequest.emp_num = $scope.employee.code;

    Employee.get({ id: $scope.data.VehicleRequest.employee_id }, function(response) {

      $scope.data.VehicleRequest.contact = response.data.Employee.contact_no; 

      $scope.data.VehicleRequest.position = response.data.PlantillaPosition.name;

      $scope.data.VehicleRequest.designation = response.data.Employee.designation;

    });

    console.log($scope.data.VehicleRequest.employee_id);

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if($scope.data.VehicleRequest.employee_id == undefined || $scope.data.VehicleRequest.employee_id == null || $scope.data.VehicleRequest.employee_id == ''){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    } else if (valid) {

      VehicleRequest.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });
      
          $('#save').attr('disabled', true);

          window.location = '#/admin-vehicle-requests';

        } else {

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,
            
          });
      
          $('#save').attr('disabled', false);

        }

      }); 
    
    }

  }

});

