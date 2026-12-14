app.controller('OrsController', function($scope, $timeout,Ors) {

  $scope.today = Date.parse('today').toString('mm-dd-yyyy');

  $('.datepicker').datepicker({format: 'mm-dd-yyyy', autoclose: true});

  modalMaxHeight();

  // load all entries

  $scope.load = function(options){

    options = typeof options !== 'undefined' ?  options : {};

    Ors.query(options,function(e) {

      $scope.entries = e.data;

      $scope.conditionsPrint = e.conditionsPrint;

      // paginator

      $scope.paginator  = e.paginator;

      $scope.pages = paginator($scope.paginator, 5);

    });

  }

  $scope.reload = function(options){

    $scope.searchTxt = '';

    $scope.search = {};

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

    $scope.advanceSearch = false;

    $scope.load();

  }

  $scope.load();

  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0){

      $scope.load({

        search: search,

        date : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate

      });

    }else{

      $scope.load({

        date : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate

      });

    }

  }

  $scope.advanceSearch = false;

  $scope.advance_search = function() {

    $scope.search = {};

    $scope.advanceSearch = false;

    $('.monthpicker').datepicker({

      format: 'MM',

      autoclose: true,

      minViewMode: 'months',

      maxViewMode: 'months'

    });

    $('.input-daterange').datepicker({

      format: 'mm-dd-yyyy'

    });

    $('.datepicker').datepicker('setDate', '');

    $('.monthpicker').datepicker('setDate', '');

    $('.input-daterange').datepicker('setDate', '');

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

    } else if (search.filterBy == 'date') {

      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');

    } else if (search.filterBy == 'month') {

      date = $('.monthpicker').datepicker('getDate');

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;

      $scope.startDate = year + '-' + month + '-01';

      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

    }

    else if (search.filterBy == 'this-month') {

      date = new Date();

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;

      $scope.startDate = year + '-' + month + '-01';

      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

    } else if (search.filterBy == 'custom-range') {

      $scope.startDate = search.startDate;

      $scope.endDate = search.endDate;

    } 

    $scope.load({

      date: $scope.dateToday,

      startDate: $scope.startDate,

      endDate: $scope.endDate

    });

    $('#advance-search-modal').modal('hide');

  }

  // remove entry

  $scope.remove = function(indx,entry) {

    bootbox.confirm('Are you sure you want to delete \"' + entry.explanation + '\"?', function(b) {

      if(b){

        Ors.remove({ id: entry.id }, function(e){

          if(e.response){

            $timeout(function() {

              $scope.entries.splice(indx,1);

              $.gritter.add({ title: 'Successful!', text: e.message });

            }, 10);

          }

        });

      } 

    });

  }

  $scope.print = function(id) {

    printTable(base + 'print/ors/' + id);

  }

  $scope.printIndex = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/print_ors?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/print_ors?print=1');

    }

  }

});

app.controller('OrsAddController', function($scope, $timeout, Ors, Select) {

  $('.datepicker').datepicker({ 

    format: 'mm/dd/yyyy', 

    autoclose: true 

  });

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker('setDate', $scope.today);

  $('#form').validationEngine('attach');

  modalMaxHeight();

  // initialize entry data

  $scope.data = {

    Ors: {

      date : $scope.today

    },

  };

  Select.get({ code: 'accounts'}, function(e) { 

    $scope.accounts = e.data; 

  });

  $scope.getPayroll = function(type_of_remmitance = null){

    if(type_of_remmitance !== null && type_of_remmitance !== ''){

      Select.get({code: 'payroll-generation-data'}, function(e) {

        $scope.payrollRecords = e.data;

      }); 

    }else{

      $scope.payrollRecords = [];

      $scope.data.AccountingEntrySub = [];

      $scope.data.Ors.amount = 0;

      $scope.data.Ors.pay_gen_id = null;

      $scope.data.Ors.cutoff = null;

    }

  }

  $scope.getTotalAmount = function(recordId) {

    $scope.data.AccountingEntrySub = [];

    Select.get({ code: 'get-payroll-accounting',record_id: $scope.data.Ors.pay_gen_id,type_of_remmitance: $scope.data.Ors.type_of_remmitance,cutoff: $scope.data.Ors.cutoff },function(e) {

      $scope.data.Ors.payroll_record_id = e.data.payroll_record_id;

      $scope.data.Ors.name = e.data.charge_to;

      $scope.data.Ors.explanation = e.data.description;

      $scope.data.Ors.amount = e.data.amount;

    });

  }

  // save accounting entry

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if(valid) {

      $('#submit').attr('disabled', true);

      // save accounting entry

      Ors.save($scope.data, function(res) {

        if(res.ok){

          $.gritter.add({ 

            title: 'Successful!', 

            text: res.msg 

          });

          $('#submit').removeAttr('disabled');

          window.location = '#/ors';

        } else {

          $.gritter.add({ 

            title: 'Warning!', 

            text: res.msg 

          });

          $('#submit').attr('disabled', false);

        }

      });

    }

  }

});

app.controller('OrsEditController', function($scope, $timeout, $routeParams, Ors, Select) {

  $('.datepicker').datepicker({ 

    format: 'mm/dd/yyyy', 

    autoclose: true 

  });

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker('setDate', $scope.today);

  $('#form').validationEngine('attach');

  modalMaxHeight();

  // initialize entry data

  $scope.data = {

    Ors : {

      date : $scope.today

    },

  };

  Select.get({ code: 'accounts'}, function(e) { 

    $scope.accounts = e.data; 

  });

  // load data

  $scope.load = function(){

    Ors.get({ id: $routeParams.id },function(e) {

      $scope.data = e.data;

      Select.get({code: 'payroll-generation-data'}, function(e) {

        $scope.payrollRecords = e.data;

      });

    });

  }

  $scope.load();

  $scope.getPayroll = function(type_of_remmitance = null){

    if(type_of_remmitance !== null && type_of_remmitance !== ''){

      Select.get({code: 'payroll-generation-data'}, function(e) {

        $scope.payrollRecords = e.data;

      }); 

    }else{

      $scope.payrollRecords = [];

      $scope.data.AccountingEntrySub = [];

      $scope.data.Ors.amount = 0;

      $scope.data.Ors.pay_gen_id = null;

      $scope.data.Ors.cutoff = null;

    }

  }

  $scope.getTotalAmount = function(recordId) {

    $scope.data.AccountingEntrySub = [];

    Select.get({ code: 'get-payroll-accounting',record_id: $scope.data.Ors.pay_gen_id,type_of_remmitance: $scope.data.Ors.type_of_remmitance,cutoff: $scope.data.Ors.cutoff },function(e) {

      $scope.data.Ors.payroll_record_id = e.data.payroll_record_id;

      $scope.data.Ors.amount = e.data.amount;

      $scope.data.Ors.name = e.data.charge_to;

      $scope.data.Ors.explanation = e.data.description;

    });

  }

  // save accounting entry

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if(valid) {

      Ors.save({ id: $routeParams.id } ,$scope.data, function(e) {

        if(e.ok){

          $.gritter.add({ 

            title: 'Successful!', 

            text : e.msg

          });

          $('#submit').removeAttr('disabled');

          window.location = '#/ors';

        } else {

          $.gritter.add({ 

            title: 'Warning!', 

            text : e.msg

          });

          $('#submit').attr('disabled', false);

        }

      });

    }

  }

});

app.controller('OrsViewController', function($scope, $timeout, Ors, Select, $routeParams) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  $scope.data.FundCluster = [];

  $scope.data.EntityName = [];

  $scope.data.AccountingEntrySub = {};

  // load 

  $scope.load = function() {

    Ors.get({ id: $scope.id}, function(e) {

      $scope.data = e.data;

      $scope.total = e.total;

    });

  }

  $scope.load();

  $scope.print = function(id) {

    printTable(base + 'print/voucher/' + id);

  }

  //land bank salary loan

  $scope.printList = function() {

     printTable(base + 'print/per_payroll_request_list/'+$scope.id);

  }

  $scope.printVoucher = function() {

     printTable(base + 'print/per_payroll_request_voucher/'+$scope.id);

  }

  $scope.printTnlecoList = function() {

     printTable(base + 'print/per_payroll_request_tnleco_list/'+$scope.id);

  }

  $scope.printTnlecoVoucher = function() {

    printTable(base + 'print/per_payroll_request_tnleco_voucher/'+$scope.id);

  }

  //salary

  $scope.printGenPayroll = function() {

     printTable(base + 'print/per_payroll_request/'+$scope.data.Ors.pay_gen_id);

  }

  $scope.printGenOrs = function() {

    if($scope.data.Ors.cutoff == 'FIRST CUT-OFF'){
        
      printTable(base + 'print/salary_ors/'+$scope.id);

    }else{

       printTable(base + 'print/salary_2ors/'+$scope.id);

    }

  }

  //incentives

  $scope.printIncentive = function() {

     printTable(base + 'print/per_payroll_request_incentive/'+$scope.data.Ors.pay_gen_id);

  }

  $scope.printIncentiveOrs = function() {

    printTable(base + 'print/incentive_ors/'+$scope.id);

  }

  $scope.printIncentiveVoucher = function() {

    printTable(base + 'print/incentive_dv/'+$scope.id);

  }

  //step increment

  $scope.printStep = function() {

     printTable(base + 'print/per_payroll_request_nosi/'+$scope.data.Ors.pay_gen_id);

  }

  $scope.printStepOrs = function() {

    printTable(base + 'print/nosi_ors/'+$scope.id);

  }

  $scope.printStepVoucher = function() {

    printTable(base + 'print/nosi_dv/'+$scope.id);

  }


  //PROMOTION

  $scope.printPromotion = function() {

     printTable(base + 'print/per_payroll_request_promotion/'+$scope.data.Ors.pay_gen_id);

  }

  $scope.printPromotionOrs = function() {

    printTable(base + 'print/promotion_ors/'+$scope.id);

  }

  $scope.printPromotionVoucher = function() {

    printTable(base + 'print/promotion_dv/'+$scope.id);

  }

  //MONETIZATION

  $scope.printMoney = function() {

     printTable(base + 'print/per_payroll_request_money/'+$scope.data.Ors.pay_gen_id);

  }

  $scope.printMoneyOrs = function() {

    printTable(base + 'print/monetization_ors/'+$scope.id);

  }

  $scope.printMoneyVoucher = function() {

    printTable(base + 'print/monetization_dv/'+$scope.id);

  }

  //PERA

  $scope.printPera = function() {

     printTable(base + 'print/per_payroll_request_all/'+$scope.data.Ors.pay_gen_id);

  }

  $scope.printPeraOrs = function() {

    printTable(base + 'print/pera_ors/'+$scope.id);

  }

  $scope.printPeraVoucher = function() {

    printTable(base + 'print/pera_dv/'+$scope.id);

  }

  //RATA

  $scope.printRata = function() {

     printTable(base + 'print/per_payroll_request_all/'+$scope.data.Ors.pay_gen_id);

  }

  $scope.printRataOrs = function() {

    printTable(base + 'print/rata_ors/'+$scope.id);

  }

  $scope.printRataVoucher = function() {

    printTable(base + 'print/rata_dv/'+$scope.id);

  }

  $scope.printClothing = function() {

     printTable(base + 'print/per_payroll_request_all/'+$scope.data.Ors.pay_gen_id);

  }

  $scope.printClothingOrs = function() {

    printTable(base + 'print/pera_ors/'+$scope.id);

  }

  $scope.printClothingVoucher = function() {

    printTable(base + 'print/clothing_dv/'+$scope.id);

  }

  $scope.printOvertime = function() {

     printTable(base + 'print/per_payroll_request_ot/'+$scope.data.Ors.pay_gen_id);

  }

  $scope.printOvertimeOrs = function() {

    printTable(base + 'print/overtime_ors/'+$scope.id);

  }

  $scope.printOvertimeVoucher = function() {

    printTable(base + 'print/overtime_dv/'+$scope.id);

  }

  //EXTRA

  $scope.printExtra = function() {

     printTable(base + 'print/per_payroll_request_all/'+$scope.data.Ors.pay_gen_id);

  }

  $scope.printExtraOrs = function() {

    printTable(base + 'print/extra_ors/'+$scope.id);

  }

  $scope.printExtraVoucher = function() {

    printTable(base + 'print/extra_dv/'+$scope.id);

  }

  //SUBSISTENCE

  $scope.printSubsistence = function() {

     printTable(base + 'print/per_payroll_request_subsistence_list/'+$scope.data.Ors.pay_gen_id);

  }

  $scope.printSubsistenceOrs = function() {

    printTable(base + 'print/subsistence_ors/'+$scope.id);

  }

});
