app.controller('DisbursementVoucherController', function($scope, $timeout,DisbursementVoucher) {

  $scope.today = Date.parse('today').toString('mm-dd-yyyy');

  $('.datepicker').datepicker({format: 'mm-dd-yyyy', autoclose: true});

  modalMaxHeight();

  // load all entries

  $scope.load = function(options){

    options = typeof options !== 'undefined' ?  options : {};

    DisbursementVoucher.query(options,function(e) {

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

        DisbursementVoucher.remove({ id: entry.id }, function(e){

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

    printTable(base + 'print/voucher/' + id);

  }

  $scope.printIndex = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/print_accounting_entry?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/print_accounting_entry?print=1');

    }

  }

    $scope.printIndexCheck = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/check_vouchers?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/check_vouchers?print=1');

    }

  }

});

app.controller('DisbursementVoucherAddController', function($scope, $timeout, DisbursementVoucher, Select) {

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

    AccountingEntry: {

      date : $scope.today

    },

    AccountingEntrySub: []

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

    }

  }

  $scope.getTotalAmount = function(recordId) {

    $scope.data.AccountingEntrySub = [];

    Select.get({ code: 'get-payroll-accounting',record_id: recordId,type_of_remmitance: $scope.data.AccountingEntry.type_of_remmitance },function(e) {

      $scope.data.AccountingEntry.payroll_record_id = e.data.payroll_record_id;

      $scope.data.AccountingEntry.name = e.data.charge_to;

      $scope.data.AccountingEntry.explanation = e.data.description;

      $scope.data.AccountingEntry.amount = e.data.amount;

      if(e.data.entry.length > 0){

        $.each(e.data.entry, function(i,entry){

          $scope.aentry = entry;

          $scope.getAccountName(entry.account_id);

          $scope.data.AccountingEntrySub.push($scope.aentry);

        });

      }

    });

  }

  // add accounting entry sub

  $scope.newEntry = function() {

    $scope.aentry = { 

      account_id : null, 

      debit: 0, 

      credit: 0 

    };

    $('#new-entry-modal').modal('show');

  }

  $scope.addEntry = function() {

    $scope.aentry.debit = number_format($scope.aentry.debit, 2, '.', '');

    $scope.aentry.credit = number_format($scope.aentry.credit, 2, '.', '');

    if ($scope.aentry.account_id == null) {

      $.gritter.add({

        title: 'Warning!',

        text:  'Please select an account.'

      });

    } else if (isNaN($scope.aentry.debit) || isNaN($scope.aentry.credit)) {

      $.gritter.add({

        title: 'Warning!',

        text:  'Please enter a valid debit amount.'

      });

    } else if ($scope.aentry.debit == 0 && $scope.aentry.credit == 0) {

      $.gritter.add({

        title: 'Warning!',

        text:  'Please enter a valid amount.'

      });

    } else if ($scope.aentry.debit > 0 && $scope.aentry.credit > 0) {

      $.gritter.add({

        title: 'Warning!',

        text:  'Please enter a valid amount.'

      });

    } else {

      $scope.getAccountName($scope.aentry.account_id);

      $scope.data.AccountingEntrySub.push($scope.aentry);

      $('#new-entry-modal').modal('hide');

    }

  }

  $scope.removeRow = function(indx,data) {

    $scope.data.AccountingEntrySub.splice(indx,1);

  }

  $scope.getAccountName = function(id) {

    $.each($scope.accounts, function(i,accts) {

      if (accts.id == id){

        $scope.aentry.name = accts.name;

        $scope.aentry.code = accts.code;
      
      }

    }); 

  }

  // save accounting entry

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    // check if entry is balance

    notBalance = false; 

    totalDebit  = 0; 

    totalCredit = 0;

    for (i in $scope.data.AccountingEntrySub) {

      totalDebit  += parseFloat($scope.data.AccountingEntrySub[i].debit);

      totalCredit += parseFloat($scope.data.AccountingEntrySub[i].credit);

    }

    $scope.data.AccountingEntry.amount = number_format($scope.data.AccountingEntry.amount, 2, '.', '');

    if (parseFloat(totalDebit).toFixed(2) != parseFloat(totalCredit).toFixed(2))

      notBalance = true;

    // check if entry is valid

    if(valid) {

      if ($scope.data.AccountingEntry.amount <= 0) {

        $.gritter.add({

          title: 'Warning!',

          text:  'Please enter a valid transaction amount.'

        });

      } else if ($scope.data.AccountingEntrySub.length <= 0) {

        $.gritter.add({

          title: 'Warning!',

          text:  'Please add account entry to save.'

        });

      } else if (notBalance) {

        $.gritter.add({

          title: 'Warning!',

          text:  'Please enter a balance entry.'

        });

      }else {

        $('#submit').attr('disabled', true);

        // save accounting entry

        DisbursementVoucher.save($scope.data, function(res) {

          if(res.ok){

            $.gritter.add({ 

              title: 'Successful!', 

              text: 'Disbursement Voucher has been saved.' 

            });

            $('#submit').removeAttr('disabled');

            window.location = '#/disbursement-voucher';

          } else {

            $.gritter.add({ 

              title: 'Warning!', 

              text: 'Disbursement Voucher cannot be saved this time.' 

            });

            $('#submit').attr('disabled', false);

          }

        });

      }

    }

  }

});

app.controller('DisbursementVoucherEditController', function($scope, $timeout, $routeParams, DisbursementVoucher, Select) {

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

    AccountingEntry: {

      date : $scope.today

    },

    AccountingEntrySub: []

  };

  Select.get({ code: 'accounts'}, function(e) { 

    $scope.accounts = e.data; 

  });

  // load data

  $scope.load = function(){

    DisbursementVoucher.get({ id: $routeParams.id },function(e) {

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

    }

  }

  $scope.getTotalAmount = function(recordId) {

    $scope.data.AccountingEntrySub = [];

    Select.get({ code: 'get-payroll-accounting',record_id: recordId,type_of_remmitance: $scope.data.AccountingEntry.type_of_remmitance },function(e) {

      $scope.data.AccountingEntry.payroll_record_id = e.data.payroll_record_id;

      $scope.data.AccountingEntry.amount = e.data.amount;

      $scope.data.AccountingEntry.name = e.data.charge_to;

      $scope.data.AccountingEntry.explanation = e.data.description;

      if(e.data.entry.length > 0){

        $.each(e.data.entry, function(i,entry){

          $scope.aentry = entry;

          $scope.getAccountName(entry.account_id);

          $scope.data.AccountingEntrySub.push($scope.aentry);

        });

      }

    });

  }

  // add accounting entry sub

  $scope.newEntry = function() {

    $scope.aentry = { 

      account_id : null, 

      debit: 0, 

      credit: 0 

    };

    $('#new-entry-modal').modal('show');

  }

  $scope.addEntry = function() {

    $scope.aentry.debit = number_format($scope.aentry.debit, 2, '.', '');

    $scope.aentry.credit = number_format($scope.aentry.credit, 2, '.', '');

    if ($scope.aentry.account_id == null) {

      $.gritter.add({

        title: 'Warning!',

        text:  'Please select an account.'

      });

    } else if (isNaN($scope.aentry.debit) || isNaN($scope.aentry.credit)) {

      $.gritter.add({

        title: 'Warning!',

        text:  'Please enter a valid debit amount.'

      });

    } else if ($scope.aentry.debit == 0 && $scope.aentry.credit == 0) {

      $.gritter.add({

        title: 'Warning!',

        text:  'Please enter a valid amount.'

      });

    } else if ($scope.aentry.debit > 0 && $scope.aentry.credit > 0) {

      $.gritter.add({

        title: 'Warning!',

        text:  'Please enter a valid amount.'

      });

    } else {

      $scope.getAccountName($scope.aentry.account_id);

      $scope.data.AccountingEntrySub.push($scope.aentry);

      $('#new-entry-modal').modal('hide');

    }

  }

  $scope.removeRow = function(indx,data) {

    $scope.data.AccountingEntrySub.splice(indx,1);

  }

  $scope.getAccountName = function(id) {

    $.each($scope.accounts, function(i,accts) {

      if (accts.id == id){

        $scope.aentry.name = accts.name;

        $scope.aentry.code = accts.code;
      
      }

    }); 

  }

  // save accounting entry

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    // check if entry is balance

    notBalance = false; 

    totalDebit  = 0; 

    totalCredit = 0;

    for (i in $scope.data.AccountingEntrySub) {

      totalDebit  += parseFloat($scope.data.AccountingEntrySub[i].debit);

      totalCredit += parseFloat($scope.data.AccountingEntrySub[i].credit);

    }

    $scope.data.AccountingEntry.amount = number_format($scope.data.AccountingEntry.amount, 2, '.', '');

    if (parseFloat(totalDebit).toFixed(2) != parseFloat(totalCredit).toFixed(2))

      notBalance = true;

    // check if entry is valid

    if(valid) {

      if ($scope.data.AccountingEntry.amount <= 0) {

        $.gritter.add({

          title: 'Warning!',

          text:  'Please enter a valid transaction amount.'

        });

      } else if ($scope.data.AccountingEntrySub.length <= 0) {

        $.gritter.add({

          title: 'Warning!',

          text:  'Please add account entry to save.'

        });

      } else if (notBalance) {

        $.gritter.add({

          title: 'Warning!',

          text:  'Please enter a balance entry.'

        });

      } else {

        save = true;

        DisbursementVoucher.save({ id: $routeParams.id } ,$scope.data, function(e) {

          if(e.ok){

            $.gritter.add({ 

              title: 'Successful!', 

              text: 'Disbursement Voucher has been saved.' 

            });

            $('#submit').removeAttr('disabled');

            window.location = '#/disbursement-voucher';

          } else {

            $.gritter.add({ 

              title: 'Warning!', 

              text: 'Disbursement Voucher cannot be saved this time.' 

            });

            $('#submit').attr('disabled', false);

          }

        });

      }

    }

  }

});

app.controller('DisbursementVoucherViewController', function($scope, $timeout, DisbursementVoucher, Select, $routeParams) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  $scope.data.FundCluster = [];

  $scope.data.EntityName = [];

  $scope.data.AccountingEntrySub = {};

  // load 

  $scope.load = function() {

    DisbursementVoucher.get({ id: $scope.id}, function(e) {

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

     printTable(base + 'print/per_payroll_request/'+$scope.data.AccountingEntry.pay_gen_id);

  }

  $scope.printGenOrs = function() {

     printTable(base + 'print/salary_ors/'+$scope.id);

  }

  $scope.printGenVoucher = function() {

     printTable(base + 'print/salary_dv/'+$scope.id);

  }

  //incentives

  $scope.printIncentive = function() {

     printTable(base + 'print/per_payroll_request_incentive/'+$scope.data.AccountingEntry.pay_gen_id);

  }

  $scope.printIncentiveOrs = function() {

    printTable(base + 'print/incentive_ors/'+$scope.id);

  }

  $scope.printIncentiveVoucher = function() {

    printTable(base + 'print/incentive_dv/'+$scope.id);

  }

  //step increment

  $scope.printStep = function() {

     printTable(base + 'print/per_payroll_request_nosi/'+$scope.data.AccountingEntry.pay_gen_id);

  }

  $scope.printStepOrs = function() {

    printTable(base + 'print/nosi_ors/'+$scope.id);

  }

  $scope.printStepVoucher = function() {

    printTable(base + 'print/nosi_dv/'+$scope.id);

  }


  //PROMOTION

  $scope.printPromotion = function() {

     printTable(base + 'print/per_payroll_request_promotion/'+$scope.data.AccountingEntry.pay_gen_id);

  }

  $scope.printPromotionOrs = function() {

    printTable(base + 'print/promotion_ors/'+$scope.id);

  }

  $scope.printPromotionVoucher = function() {

    printTable(base + 'print/promotion_dv/'+$scope.id);

  }

  //MONETIZATION

  $scope.printMoney = function() {

     printTable(base + 'print/per_payroll_request_money/'+$scope.data.AccountingEntry.pay_gen_id);

  }

  $scope.printMoneyOrs = function() {

    printTable(base + 'print/monetization_ors/'+$scope.id);

  }

  $scope.printMoneyVoucher = function() {

    printTable(base + 'print/monetization_dv/'+$scope.id);

  }

  //PERA

  $scope.printPera = function() {

     printTable(base + 'print/per_payroll_request_pera/'+$scope.data.AccountingEntry.pay_gen_id);

  }

  $scope.printPeraOrs = function() {

    printTable(base + 'print/pera_ors/'+$scope.id);

  }

  $scope.printPeraVoucher = function() {

    printTable(base + 'print/pera_dv/'+$scope.id);

  }

  //RATA

  $scope.printRata = function() {

     printTable(base + 'print/per_payroll_request_rata/'+$scope.data.AccountingEntry.pay_gen_id);

  }

  $scope.printRataOrs = function() {

    printTable(base + 'print/rata_ors/'+$scope.id);

  }

  $scope.printRataVoucher = function() {

    printTable(base + 'print/rata_dv/'+$scope.id);

  }

  $scope.printClothing = function() {

     printTable(base + 'print/per_payroll_request_all/'+$scope.data.AccountingEntry.pay_gen_id);

  }

  $scope.printClothingOrs = function() {

    printTable(base + 'print/pera_ors/'+$scope.id);

  }

  $scope.printClothingVoucher = function() {

    printTable(base + 'print/clothing_dv/'+$scope.id);

  }

  $scope.printOvertime = function() {

     printTable(base + 'print/per_payroll_request_ot/'+$scope.data.AccountingEntry.pay_gen_id);

  }

  $scope.printOvertimeOrs = function() {

    printTable(base + 'print/overtime_ors/'+$scope.id);

  }

  $scope.printOvertimeVoucher = function() {

    printTable(base + 'print/overtime_dv/'+$scope.id);

  }

  //EXTRA

  $scope.printExtra = function() {

     printTable(base + 'print/per_payroll_request_all/'+$scope.data.AccountingEntry.pay_gen_id);

  }

  $scope.printExtraOrs = function() {

    printTable(base + 'print/extra_ors/'+$scope.id);

  }

  $scope.printExtraVoucher = function() {

    printTable(base + 'print/extra_dv/'+$scope.id);

  }

  $scope.printAllowances = function() {

    printTable(base + 'print/per_payroll_request_all/'+$scope.data.AccountingEntry.pay_gen_id);

  }

  $scope.printAllowanceVoucher = function() {

    printTable(base + 'print/allowance_dv/'+$scope.id);

  }

  $scope.printBonus = function() {

    printTable(base + 'print/per_payroll_request_all/'+$scope.data.AccountingEntry.pay_gen_id);

  }

  $scope.printBonusVoucher = function() {

    printTable(base + 'print/bonus_dv/'+$scope.id);

  }

  $scope.printCheckVoucher = function() {

    printTable(base + 'print/check_voucher/'+$scope.id);

  }  

});
