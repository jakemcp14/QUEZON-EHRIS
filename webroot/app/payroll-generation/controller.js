app.controller('PayrollGenerationController', function($scope, $routeParams, PayrollRequest, Select) {
 
  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });
  
  Select.get({ code: 'bank-coas' },function(e) {

    $scope.bank_coas = e.data;

  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PayrollRequest.query(options, function(e) {

      if (e.ok) {

        $scope.payrolls = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();
 
  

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
    

      printTable(base + 'print/payroll_request?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/payroll_request?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        PayrollRequest.remove({ id: data.id }, function(e) {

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

app.controller('PayrollGenerationAddController', function($scope, $routeParams,PayrollRequest, Select, Employee) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });
 
  $scope.data = {

    PayrollRequest : {

      date : $scope.today

    } 

  }   

  Select.get({code: 'payroll-records-regular'}, function(e) {

    $scope.payrollRecords = e.data;

  }); 

  // employee selection

  Select.get({ code: 'employees' },function(e) {

    $scope.employees = e.data;

  }); 
 
  Select.get({ code: 'payroll-generation-code' },function(e) {

    $scope.data.PayrollRequest.code = e.data;

  });

  $scope.getTotalAmount = function(recordId) {

    Select.get({ code: 'get-payroll',record_id: recordId },function(e) {

      $scope.data.PayrollRequest.amount = e.data.amount;

    });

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

      name : employee.code + ' - ' + employee.name + ' - ('+ employee.type +')'

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.data.PayrollRequest.employee_id = $scope.employee.id;

    $scope.data.PayrollRequest.employeeNumber = $scope.employee.code;

    $scope.data.PayrollRequest.employee_name = $scope.employee.name;

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      if($scope.data.PayrollRequest.employee_id !== undefined && $scope.data.PayrollRequest.employee_id !== null && $scope.data.PayrollRequest.employee_id !== undefined){

        $('#save').attr('disabled', true);

        Select.get({ code: 'payroll-generation-code' },function(e) {

          $scope.data.PayrollRequest.code = e.data;

          PayrollRequest.save($scope.data, function(e) {

            if (e.ok) {

              $.gritter.add({

                title: 'Successful!',

                text: e.msg

              });

              window.location = '#/payroll-generation';

            } else {

              $.gritter.add({

                title: 'Warning!',

                text: e.msg

              });

            }

          });

        });

      }else{

        $.gritter.add({

          title: 'Warning!',

          text: 'Please select employee to proceed.'

        });

      } 

    }

  }
     
});

app.controller('PayrollGenerationEditController', function($scope,$routeParams,PayrollRequest, Select, Employee) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });
 
  $scope.data = {

    PayrollRequest : {

      date : $scope.today

    } 

  }   

  // employee selection

  Select.get({ code: 'employees' },function(e) {

    $scope.employees = e.data;

  }); 
  
  // load
  $scope.load = function() {

    PayrollRequest.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      Select.get({code: 'payroll-records-regular',payroll_id : $scope.data.PayrollRequest.payroll_record_id }, function(e) {

        $scope.payrollRecords = e.data;

      }); 

    });


  }

  $scope.load();

  $scope.getTotalAmount = function(recordId) {

    Select.get({ code: 'get-payroll',record_id: recordId },function(e) {

      $scope.data.PayrollRequest.amount = e.data.amount;

    });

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

      name : employee.code + ' - ' + employee.name + ' - ('+ employee.type +')'

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.data.PayrollRequest.employee_id = $scope.employee.id;

    $scope.data.PayrollRequest.employeeNumber = $scope.employee.code;

    $scope.data.PayrollRequest.employee_name = $scope.employee.name;

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      if($scope.data.PayrollRequest.employee_id !== undefined && $scope.data.PayrollRequest.employee_id !== null && $scope.data.PayrollRequest.employee_id !== undefined){

        $('#save').attr('disabled', true);

        PayrollRequest.save({ id: $scope.id } ,$scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            window.location = '#/payroll-generation';

          } else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }else{

        $.gritter.add({

          title: 'Warning!',

          text: 'Please select employee to proceed.'

        });

      } 

    }

  }

});

app.controller('PayrollGenerationViewController', function($scope, $routeParams,Select, PayrollRequest,PayrollRequestApprove,PayrollRequestDispprove) {

  $scope.id = $routeParams.id;

  Select.get({ code: 'bank-coas' },function(e) {

    $scope.bank_coas = e.data;

  });

  // load 
  $scope.load = function() {

    PayrollRequest.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.total = e.total;

    });

  }

  $scope.load();

  $scope.getRataAmount = function(sub) {

    var total = 0;

    if (sub && sub.Employee && sub.Employee.Allowance) {

      angular.forEach(sub.Employee.Allowance, function (allow) {

        angular.forEach(allow.AllowanceSub, function (as) {

          if (as.type && as.type.toUpperCase() === 'RATA') {

            total += parseFloat(as.amount) || 0;

          }

        });

      });

    }

    return total;

  }

  $scope.getPeraAmount = function(sub) {

    var total = 0;

    if (sub && sub.Employee && sub.Employee.Allowance) {

      angular.forEach(sub.Employee.Allowance, function (allow) {

        angular.forEach(allow.AllowanceSub, function (as) {

          if (as.type && as.type.toUpperCase() === 'PERA') {

            total += parseFloat(as.amount) || 0;

          }

        });

      });

    }

    return total;

  }

  $scope.getTotalRata = function(subs) {

    var total = 0;

    angular.forEach(subs, function (sub) {

      total += $scope.getRataAmount(sub);

    });

    return total;

  }

  $scope.getTotalPera = function(subs) {

    var total = 0;

    angular.forEach(subs, function (sub) {

      total += $scope.getPeraAmount(sub);

    });

    return total;

  }

  $scope.print = function() {

     printTable(base + 'print/per_payroll_request/'+$scope.id);

  }

  $scope.export = function() {

     printTable(base + 'print/per_payroll_request_export/'+$scope.id);

  }

  $scope.printFirst = function() {

     printTable(base + 'print/land_bank_first/'+$scope.id);

  }

  $scope.printSecond = function() {

     printTable(base + 'print/land_bank_second/'+$scope.id);

  }

  $scope.exportFirst = function() {

    bootbox.confirm('Are you sure you want to export first cut-off?', function(b) {

      if (b) {
    
        printTable(base + 'print/land_bank_csv_first/'+$scope.id);

      }

    });

  }

  $scope.exportSecond = function() {

    bootbox.confirm('Are you sure you want to export second cut-off?', function(b) {

      if (b) {

        printTable(base + 'print/land_bank_csv_second/'+$scope.id);

      }

    });

  }



  $scope.printOvertime = function() {

     printTable(base + 'print/per_payroll_request_ot/'+$scope.id);

  }

  $scope.exportOvertime = function() {

    bootbox.confirm('Are you sure you want to export first cut-off?', function(b) {

      if (b) {
    
        printTable(base + 'print/per_payroll_request_ot_export/'+$scope.id);

      }

    });

  }

  $scope.printOther = function() {

     printTable(base + 'print/land_bank_ot/'+$scope.id);

  }

  $scope.exportOther = function() {

    bootbox.confirm('Are you sure you want to export first cut-off?', function(b) {

      if (b) {
    
        printTable(base + 'print/land_bank_csv_ot/'+$scope.id);

      }

    });

  }

  $scope.printAllowance = function() {

    if($scope.data.PayrollRecord.pay_type_value == 'PERA'){

      printTable(base + 'print/per_payroll_request_pera/'+$scope.id);

    }else{

      printTable(base + 'print/per_payroll_request_all/'+$scope.id);

    }

  }

  $scope.exportAllowance = function() {

    bootbox.confirm('Are you sure you want to export first cut-off?', function(b) {

      if (b) {

        if($scope.data.PayrollRecord.pay_type_value == 'PERA'){

          printTable(base + 'print/per_payroll_request_pera_export/'+$scope.id);

        }else{

          printTable(base + 'print/per_payroll_request_all_export/'+$scope.id);  

        }
  
      }

    });

  }


  $scope.printRataAllowance = function() {

     printTable(base + 'print/per_payroll_request_rata/'+$scope.id);

  }

  $scope.exportRataAllowance = function() {

    bootbox.confirm('Are you sure you want to export first cut-off?', function(b) {

      if (b) {
    
        printTable(base + 'print/per_payroll_request_rata_export/'+$scope.id);

      }

    });

  }

  $scope.exportCsvSalary = function() {

     printTable(base + 'print/export_csv_salary/'+$scope.id);

  }

  $scope.exportCsvOvertime = function() {

     printTable(base + 'print/export_csv_overtime/'+$scope.id);

  }

  $scope.exportCsvAllowance = function() {

     printTable(base + 'print/export_csv_allowance/'+$scope.id);

  }

  $scope.printMoney = function() {

     printTable(base + 'print/per_payroll_request_money/'+$scope.id);

  }

  $scope.exportMoney = function() {

    bootbox.confirm('Are you sure you want to export first cut-off?', function(b) {

      if (b) {
    
        printTable(base + 'print/per_payroll_request_money_export/'+$scope.id);

      }

    });

  }

  // INCENTIVES

  $scope.printIncentive = function() {

     printTable(base + 'print/per_payroll_request_incentive/'+$scope.id);

  }

  $scope.exportIncentive = function() {

    bootbox.confirm('Are you sure you want to export?', function(b) {

      if (b) {
    
        printTable(base + 'print/per_payroll_request_incentive_export/'+$scope.id);

      }

    });

  }


  // STEP INCREMENT

  $scope.printNosi = function() {

     printTable(base + 'print/per_payroll_request_nosi/'+$scope.id);

  }

  $scope.exportNosi = function() {

    bootbox.confirm('Are you sure you want to export?', function(b) {

      if (b) {
    
        printTable(base + 'print/per_payroll_request_nosi_export/'+$scope.id);

      }

    });

  }

  // PROMOTION

  $scope.printPromotion = function() {

     printTable(base + 'print/per_payroll_request_promotion/'+$scope.id);

  }

  $scope.exportPromotion = function() {

    bootbox.confirm('Are you sure you want to export?', function(b) {

      if (b) {
    
        printTable(base + 'print/per_payroll_request_promotion_export/'+$scope.id);

      }

    });

  }

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // remove employee
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.code + '?', function(b) {

      if (b) {

        PayrollRequest.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            window.location = '#/payroll-generation';

          }

        });

      }

    });
    
  }

  
  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approve this request ?', function(e){

      if(e) {

        PayrollRequestApprove.update({id:$scope.id}, function(e){

          if(e.ok) { 

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            window.location = '#/payroll-generation'; 

            $('#approval-modal').modal('hide');

          } else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg,

            });

          }   

        });

      }

    });
   
  }

  $scope.final_approve = function() {

    valid = $('#bank_form').validationEngine('validate');

    if (valid) {

      PayrollRequestApprove.update({id:$scope.app.id},$scope.app, function(e){

        if(e.ok) { 

          $scope.load();

          $.gritter.add({

            title: 'Successful!',

            text: e.msg,

          });

          window.location = '#/payroll-generation'; 

          $('#approval-modal').modal('hide');

        } else {

          $.gritter.add({

            title: 'Warning!',

            text: e.msg,

          });

        }   

      });

    }

  }
  
  $scope.disapprove = function(data){

    bootbox.confirm('Are you sure you want to disapprove this request ?', function(e){

      if(e) {

        PayrollRequestDispprove.get({id:data.id}, function(e){

          if(e.response) $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            window.location = '#/payroll-generation';         

        });

      }

    });

  } 

});

