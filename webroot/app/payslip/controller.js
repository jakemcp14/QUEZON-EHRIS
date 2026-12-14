app.controller('PayslipController', function($scope, Payslip) {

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

    Payslip.query(options, function(e) {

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

    Payslip.query(options, function(e) {

      if (e.ok) {

        $scope.datasApproved = e.data;

        $scope.conditionsPrintApproved = e.conditionsPrint;

        // paginator

        $scope.paginatorApproved  = e.paginator;

        $scope.pagesApproved = paginator($scope.paginatorApproved, 5);

      }

    });

  }

  $scope.disapproved = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 2;

    options['per_employee'] = 1;

    Payslip.query(options, function(e) {

      if (e.ok) {

        $scope.datasDisapproved = e.data;

        $scope.conditionsPrintDispproved = e.conditionsPrint;

        // paginator

        $scope.paginatorDisapproved  = e.paginator;

        $scope.pagesDisapproved = paginator($scope.paginatorDisapproved, 5);

      }

    });

  }

  $scope.load = function(options) {

    $scope.pending(options);

    $scope.approved(options);

    $scope.disapproved(options);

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

        Payslip.remove({ id: data.id }, function(e) {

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
    
      printTable(base + 'print/payslips_all?print=1' + $scope.conditionsPrintPending);

    }else{

      printTable(base + 'print/payslips_all?print=1');

    }

  }

  $scope.printApproved = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/payslips_all?print=1' + $scope.conditionsPrintApproved);

    }else{

      printTable(base + 'print/payslips_all?print=1');

    }

  }

  $scope.printDisapproved = function(){

    if ($scope.conditionsPrintDispproved !== '') {
    
      printTable(base + 'print/payslips_all?print=1' + $scope.conditionsPrintDispproved);

    }else{

      printTable(base + 'print/payslips_all?print=1');

    }

  }

});

app.controller('PayslipAddController', function($scope, Payslip,Employee, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'left'

  });

  $scope.data = {

    Payslip : {

      date_filed : $scope.today

    },

    PayslipMonth : []

  }

  Select.get({ code: 'payslip-no' }, function(e) {
 
    $scope.data.Payslip.control_no = e.data;

    Employee.get({ id: e.employeeId }, function(response) {

      $scope.data.Payslip.employee_name = response.data.Employee.full_name;

      $scope.data.Payslip.emp_num = response.data.Employee.employeeNumber;

      $scope.data.Payslip.position = response.data.PlantillaPosition.name;

      $scope.data.Payslip.contact = response.data.Employee.contact_no; 

      $scope.data.Payslip.designation = response.data.Employee.designation;

    });

  });

  Select.get({ code: 'self-payroll-no' }, function(e) {
 
    $scope.payrollRecords = e.data;

  });

  $scope.addMonth = function() {

    $scope.data.PayslipMonth.push({

      net : 0

    });

    setTimeout(function() {

      $('.monthpicker').datepicker({

        format: "yyyy-mm", 

        minViewMode: "months", 

        autoclose: true, 

        pickTime: false

      });

    }, 100);

  }
  
  $scope.removeMonth = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.PayslipMonth.splice(index,1);

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      Select.get({ code: 'payslip-no' }, function(e) {
     
        $scope.data.Payslip.control_no = e.data;

        Payslip.save($scope.data, function(e) {

          if (e.ok) {
      
            $('#save').attr('disabled', true);

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/payslip';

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

app.controller('PayslipViewController', function($scope, $routeParams, DeleteSelected, Payslip, Select) {

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    Payslip.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;
 
    });

  }

  $scope.load(); 

  $scope.print = function(id){

    printTable(base + 'print/payslip_request/' + $scope.id);

  } 

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.control_no +' ?', function(c) {

      if (c) {

        Payslip.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/payslip";

          }

        });

      }

    });

  } 

});

app.controller('PayslipEditController', function($scope, $routeParams, Payslip,Employee, Select) {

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

    Payslip : {}

  }

  Select.get({ code: 'self-payroll-no' }, function(e) {
 
    $scope.payrollRecords = e.data;

  });

  // load

  $scope.load = function() {

    Payslip.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      setTimeout(function() {

        $('.monthpicker').datepicker({

          format: "yyyy-mm", 

          minViewMode: "months", 

          autoclose: true, 

          pickTime: false

        });

      }, 100);

    });

  }

  $scope.load();

  $scope.addMonth = function() {

    $scope.data.PayslipMonth.push({

      net : 0

    });

  }
  
  $scope.removeMonth = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.PayslipMonth.splice(index,1);

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Payslip.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });
      
          $('#save').attr('disabled', true);

          window.location = '#/payslip';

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

app.controller('AdminPayslipController', function($scope, Payslip) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.pending = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 0;

    Payslip.query(options, function(e) {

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

    Payslip.query(options, function(e) {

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

    Payslip.query(options, function(e) {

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

    Payslip.query(options, function(e) {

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

    Payslip.query(options, function(e) {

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

        Payslip.remove({ id: data.id }, function(e) {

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
    
      printTable(base + 'print/payslips_all?print=1' + $scope.conditionsPrintPending);

    }else{

      printTable(base + 'print/payslips_all?print=1');

    }

  }

  $scope.printApproved = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/payslips_all?print=1' + $scope.conditionsPrintApproved);

    }else{

      printTable(base + 'print/payslips_all?print=1');

    }

  }

  $scope.printDisapproved = function(){

    if ($scope.conditionsPrintDispproved !== '') {
    
      printTable(base + 'print/payslips_all?print=1' + $scope.conditionsPrintDispproved);

    }else{

      printTable(base + 'print/payslips_all?print=1');

    }

  }

});

app.controller('AdminPayslipAddController', function($scope, Payslip,Employee, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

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

    Payslip : {

      date_filed : $scope.today

    },

    PayslipMonth : []

  }

  Select.get({ code: 'payslip-no' }, function(e) {
 
    $scope.data.Payslip.control_no = e.data;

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

    $scope.data.Payslip.employee_id = $scope.employee.id;

    $scope.data.Payslip.employee_name = $scope.employee.name;

    $scope.data.Payslip.emp_num = $scope.employee.code;

    Select.get({ code: 'self-payroll-no',employeeId : $scope.data.Payslip.employee_id }, function(e) {
   
      $scope.payrollRecords = e.data;

    });

    Employee.get({ id: $scope.data.Payslip.employee_id }, function(response) {

      $scope.data.Payslip.contact = response.data.Employee.contact_no; 

      $scope.data.Payslip.position = response.data.PlantillaPosition.name;

      $scope.data.Payslip.designation = response.data.Employee.designation;

    });

  }

  $scope.addMonth = function() {

    $scope.data.PayslipMonth.push({

      net : 0

    });

    setTimeout(function() {

      $('.monthpicker').datepicker({

        format: "yyyy-mm", 

        minViewMode: "months", 

        autoclose: true, 

        pickTime: false

      });

    }, 100);

  }
  
  $scope.removeMonth = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.PayslipMonth.splice(index,1);

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if($scope.data.Payslip.employee_id == undefined || $scope.data.Payslip.employee_id == null || $scope.data.Payslip.employee_id == ''){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    } else if (valid) {

      Select.get({ code: 'payslip-no' }, function(e) {
     
        $scope.data.Payslip.control_no = e.data;

        Payslip.save($scope.data, function(e) {

          if (e.ok) {
      
            $('#save').attr('disabled', true);

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/admin-payslip';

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

app.controller('AdminPayslipViewController', function($scope, $routeParams, DeleteSelected, Payslip, Select, PayslipApprove, PayslipDisapproved) {

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    Payslip.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;
 
    });

  }

  $scope.load(); 

  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approve application ' +  data.control_no + '?', function(e){

      if(e) {

        PayslipApprove.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'Payslip has been approved.'

            });

          }

          window.location = "#/admin-payslip";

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

            PayslipDisapproved.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Payslip has been disapproved.'

                });

                $scope.load();

                window.location = "#/admin-payslip";

              }

            });

          }

        });

      }

    });

  }

  $scope.print = function(id){

    printTable(base + 'print/payslip_request/' + $scope.id);

  } 

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.control_no +' ?', function(c) {

      if (c) {

        Payslip.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/admin-payslip";

          }

        });

      }

    });

  } 

});

app.controller('AdminPayslipEditController', function($scope, $routeParams, Payslip,Employee, Select) {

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

    Payslip : {},

    PayslipMonth : []

  }

  // load

  $scope.load = function() {

    Payslip.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      Select.get({ code: 'self-payroll-no',employeeId : $scope.data.Payslip.employee_id }, function(e) {
     
        $scope.payrollRecords = e.data;

      });

      setTimeout(function() {

        $('.monthpicker').datepicker({

          format: "yyyy-mm", 

          minViewMode: "months", 

          autoclose: true, 

          pickTime: false

        });

      }, 100);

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

    $scope.data.Payslip.employee_id = $scope.employee.id;

    $scope.data.Payslip.employee_name = $scope.employee.name;

    $scope.data.Payslip.emp_num = $scope.employee.code;

    Select.get({ code: 'self-payroll-no',employeeId : $scope.data.Payslip.employee_id }, function(e) {
   
      $scope.payrollRecords = e.data;

    });

    Employee.get({ id: $scope.data.Payslip.employee_id }, function(response) {

      $scope.data.Payslip.contact = response.data.Employee.contact_no; 

      $scope.data.Payslip.position = response.data.PlantillaPosition.name;

      $scope.data.Payslip.designation = response.data.Employee.designation;

    });

  }

  $scope.addMonth = function() {

    $scope.data.PayslipMonth.push({

      net : 0

    });

    setTimeout(function() {

      $('.monthpicker').datepicker({

        format: "yyyy-mm", 

        minViewMode: "months", 

        autoclose: true, 

        pickTime: false

      });

    }, 100);

  }
  
  $scope.removeMonth = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.PayslipMonth.splice(index,1);

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if($scope.data.Payslip.employee_id == undefined || $scope.data.Payslip.employee_id == null || $scope.data.Payslip.employee_id == ''){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    } else if (valid) {

      Payslip.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });
      
          $('#save').attr('disabled', true);

          window.location = '#/admin-payslip';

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

