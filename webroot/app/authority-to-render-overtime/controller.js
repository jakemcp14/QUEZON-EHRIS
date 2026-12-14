app.controller('AuthorityToRenderOvertimeController', function($scope, AuthorityToRenderOvertime) {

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

    AuthorityToRenderOvertime.query(options, function(e) {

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

    AuthorityToRenderOvertime.query(options, function(e) {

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

    AuthorityToRenderOvertime.query(options, function(e) {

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

    AuthorityToRenderOvertime.query(options, function(e) {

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

    AuthorityToRenderOvertime.query(options, function(e) {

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

        AuthorityToRenderOvertime.remove({ id: data.id }, function(e) {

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
    
      printTable(base + 'print/authority_to_render_overtime?print=1' + $scope.conditionsPrintPending);

    }else{

      printTable(base + 'print/authority_to_render_overtime?print=1');

    }

  }

  $scope.printApproved = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/authority_to_render_overtime?print=1' + $scope.conditionsPrintApproved);

    }else{

      printTable(base + 'print/authority_to_render_overtime?print=1');

    }

  }

  $scope.printConfirmed = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/authority_to_render_overtime?print=1' + $scope.conditionsPrintConfirmed);

    }else{

      printTable(base + 'print/authority_to_render_overtime?print=1');

    }

  }

  $scope.printDisapproved = function(){

    if ($scope.conditionsPrintDispproved !== '') {
    
      printTable(base + 'print/authority_to_render_overtime?print=1' + $scope.conditionsPrintDispproved);

    }else{

      printTable(base + 'print/authority_to_render_overtime?print=1');

    }

  }

  $scope.printCancelled = function(){

    if ($scope.conditionsPrintCancelled !== '') {
    
      printTable(base + 'print/authority_to_render_overtime?print=1' + $scope.conditionsPrintCancelled);

    }else{

      printTable(base + 'print/authority_to_render_overtime?print=1');

    }

  }

});

app.controller('AuthorityToRenderOvertimeAddController', function($scope, AuthorityToRenderOvertime,Employee, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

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

    AuthorityToRenderOvertime : {

      date : $scope.today

    },

    AuthorityToRenderOvertimeSub : []

  }

  Select.get({ code: 'atro-no' }, function(e) {
 
    $scope.data.AuthorityToRenderOvertime.control_no = e.data;

    Employee.get({ id: e.employeeId }, function(response) {

      $scope.data.AuthorityToRenderOvertime.employee_id = response.data.Employee.id;

      $scope.data.AuthorityToRenderOvertime.employee_name = response.data.Employee.full_name;

      $scope.data.AuthorityToRenderOvertime.emp_num = response.data.Employee.employeeNumber;

      $scope.data.AuthorityToRenderOvertime.position = response.data.PlantillaPosition.name;

      $scope.data.AuthorityToRenderOvertime.contact = response.data.Employee.contact_no; 

      $scope.data.AuthorityToRenderOvertime.designation = response.data.Employee.designation;

    });

  });

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      // Select.get({ code: 'validate-ato', date : $scope.data.AuthorityToRenderOvertime.date_requested, employee_id : $scope.data.AuthorityToRenderOvertime.employee_id }, function(e) {

      //   if(e.data.ok){

          Select.get({ code: 'atro-no' }, function(e) {
       
            $scope.data.AuthorityToRenderOvertime.control_no = e.data;

            AuthorityToRenderOvertime.save($scope.data, function(e) {

              if (e.ok) {
          
                $('#save').attr('disabled', true);

                $.gritter.add({

                  title: 'Successful!',

                  text:  e.msg,

                });

                window.location = '#/authority-to-render-overtime';

              } else {
          
                $('#save').attr('disabled', false);

                $.gritter.add({

                  title: 'Warning!',

                  text:  e.msg,

                });

              }

            });

          });

      //   }else{

      //     $.gritter.add({

      //       title: 'Warning!',

      //       text:  e.data.msg,

      //     });

      //   }

      // });

    }  

  }

});

app.controller('AuthorityToRenderOvertimeViewController', function($scope, $routeParams, DeleteSelected, AuthorityToRenderOvertime, Select) {

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    AuthorityToRenderOvertime.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;
 
    });

  }

  $scope.load(); 

  $scope.print = function(id){
  
    printTable(base + 'print/authority_to_render_overtime_view/'+id);

  } 

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.control_no +' ?', function(c) {

      if (c) {

        AuthorityToRenderOvertime.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/authority-to-render-overtime";

          }

        });

      }

    });

  } 

});

app.controller('AuthorityToRenderOvertimeEditController', function($scope, $routeParams, AuthorityToRenderOvertime,Employee, Select) {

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

    AuthorityToRenderOvertime : {},

    AuthorityToRenderOvertimeSub : []

  }

  // load

  $scope.load = function() {

    AuthorityToRenderOvertime.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();
  
  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      // Select.get({ code: 'validate-ato', date : $scope.data.AuthorityToRenderOvertime.date_requested, employee_id : $scope.data.AuthorityToRenderOvertime.employee_id }, function(e) {

      //   if(e.data.ok){

          Select.get({ code: 'atro-no' }, function(e) {
       
            $scope.data.AuthorityToRenderOvertime.control_no = e.data;

            AuthorityToRenderOvertime.save($scope.data, function(e) {

              if (e.ok) {
          
                $('#save').attr('disabled', true);

                $.gritter.add({

                  title: 'Successful!',

                  text:  e.msg,

                });

                window.location = '#/authority-to-render-overtime';

              } else {
          
                $('#save').attr('disabled', false);

                $.gritter.add({

                  title: 'Warning!',

                  text:  e.msg,

                });

              }

            });

          });

      //   }else{

      //     $.gritter.add({

      //       title: 'Warning!',

      //       text:  e.data.msg,

      //     });

      //   }

      // });

    }  

  }

});

app.controller('AdminAuthorityToRenderOvertimeController', function($scope, AuthorityToRenderOvertime) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.pending = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 0;

    AuthorityToRenderOvertime.query(options, function(e) {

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

    AuthorityToRenderOvertime.query(options, function(e) {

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

    AuthorityToRenderOvertime.query(options, function(e) {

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

    AuthorityToRenderOvertime.query(options, function(e) {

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

    AuthorityToRenderOvertime.query(options, function(e) {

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

        AuthorityToRenderOvertime.remove({ id: data.id }, function(e) {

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
    
      printTable(base + 'print/authority_to_render_overtime?print=1' + $scope.conditionsPrintPending);

    }else{

      printTable(base + 'print/authority_to_render_overtime?print=1');

    }

  }

  $scope.printApproved = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/authority_to_render_overtime?print=1' + $scope.conditionsPrintApproved);

    }else{

      printTable(base + 'print/authority_to_render_overtime?print=1');

    }

  }

  $scope.printConfirmed = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/authority_to_render_overtime?print=1' + $scope.conditionsPrintConfirmed);

    }else{

      printTable(base + 'print/authority_to_render_overtime?print=1');

    }

  }

  $scope.printDisapproved = function(){

    if ($scope.conditionsPrintDispproved !== '') {
    
      printTable(base + 'print/authority_to_render_overtime?print=1' + $scope.conditionsPrintDispproved);

    }else{

      printTable(base + 'print/authority_to_render_overtime?print=1');

    }

  }

  $scope.printCancelled = function(){

    if ($scope.conditionsPrintCancelled !== '') {
    
      printTable(base + 'print/authority_to_render_overtime?print=1' + $scope.conditionsPrintCancelled);

    }else{

      printTable(base + 'print/authority_to_render_overtime?print=1');

    }

  }

});

app.controller('AdminAuthorityToRenderOvertimeAddController', function($scope, AuthorityToRenderOvertime,Employee, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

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

    AuthorityToRenderOvertime : {

      date : $scope.today

    },

    AuthorityToRenderOvertimeSub : []

  }

  Select.get({ code: 'atro-no' }, function(e) {
 
    $scope.data.AuthorityToRenderOvertime.control_no = e.data;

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

    $scope.data.AuthorityToRenderOvertime.employee_id = $scope.employee.id;

    $scope.data.AuthorityToRenderOvertime.employee_name = $scope.employee.name;

    $scope.data.AuthorityToRenderOvertime.emp_num = $scope.employee.code;

    Employee.get({ id: $scope.data.AuthorityToRenderOvertime.employee_id }, function(response) {

      $scope.data.AuthorityToRenderOvertime.contact = response.data.Employee.contact_no; 

      $scope.data.AuthorityToRenderOvertime.position = response.data.PlantillaPosition.name;

      $scope.data.AuthorityToRenderOvertime.designation = response.data.Employee.designation;

    });

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if($scope.data.AuthorityToRenderOvertime.employee_id == undefined || $scope.data.AuthorityToRenderOvertime.employee_id == null || $scope.data.AuthorityToRenderOvertime.employee_id == ''){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    } else if (valid) {

      // Select.get({ code: 'validate-ato', date : $scope.data.AuthorityToRenderOvertime.date_requested, employee_id : $scope.data.AuthorityToRenderOvertime.employee_id }, function(e) {

      //   if(e.data.ok){

          Select.get({ code: 'atro-no' }, function(e) {
       
            $scope.data.AuthorityToRenderOvertime.control_no = e.data;

            AuthorityToRenderOvertime.save($scope.data, function(e) {

              if (e.ok) {
          
                $('#save').attr('disabled', true);

                $.gritter.add({

                  title: 'Successful!',

                  text:  e.msg,

                });

                window.location = '#/admin-authority-to-render-overtime';

              } else {
          
                $('#save').attr('disabled', false);

                $.gritter.add({

                  title: 'Warning!',

                  text:  e.msg,

                });

              }

            });

          });

      //   }else{

      //     $.gritter.add({

      //       title: 'Warning!',

      //       text:  e.data.msg,

      //     });

      //   }

      // });

    }  

  }

});

app.controller('AdminAuthorityToRenderOvertimeViewController', function($scope, $routeParams, DeleteSelected, AuthorityToRenderOvertime, Select, AuthorityToRenderOvertimeApprove,AuthorityToRenderOvertimeConfirm,AuthorityToRenderOvertimeDisapproved,AuthorityToRenderOvertimeCancel) {

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    AuthorityToRenderOvertime.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;
 
    });

  }

  $scope.load(); 

  $scope.print = function(id){
  
    printTable(base + 'print/authority_to_render_overtime_view/'+id);

  } 

  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approve application ' +  data.control_no + '?', function(e){

      if(e) {

        AuthorityToRenderOvertimeApprove.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'Authority to render overtime has been endorsed!'

            });

          }

          window.location = "#/admin-authority-to-render-overtime";

        });

      }

    });

  }

  $scope.confirm = function(data){

    bootbox.confirm('Are you sure you want to confirm application ' +  data.control_no + '?', function(e){

      if(e) {

        AuthorityToRenderOvertimeConfirm.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'Authority to render overtime has been approved!'

            });

            window.location = "#/admin-authority-to-render-overtime";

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

            AuthorityToRenderOvertimeCancel.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Auhtority to Render Overtime has been cancelled.'

                });

                $scope.load();

                window.location = "#/admin-authority-to-render-overtime";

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

            AuthorityToRenderOvertimeDisapproved.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Auhtority to Render Overtime has been disapproved.'

                });

                $scope.load();

                window.location = "#/admin-authority-to-render-overtime";

              }

            });

          }

        });

      }

    });

  }

});

app.controller('AdminAuthorityToRenderOvertimeEditController', function($scope, $routeParams, AuthorityToRenderOvertime,Employee, Select) {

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

    AuthorityToRenderOvertime : {},

    AuthorityToRenderOvertimeSub : []

  }

  // load

  $scope.load = function() {

    AuthorityToRenderOvertime.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if($scope.data.AuthorityToRenderOvertime.employee_id == undefined || $scope.data.AuthorityToRenderOvertime.employee_id == null || $scope.data.AuthorityToRenderOvertime.employee_id == ''){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    } else if (valid) {

      // Select.get({ code: 'validate-ato', date : $scope.data.AuthorityToRenderOvertime.date_requested, employee_id : $scope.data.AuthorityToRenderOvertime.employee_id }, function(e) {

      //   if(e.data.ok){

          AuthorityToRenderOvertime.update({id:$scope.id}, $scope.data, function(e) {

            if (e.ok) {

              $.gritter.add({

                title: 'Successful!',

                text:  e.msg,

              });
          
              $('#save').attr('disabled', true);

              window.location = '#/admin-authority-to-render-overtime';

            } else {

              $.gritter.add({

                title: 'Warning!',

                text:  e.msg,
                
              });
          
              $('#save').attr('disabled', false);

            }

          }); 

      //   }else{

      //     $.gritter.add({

      //       title: 'Warning!',

      //       text:  e.data.msg,

      //     });

      //   }

      // }); 
    
    }

  }

});

