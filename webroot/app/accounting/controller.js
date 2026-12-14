// app.controller('BeginningBalanceController', function($scope, BeginningBalance){

//   $scope.load = function(){
//     BeginningBalance.get(function(data){
//       $scope.datas = data;
//     });
//   }
//   $scope.load();

//   $scope.update = function(data,year){
//     $('.datepicker').datepicker({
//       format: 'yyyy-mm-dd', 
//       autoclose: true, 
//       startDate: year + '-01-01', 
//       endDate: year + '-12-31'
//     });

//     $('.decimal').inputmask({
//       alias: 'decimal', 
//       groupSeparator: ',', 
//       autoGroup:true, 
//       rightAlign: false
//     });

//     $scope.updateData = data;
//     $scope.beginningBalance = {};
//     $scope.beginningBalance.AccountingEntry = {};
//     $scope.beginningBalance.AccountingEntrySub = {};

//     $scope.beginningBalance.AccountingEntry.accounting_book_id = 5;
//     $scope.beginningBalance.AccountingEntry.code = '000';
//     $scope.beginningBalance.AccountingEntry.beginning_balance = true;
//     $scope.beginningBalance.AccountingEntry.name = 'Beginning Balance';
//     $scope.beginningBalance.AccountingEntry.explanation = 'Beginning Balance';
//     $scope.beginningBalance.AccountingEntry.date = Date.parse('today').toString('yyyy-MM-dd');
//     $scope.beginningBalance.AccountingEntrySub.account_id = data.id;
//     $scope.beginningBalance.AccountingEntry.amount = data.total;
//     $('#beginning-balance-modal').modal('show');
//   }
  
//   $scope.save = function(){
//     console.log($scope.beginningBalance);
//     $('#save').attr('disabled',true);
//     $scope.beginningBalance.AccountingEntry.amount = number_format($scope.beginningBalance.AccountingEntry.amount, 2, '.', '');
//     BeginningBalance.save($scope.beginningBalance, function(e){
//       if(e.ok){
//         $('#beginning-balance-modal').modal('hide');
//         $.gritter.add({ title: 'Successful!', text: e.msg });
//         $('#save').attr('disabled',false);
//         $scope.load();
//       } else {
//         $('#save').attr('disabled',false);
//         $.gritter.add({ title: 'Warning!', text: e.msg });
//       }
//     });
//   }
  
//   $scope.search = function(searchTxt){
//     if (searchTxt != '' && searchTxt.length == 4) {
//        BeginningBalance.get({year: searchTxt}, function(data){
//         $scope.datas = data;
//       });
//     } else $scope.load();
//   }
  
//   $scope.remove = function(data){
//     bootbox.confirm("Are you sure you want to remove beginning balance on  "+ data.name +"?", function(result) {
//       if(result){
//         BeginningBalance.remove({ id:data.id }, function(e){
//           if(e.response){
//             $scope.load();
//             $.gritter.add({ title: 'Successful!', text: e.message });
//           }
//         });
//       }
//     });
//   }
// });

// app.controller('BalanceSheetController', function($scope, BalanceSheet) {
//   $scope.datas = BalanceSheet.query({date:Date.parse('today').toString('yyyy-MM-dd')}, function(data) {
//     $scope.data = data;
//   });
//   $scope.searchTxt = Date.parse('today').toString('yyyy-MM-dd');
//   $scope.search = function(strSearch){
//     $scope.searchDate = Date.parse(strSearch).toString('MMMM, dd yyyy');
//     if(strSearch == ''){
//       strSearch = Date.parse('today').toString('yyyy-MM-dd');
//     }
//     BalanceSheet.query({date:strSearch}, function(data) {
//       $scope.data = data;
//     });
//   };
// });

// app.controller('TrialBalanceController', function($scope, TrialBalance){
//   $scope.datas = {};
//   $scope.datas = TrialBalance.query({date:Date.parse('today').toString('yyyy-MM-dd')}, function(data) {
//     $scope.data = data;
//   });
//   $scope.searchTxt = Date.parse('today').toString('MMM-dd-yyyy');
//   $scope.search = function(strSearch){
//     if(strSearch == ''){
//       strSearch = Date.parse('today').toString('yyyy-MM-dd');
//     }
//     TrialBalance.query({date:strSearch}, function(data) {
//       $scope.data = data;
//     });
//   };
// });

// app.controller('CashBookController', function($scope, CashBook){
  
//   $scope.strSearch = Date.today().toString('yyyy-MM-dd');
//   $scope.load = function(){
//     CashBook.search({date:$scope.strSearch}, function(e){
//       $scope.datas = e.result;
//       $scope.lastBalance = e.yesterday;
//     });
//   }
//   $scope.load();
//   $scope.search = function(searchTxt){
//     CashBook.search({date:$scope.strSearch}, function(e){
//       $scope.datas = e.result;
//       $scope.lastBalance = e.yesterday;
//     });
//   }
//   $scope.print = function(e){
//     printTable('http://www.ecms.edncsolutions.com/skkp-api/print/cash_book?date=' + e);
//   }
// });

