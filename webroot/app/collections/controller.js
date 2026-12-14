app.controller('CollectionController', function($scope, $timeout,Collection) {

  $scope.today = Date.parse('today').toString('yyyy-MM-dd');

  $('.datepicker').datepicker({

    format: 'yyyy-mm-dd',

    autoclose: true,

    todayHighlight: true

  });

  modalMaxHeight();

  // load all entries

  $scope.load = function(options){

    options = typeof options !== 'undefined' ?  options : {};

    Collection.query(options,function(e) {

      $scope.entries = e.data;

      // paginator

      $scope.paginator  = e.paginator;

      $scope.pages = paginator($scope.paginator, 5);

    });

  }

  $scope.advance_search = function() {

    $scope.search = {};

    $scope.advanceSearch = false;

    $('.monthpicker').datepicker({format: 'MM', autoclose: true, minViewMode: 'months',maxViewMode:'months'});

    $('.input-daterange').datepicker({

      format: 'yyyy-mm-dd'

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

    $scope.startDates = null;

    $scope.endDates = null;

    if (search.filterBy == 'today') {

      $scope.dateToday = $scope.today;

      $scope.dateTitle = Date.parse($scope.today).toString('MMMM dd,yyyy');

      $scope.load({

        date: $scope.dateToday

      });

    }else if (search.filterBy == 'date') {

      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');

      $scope.load({

        date: $scope.dateToday

      });

    }else if (search.filterBy == 'month') {

      date = $('.monthpicker').datepicker('getDate');

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;

      $scope.startDate = year + '-' + month + '-01';

      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

      $scope.load({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    }else if (search.filterBy == 'this-month') {

      date = new Date();

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;

      $scope.startDate = year + '-' + month + '-01';

      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

      $scope.load({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    }else if (search.filterBy == 'custom-range') {

      $scope.startDate = search.startDate;

      $scope.endDate = search.endDate;

      $scope.load({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    }

    $('#advance-search-modal').modal('hide');

  } 
  
  $scope.print = function(){

    $date= '';

     if (typeof $scope.searchTxt !== 'undefined' && $scope.searchTxt !== ''){

      printTable(base + 'print/CollectionList?search='+$scope.searchTxt);

    }else if ($scope.advanceSearch) {

      console.log('pasok');

      if ($scope.search.filterBy == 'today') {

        $date = 'date='+ $scope.dateToday;

      } else if ($scope.search.filterBy == 'month') {

        $date = 'startDate='+ $scope.startDate +'&endDate='+$scope.endDate;

      }else if ($scope.search.filterBy == 'this-month') {

        $date = 'startDate='+ $scope.startDate +'&endDate='+$scope.endDate;

      }else if ($scope.search.filterBy == 'custom-range') {

        $date = 'startDate='+ $scope.search.startDate +'&endDate='+$scope.search.endDate;

      }

      printTable(base + 'print/CollectionList?'+ $date);

    } else  {

      printTable(base + 'print/CollectionList');

    }

  }

  $scope.printVoucher = function(id){

    printTable(base + 'print/voucher/'  + id);

  }

  $scope.load();

  $scope.search = function(search) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0) $scope.load({search: search});

    else $scope.load();

  }

  $scope.view = function(entry) {

    $scope.data_entry = entry;

    $('#view-entry-modal').modal('show');

  }

  // $scope.print = function(id) {
  //   // printTable(base + 'print/accounting_entry/' + id);
  //   printTable(base + 'print/voucher/' + id);
  // }

  // remove entry

  $scope.remove = function(indx,entry) {

    bootbox.confirm('Are you sure you want to delete \"' + entry.code + '\"?', function(b) {

      if(b){

        Collection.remove({ id: entry.id }, function(e){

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

});

app.controller('CollectionAddController', function($scope, $timeout, Collection, Select,Account) {

  $('.datepicker').datepicker({ format: 'mm/dd/yyyy', autoclose: true });

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker('setDate', $scope.today);

  $('#form').validationEngine('attach');

  modalMaxHeight();

  // initialize entry data

  $scope.entry = {

    Collection: {},

    CollectionSub: []

  };

  $scope.accounts = [];

  $scope.books = [];

  $scope.member = {};
  
  // select options

  // Select.get({ code: 'accounting-books' }, function(e) { $scope.books = e.data; });

  // Select.get({ code:'members' }, function(e) { $scope.members = e.data; });

  Select.get({ code: 'accounts'}, function(e) { $scope.accounts = e.data; });
  
  $scope.searchMember = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-members';

    options['type'] = 'all';

    Select.query(options, function(e) {

      $scope.members = e.data.result;

      $scope.member = {};
      
      // paginator

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      if ( options['hit'] == 1 ) {

        $("#searched-member-modal").modal('show');

      }

    });

  }
  
  $scope.resetData = function() {

    if ($scope.transactions.selected) {

      $scope.entry.account_id = null;

      // $scope.searchTxt = '';

    } else {

      $scope.entry.name = null;

    }

  }
    
  $scope.computeTotalAmount = function() {

    tot = 0;

    $.each($scope.entry.CollectionSub,function(i,e){

      tot += parseFloat(e.amount);

    });

    $scope.entry.Collection.amount = parseFloat(tot).toFixed(2);

  }

  $scope.aentry = { account: '', code: '', amount: 0 };

  $scope.compute = function(qty){

    if($scope.aentry.amounttmp > 0){

      $scope.aentry.amount = $scope.aentry.amounttmp * qty;

    }

  }

  $scope.getAmount = function(amount){

    $scope.aentry.amounttmp = amount;

  }

  // add accounting entry sub

  $scope.newEntry = function() {

    $scope.aentry = {};

    $scope.account_type_id = null;

    $('#new-entry-modal').modal('show');

  }

  $scope.addEntry = function() {

    if ($scope.aentry.account_id == null) {

      $.gritter.add({

        title: 'Warning!',

        text:  'Please select an account.'

      });

    }

    else if (isNaN($scope.aentry.amount)) {

      $.gritter.add({

        title: 'Warning!',

        text:  'Invalid amount.'

      });

    }else {

      // $scope.getAccountName($scope.aentry.account_id);
      
      $scope.entry.CollectionSub.push($scope.aentry);

      $scope.computeTotalAmount();

      $('#new-entry-modal').modal('hide');

      $scope.aentry = { account_id: null, code: '', amount: 0 }; 

      $scope.account_type_id = null;

    }

  }

  $scope.getAccountName = function(id) {

    Account.get({id:id}, function(e){

    $scope.datasx = e.result.Account;

    $scope.aentry.account_id = $scope.datasx.id;

    $scope.aentry.name = $scope.datasx.name;

    $scope.aentry.code = $scope.datasx.code;

    if($scope.datasx.amount > 0){

      $scope.aentry.amount = $scope.datasx.amount;

    }else{

      $scope.aentry.amount = null;

    }

    // $scope.aentry.amounttmp = $scope.datasx.amount;

    $scope.aentry.amounttmp = $scope.aentry.amount;

    // d($scope.aentry);

    });
    
  }

  // save accounting entry

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    // check if entry is valid

    if(valid) {

      if ($scope.entry.Collection.amount <= 0) {

        $.gritter.add({

          title: 'Warning!',

          text:  'Please enter a valid transaction amount.'

        });

      }else {

        Select.get({code:'payment-code-check',paymentCode : $scope.entry.Collection.code}, function(e){

          if(e.data){

            $('#submit').attr('disabled', true);

            Collection.save($scope.entry, function(res) {

              d(res.ok);

              if(res.ok){

                printTable(base + 'print/voucher/' + res.data.id);
               
                $.gritter.add({ title: 'Successful!', text: 'Collection has been saved.' });

                $('#submit').removeAttr('disabled');

                window.location = '#/collections';

              } else {

                $('#submit').attr('disabled', false);

              }

            });

          }else{

            $.gritter.add({ title: 'Warning!', text: 'Transaction code already exist.' });

            $('#submit').attr('disabled', false);

          }

        })

      }

    }

  }
  
  $scope.get_member_loan = function(member) {

    if (typeof member !== 'null') {

      Select.get({code:'member-loans',memberId: member},function(e) {

        $scope.loans = e.data;

      });

    }  

  }

  // remove accounting entry

  $scope.removeRow = function(indx,data) {

   bootbox.confirm('Are you sure you want to delete accounting entry \"' + data.name + '\"?', function(b) {

    if (b) {

      $timeout(function() {

         $scope.entry.CollectionSub.splice(indx,1);

         $scope.computeTotalAmount();

       }, 10);

      }

    });

  }

});

app.controller('CollectionEditController', function($scope, $timeout, $routeParams, Collection,CollectionSub, Select, Account) {

  $('.datepicker').datepicker({ format: 'mm/dd/yyyy', autoclose: true });

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker('setDate', $scope.today);

  $('#form').validationEngine('attach');

  // initialize entry data

  $scope.entry = {

    Collection: {},

    CollectionSub: []

  };

  $scope.accounts = [];

  $scope.books = [];

  // select options

  // Select.get({ code: 'accounting-books' }, function(e) { $scope.books = e.data; });

  // Select.get({ code:'members' }, function(e) { $scope.members = e.data; });

  Select.get({ code: 'accounts'}, function(e) { $scope.accounts = e.data; });

  // load data

  $scope.load = function(){

    Collection.get({ id: $routeParams.id },function(e) {

      $scope.entry = e.result;

      $scope.code_temp = e.result.Collection.code;

      if (e.result.Collection.member_id != null) {

        Select.get({memberId: e.result.Collection.member_id, code:'member-loans' },function(f) {

          $scope.loans = f.data;

        });

      }
      
    });
    
  }

  $scope.load();

  $scope.computeTotalAmount = function() {

    tot = 0;

    $.each($scope.entry.CollectionSub,function(i,e){

      tot += parseFloat(e.amount);

    });

    $scope.entry.Collection.amount = parseFloat(tot).toFixed(2);

  }

  $scope.compute = function(qty){

    if($scope.aentry.amounttmp > 0){

      $scope.aentry.amount = $scope.aentry.amounttmp * qty;

    }

  }

  $scope.getAmount = function(amount){

    $scope.aentry.amounttmp = amount;

  }

  // add accounting entry sub

  $scope.newEntry = function() {

    $scope.aentry = { account: null, debit: 0, credit: 0 };

    $scope.account_type_id = null;

    $scope.debit = false;

    $scope.credit = false;

    $('#new-entry-modal').modal('show');

  }
  
  $scope.resetData = function() {

    if ($scope.transaction.selected) {

      $scope.entry.Collection.member_id = null;

      $scope.searchTxt = '';

    } else {

      $scope.entry.Collection.name = null;

    }

  }

  $scope.addEntry = function() {

    if ($scope.aentry.account_id == null) {

      $.gritter.add({

        title: 'Warning!',

        text:  'Please select an account.'

      });

    } else {

      $scope.getAccountName($scope.aentry.account_id);

      $scope.entry.CollectionSub.push($scope.aentry);

      $scope.computeTotalAmount();

      $('#new-entry-modal').modal('hide');

      $scope.aentry = { account_id: null, name: "", code: "", amount: "" }; 

      $scope.account_type_id = null;

    }

  }

  // $scope.getAccountName = function(id) {
  //   $.each($scope.accounts, function(i,accts) {
  //     if (accts.id == id) 
  //       $scope.aentry.name = accts.name;
  //       $scope.aentry.code = accts.code;
  //   }); 
  // }

  $scope.getAccountName = function(id) {

    Account.get({id:id}, function(e){

      $scope.datasx = e.result.Account;

      $scope.aentry.account_id = $scope.datasx.id;

      $scope.aentry.name = $scope.datasx.name;

      $scope.aentry.code = $scope.datasx.code;

      if($scope.datasx.amount > 0){

        $scope.aentry.amount = $scope.datasx.amount;

      }else{

        $scope.aentry.amount = null;

      }

      // $scope.aentry.amounttmp = $scope.datasx.amount;

      $scope.aentry.amounttmp = $scope.aentry.amount;

      // d($scope.aentry);

    });
    
  }

  // save accounting entry

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    $('#submit').attr('disabled', true);
    
    notBalance = false; totalDebit  = 0; totalCredit = 0;

    for (i in $scope.entry.CollectionSub) {

      totalDebit  += parseFloat($scope.entry.CollectionSub[i].debit);

      totalCredit += parseFloat($scope.entry.CollectionSub[i].credit);

    }

    if (totalDebit != totalCredit)

    notBalance = true;

    d(totalDebit + ' - ' + totalCredit);

    // check if entry is valid

    if(valid) {

      if ($scope.entry.Collection.amount <= 0) {

        $.gritter.add({

          title: 'Warning!',

          text:  'Please enter a valid transaction amount.'

        });
        
        $('#submit').attr('disabled', false);

      } else {

        // NO OR VALIDATION - client request

        $('#submit').attr('disabled', true);

        d($scope.entry);

        // save accounting entry

        if ($scope.entry.Collection.selected) {

          $scope.entry.Collection.name = null;

        } else {

          $scope.entry.Collection.member_id = null;

        }

        Collection.save({ id:$routeParams.id },$scope.entry, function(e){

          if(e.ok){

            $.gritter.add({ title: 'Successful!', text: 'Collection has been update.' });

            $('#submit').removeAttr('disabled');

            window.location = '#/collections';

          }

        });

      }

    }

  }
  
  $scope.get_member_loan = function(member) {

    if (typeof member !== 'null') {

      Select.get({code:'member-loans',memberId: member},function(e) {

        $scope.loans = e.data;

      });

    }  

  }

  // remove accounting entry

  $scope.removeRow = function(indx,data) {

    bootbox.confirm('Are you sure you want to delete accounting entry \"' + data.name + '\"?', function(b) {

      if (b) {

        // msg = 'Accounting Entry has been deleted.';

        // if (typeof data.id !== 'undefined') {

          CollectionSub.remove({ id: data.id },function(e){

            msg = e.message;

          });

        // }  

        $timeout(function() {

           $scope.entry.CollectionSub.splice(indx,1);

           $.gritter.add({ title: 'Successful!', text: msg,position:'bottom-left' });

           $scope.computeTotalAmount();

        }, 10);

      }

    });

  }

});
