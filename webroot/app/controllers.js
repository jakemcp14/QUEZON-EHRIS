app.controller(
  "DashboardController",
  function ($scope, Setting, SettingType, Select, Employee) {
    $scope.data = {};
    // load

    $scope.load = function () {
      Setting.get({ id: 24 }, function (e) {
        $scope.dtr_type = e.result.Setting.value;

        $scope.data.DailyTimeRecordRealTime = e.all;
      });
    };

    $scope.load();

    $scope.changeType = function (a) {
      $("#type").validationEngine("attach");

      $scope.record = {
        type: $scope.dtr_type,
      };

      $("#type-modal").modal("show");
    };

    $scope.saveType = function (record) {
      valid = $("#type").validationEngine("validate");

      if (valid) {
        SettingType.save($scope.record, function (e) {
          if (e.ok) {
            $.gritter.add({
              title: "Successful!",

              text: e.msg,
            });

            $("#type-modal").modal("hide");

            $scope.load();
          } else {
            $.gritter.add({
              title: "Warning!",

              text: e.msg,
            });
          }
        });
      }
    };
  },
);

app.controller(
  "BioTimeAutoSyncController",
  function ($scope, $interval, $http, $timeout, BioTimeService) {
    $scope.transactions = [];
    $scope.isActive = false;
    $scope.lastSync = null;
    $scope.stats = {
      total: 0,
      synced: 0,
      failed: 0,
      lastError: null,
    };

    let pollInterval = null;
    const POLL_INTERVAL = 5000; // 5 seconds
    const BATCH_SIZE = 50; // Send transactions in batches

    /**
     * Send transactions to backend for database insertion
     */
    function syncWithBackend(transactions) {
      if (!transactions || transactions.length === 0) {
        return;
      }

      // Send in batches to avoid overwhelming the server
      const batches = [];
      for (let i = 0; i < transactions.length; i += BATCH_SIZE) {
        batches.push(transactions.slice(i, i + BATCH_SIZE));
      }

      console.log(
        "Sending " +
          transactions.length +
          " transactions in " +
          batches.length +
          " batches",
      );

      // Process batches sequentially
      let batchIndex = 0;
      function sendNextBatch() {
        if (batchIndex >= batches.length) {
          return;
        }

        const batch = batches[batchIndex];
        $http
          .post(
            api + "biotime_attendances/sync_transactions",
            {
              transactions: batch,
            },
            {
              timeout: 15000, // 15 second timeout
            },
          )
          .then(function (res) {
            console.log("Batch " + (batchIndex + 1) + " synced:", res.data);
            $scope.stats.synced += batch.length;
            $scope.lastSync = new Date();
            batchIndex++;

            // Send next batch after a short delay
            $timeout(sendNextBatch, 100);
          })
          .catch(function (err) {
            console.error("Error syncing batch " + (batchIndex + 1) + ":", err);
            $scope.stats.failed += batch.length;
            $scope.stats.lastError = err.statusText || "Unknown error";
            batchIndex++;

            // Continue with next batch even if one fails
            $timeout(sendNextBatch, 100);
          });
      }

      sendNextBatch();
    }

    /**
     * Poll BioTime for new transactions
     */
    function pollBioTime() {
      if (!$scope.isActive) {
        return;
      }

      BioTimeService.fetchTransactions()
        .then(function (data) {
          if (data && data.length > 0) {
            console.log("Received " + data.length + " new BioTime logs");

            // Add to local transaction list (for display)
            $scope.transactions = $scope.transactions.concat(data);
            $scope.stats.total += data.length;

            // Keep only last 100 transactions in memory
            if ($scope.transactions.length > 100) {
              $scope.transactions = $scope.transactions.slice(-100);
            }

            // Sync with backend
            syncWithBackend(data);
          }
        })
        .catch(function (err) {
          console.error("Polling error:", err);
          $scope.stats.lastError = err.statusText || "Polling failed";
        });
    }

    /**
     * Start polling
     */
    $scope.startPolling = function () {
      if ($scope.isActive) {
        return;
      }

      console.log("Starting BioTime auto-sync...");
      $scope.isActive = true;
      $scope.stats.lastError = null;

      // Initial poll
      pollBioTime();

      // Start interval
      pollInterval = $interval(pollBioTime, POLL_INTERVAL);
    };

    /**
     * Stop polling
     */
    $scope.stopPolling = function () {
      console.log("Stopping BioTime auto-sync...");
      $scope.isActive = false;

      if (pollInterval) {
        $interval.cancel(pollInterval);
        pollInterval = null;
      }
    };

    /**
     * Manual sync trigger
     */
    $scope.manualSync = function () {
      console.log("Manual sync triggered");
      pollBioTime();
    };

    /**
     * Reset all stats and start fresh
     */
    $scope.resetSync = function () {
      $scope.transactions = [];
      $scope.stats = {
        total: 0,
        synced: 0,
        failed: 0,
        lastError: null,
      };
      BioTimeService.resetLastTimestamp();
      console.log("Sync reset");
    };

    /**
     * Get current status info
     */
    $scope.getStatus = function () {
      return {
        active: $scope.isActive,
        lastTimestamp: BioTimeService.getLastTimestamp(),
        lastSync: $scope.lastSync,
      };
    };

    // Auto-start polling on controller load
    $scope.startPolling();

    // Clean up on controller destroy
    $scope.$on("$destroy", function () {
      $scope.stopPolling();
    });
  },
);

/**
 * Simple directive for displaying sync status
 */
// app.directive('bioTimeSyncStatus', function () {
//   return {
//     restrict: 'E',
//     scope: {},
//     template: `
//             <div class="biotime-sync-status" ng-controller="BioTimeAutoSyncController">
//                 <div class="status-header">
//                     <h3>BioTime Auto-Sync</h3>
//                     <span class="status-indicator" ng-class="{'active': isActive, 'inactive': !isActive}">
//                         {{ isActive ? 'Active' : 'Inactive' }}
//                     </span>
//                 </div>
//                 <div class="status-stats">
//                     <div class="stat">
//                         <label>Total Received:</label>
//                         <span>{{ stats.total }}</span>
//                     </div>
//                     <div class="stat">
//                         <label>Synced:</label>
//                         <span>{{ stats.synced }}</span>
//                     </div>
//                     <div class="stat">
//                         <label>Failed:</label>
//                         <span>{{ stats.failed }}</span>
//                     </div>
//                     <div class="stat" ng-if="lastSync">
//                         <label>Last Sync:</label>
//                         <span>{{ lastSync | date:'medium' }}</span>
//                     </div>
//                 </div>
//                 <div class="status-actions">
//                     <button ng-click="startPolling()" ng-disabled="isActive">Start</button>
//                     <button ng-click="stopPolling()" ng-disabled="!isActive">Stop</button>
//                     <button ng-click="manualSync()" ng-disabled="!isActive">Sync Now</button>
//                     <button ng-click="resetSync()">Reset</button>
//                 </div>
//                 <div class="status-error" ng-if="stats.lastError">
//                     <strong>Error:</strong> {{ stats.lastError }}
//                 </div>
//             </div>
//         `
//   };
// });
// // let scanner = new Instascan.Scanner({ video: document.getElementById('preview')});

// // Instascan.Camera.getCameras().then(function(cameras){

// //   if(cameras.length > 0){

// //     scanner.start(cameras[0]);

// //   }else{

// //     alert('No camera found');

// //   }

// // }).catch(function(e){

// //   console.error(e);

// // });

// // scanner.addListener('scan', function(c){

// //   $scope.track(c);

// // });

// $scope.timer = 0;

// function onScanSuccess(decodedText, decodedResult) {

//   $scope.track(decodedText);

// }

// var html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });

// html5QrcodeScanner.render(onScanSuccess);

// $scope.track = function (code) {

//   if ($scope.timer <= 0) {

//     Select.get({ code: 'track', pcode: code, dtr_type: $scope.dtr_type }, function (e) {

//       if (e.data.status == 1) {

//         $scope.employeeData(e.data.employee_id);

//         swal({

//           title: 'Code is Valid',

//           text: 'Data recorded',

//           icon: 'success',

//           timer: 2000,

//           buttons: false,

//         })

//         $scope.load();

//         $scope.old = code;

//       } else if (e.data.status == 3) {

//         swal({

//           title: 'Code is not Valid',

//           text: 'Scan a registered QR Code',

//           icon: 'error',

//           timer: 2000,

//           buttons: false,

//         })

//         $scope.load();

//       } else if (e.data.status == 4) {

//         swal({

//           title: 'Code is not Valid',

//           text: 'DTR has been already recorded.',

//           icon: 'error',

//           timer: 2000,

//           buttons: false,

//         })

//         $scope.load();

//       } else {

//         alert_toast('An Error Occured.');

//         $scope.load();

//       }

//     });

//     $scope.timer = 4;

//     var downloadTimer = setInterval(function () {

//       if ($scope.timer <= 0) {

//         clearInterval(downloadTimer);

//       }

//       $scope.timer -= 1;

//     }, 1000);

//   }

// }

// $scope.employeeData = function (id) {

//   Employee.get({ id: id }, function (e) {

//     $scope.data.Employee = e.data.Employee;

//     $scope.data.PlantillaPosition = e.data.PlantillaPosition;

//   });

// }

// });

/*// dashboard

// share capitals



// loans
app.controller('LoanController', function($scope, Loan){
  $scope.datas = {};
  $scope.paginator = {};
  $scope.showPage = 5;
  $scope.startPage = 1;
  $scope.endPage = null;
  
  $scope.datas = Loan.query(function(data) {
    $scope.datas = data.result;
    $scope.paginator = data.paginator;
    $scope.endPage = $scope.paginator.pageCount < $scope.showPage? $scope.paginator.pageCount:$scope.showPage;
    $scope.showPage = $scope.paginator.pageCount < $scope.showPage? $scope.paginator.pageCount:$scope.showPage;
  });

  $scope.search = function(strSearch){
    Loan.search({search:strSearch}, function(data) {
      $scope.datas = data.result;
    });
  };
  
  $scope.page = function(page){
    if(page >= 1 && page <= $scope.paginator.pageCount){
      Loan.search({page:page}, function(data) {
        $scope.datas = data.result;
      });
      $scope.paginator.page = page;
      if(page <= Math.round($scope.showPage/2)) $scope.startPage = 1;
      else if(page > $scope.paginator.pageCount-Math.round($scope.showPage/2)) $scope.startPage = $scope.paginator.pageCount-($scope.showPage-1);
      else $scope.startPage = page-Math.floor($scope.showPage/2);
      if($scope.startPage + ($scope.showPage-1) > $scope.paginator.pageCount){
        $scope.startPage = $scope.paginator.pageCount - ($scope.showPage-1);
        $scope.endPage = $scope.paginator.pageCount;
      } else $scope.endPage = $scope.startPage + ($scope.showPage-1);
      $('.pagination-page').removeClass('active');
      $('li[data-page='+ page +']').addClass('active');
      log({ startpage:$scope.startPage, endpage:$scope.endPage, currentPage:$scope.paginator.page, showpage:$scope.showPage, });
    }
  };

  $scope.load = function(){
    Loan.query(function(data) {
      $scope.datas = data.result;
      $scope.paginator = data.paginator;
    });
    $('.pagination-page').parent().removeClass('active');
  };
  
  $scope.remove = function(data){
    msg = confirm('Are you sure you want to delete?');
    if(msg){
      Loan.remove({ id:data.Loan.id }, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          $scope.datas.splice( $scope.datas.indexOf(data), 1 );
        }
      });
      
    } 
  }
});
app.controller('LoanViewController', function($scope, $stateParams, Loan, LoanPayment, GetOptions, LoanSub){
  GetOptions.get({id:'loan-types'}, function(e){ $scope.loanTypes = e.result; });
  GetOptions.get({id:'members'}, function(e){ $scope.members = e.result; });
  
  $scope.load = function () {
    Loan.get({id:$stateParams.id}, function(e){
      $scope.data = e.result
    });
  }
  $scope.load();
  
  $scope.print = function(){
    printTable(base + 'print/loan_account_ledger/' + $stateParams.id);
    
  };
  
  $scope.payment = function(data){
    $scope.paymentBalance = data;
    $('#payment-modal').modal('show');
    $scope.Payment = {}
    $scope.Payment.LoanPayment = {}
    $scope.Payment.LoanPayment.loan_id = $stateParams.id
    $scope.Payment.LoanPayment.loan_sub_id = data.id;
    
    $scope.Payment.LoanPayment.principal = data.balance.principal;
    $scope.Payment.LoanPayment.interest = data.balance.interest;
    $scope.Payment.LoanPayment.penalty = data.balance.penalty;
  }
  
  $scope.save = function(){
    valid = $("#form").validationEngine('validate');
    if(valid){
      
      $scope.Payment.LoanPayment.principal = number_format($scope.Payment.LoanPayment.principal, 2, '.', '');
      $scope.Payment.LoanPayment.interest = number_format($scope.Payment.LoanPayment.interest, 2, '.', '');
      $scope.Payment.LoanPayment.penalty = number_format($scope.Payment.LoanPayment.penalty, 2, '.', '');
    
      LoanPayment.save($scope.Payment, function(response){
        if(response.response){
          $.gritter.add({ title: 'Successful!', text: response.message });
          $('#payment-modal').modal('hide');
          Loan.get({id:$stateParams.id}, function(e){
            $scope.data = e.result;
          });
        }
      });
    }
  }
  
  $scope.addSchedule = function () {
    $scope.scheduleData = {
      LoanSub : {
        loan_id   : $stateParams.id,
        date        : null,
        principal   : null,
        interest    : null,
        installment : null,
      }
    }
    $('#add-schedule-modal').modal('show');
  };
  $scope.saveSchedule = function () {
    if ($scope.scheduleData.LoanSub.date == null) {
      $.gritter.add({
        title : 'Warning!',
        text  : 'Date value is required.'
      });
    } else if ($scope.scheduleData.LoanSub.pricipal == null) {
      $.gritter.add({
        title : 'Warning!',
        text  : 'Pricipal value is required.'
      });
    } else if ($scope.scheduleData.LoanSub.interest == null) {
      $.gritter.add({
        title : 'Warning!',
        text  : 'Interest value is required.'
      });
    } else if ($scope.scheduleData.LoanSub.installment == null) {
      $.gritter.add({
        title : 'Warning!',
        text  : 'Installment value is required.'
      });
    } else {
      LoanSub.save($scope.scheduleData, function (e) {
        if (e.ok) {
           $('#add-schedule-modal').modal('hide');
          $scope.load();
        }
      });
    }
  };
});
app.controller('LoanAddController', function($scope, GetOptions, GetCode, Loan, LoanCheckCode){
  GetOptions.get({id:'members'}, function(e){
    $scope.members = e.result;
  });
  
  $scope.computeDeductions = function(){
    $scope.totalDeductions = 0;
    $.each($scope.loanFees, function(i,fee){
      $scope.totalDeductions += (parseFloat($scope.data.Loan.amount) * (parseFloat(fee.value)/100));
    });
    if(!isNaN($scope.data.Loan.interest)){
      $scope.totalDeductions += (parseFloat($scope.data.Loan.amount) * ((parseFloat($scope.data.Loan.interest) * parseFloat($scope.data.Loan.terms)) /100));
    }
  };
  
  $scope.today = Date.parse('today').toString('yyyy-MM-dd');
  GetOptions.get({id:'loan-fees'}, function(e){$scope.loanFees = e.result;});
  //GetCode.get({id: 'loans'}, function(e){$scope.code = e.code});
  GetOptions.get({id:'loan-types'}, function(e){$scope.loanTypes = e.result;});
  GetOptions.get({id:'loan-payment-types'}, function(e){$scope.loanPaymentTypes = e.result;});
  GetOptions.get({id:'members'}, function(e){$scope.members = e.result;});
  
  $scope.amortizations = null;
  
  
  $scope.next = function(){
    LoanCheckCode.get({ code: $scope.data.Loan.code }, function(res) {
      if (res.ok) {
        valid = $("#form").validationEngine('validate');
        if(valid){
          payments = PaymentSchedule({ amount: $scope.data.Loan.amount, months: $scope.data.Loan.terms, paymentType: $scope.data.Loan.loan_payment_type_id, interest: $scope.data.Loan.interest, advanceInterest:true, amortization_date: $scope.data.Loan.amortization_date });
          $scope.totalInterest = payments.totalInterest;
          $scope.amortizations = payments.payments;
          $('a[data-target="#amortization"]').tab('show');
        }
      } else {
        $.gritter.add({ title: 'Warning!', text: 'CDV # Already exists.' });
      }
    });
  }
  
  $scope.back = function(){
    $('a[data-target="#details"]').tab('show');
  }
  
  $scope.save = function(){
    valid = $("#form").validationEngine('validate');
    
      
        if(valid){
          Loan.save({Loan: $scope.data.Loan, LoanSub: $scope.amortizations, LoanSubFee: $scope.loanFees }, function(e){
            if(e.response){
              console.log(e);
              $.gritter.add({ title: 'Successful!', text: e.message });
              window.location = '#loans'; 
            }
          });
        }


  }

  $scope.dueDate = function(){
    $scope.data.Loan.due_date = Date.parse($scope.data.Loan.amortization_date).add($scope.data.Loan.terms).months().toString('yyyy-MM-dd');
  };
});
app.controller('LoanEditController', function($scope, $stateParams, GetOptions, Loan){
  GetOptions.get({id:'loan-types'}, function(e){$scope.loanTypes = e.result;});
  GetOptions.get({id:'loan-payment-types'}, function(e){$scope.loanPaymentTypes = e.result;});
  GetOptions.get({id:'members'}, function(e){$scope.members = e.result;});
  Loan.get({id:$stateParams.id}, function(e){
    $scope.data = e.result
  });
  
  $scope.next = function(){
    valid = $("#form").validationEngine('validate');
    if(valid){
      $scope.amortizations = PaymentSchedule({ amount: $scope.data.Loan.amount, months: $scope.data.Loan.terms, paymentType: $scope.data.Loan.loan_payment_type_id, interest: $scope.data.Loan.interest, amortization_date: $scope.data.Loan.amortization_date });
      $('a[data-target="#amortization"]').tab('show');
    }
  }
  $scope.back = function(){
    $('a[data-target="#details"]').tab('show');
  }
  $scope.update = function(){
    valid = $("#form").validationEngine('validate');
    console.log(valid);
    if(valid){
      Loan.update({id:$stateParams.id}, {Loan: $scope.data.Loan, LoanSub: $scope.amortizations}, function(e){
        if(e.response){
          console.log(e);
          $.gritter.add({ title: 'Successful!', text: e.message });
          window.location = '#loans'; 
        }
      });
    }
  }
});



// saving
app.controller('SavingController', function($scope, Saving){
  $scope.datas = {};
  $scope.paginator = {};
  $scope.showPage = 5;
  $scope.startPage = 1;
  $scope.endPage = null;
  
  $scope.datas = Saving.query(function(data) {
    $scope.datas = data.result;
    $scope.paginator = data.paginator;
    $scope.endPage = $scope.paginator.pageCount < $scope.showPage? $scope.paginator.pageCount:$scope.showPage;
    $scope.showPage = $scope.paginator.pageCount < $scope.showPage? $scope.paginator.pageCount:$scope.showPage;
  });

  $scope.search = function(strSearch){
    Saving.search({search:strSearch}, function(data) {
      $scope.datas = data.result;
    });
  };
  
  $scope.page = function(page){
    if(page >= 1 && page <= $scope.paginator.pageCount){
      Saving.search({page:page}, function(data) {
        $scope.datas = data.result;
      });
      $scope.paginator.page = page;
      if(page <= Math.round($scope.showPage/2)) $scope.startPage = 1;
      else if(page > $scope.paginator.pageCount-Math.round($scope.showPage/2)) $scope.startPage = $scope.paginator.pageCount-($scope.showPage-1);
      else $scope.startPage = page-Math.floor($scope.showPage/2);
      if($scope.startPage + ($scope.showPage-1) > $scope.paginator.pageCount){
        $scope.startPage = $scope.paginator.pageCount - ($scope.showPage-1);
        $scope.endPage = $scope.paginator.pageCount;
      } else $scope.endPage = $scope.startPage + ($scope.showPage-1);
      $('.pagination-page').removeClass('active');
      $('li[data-page='+ page +']').addClass('active');
      log({ startpage:$scope.startPage, endpage:$scope.endPage, currentPage:$scope.paginator.page, showpage:$scope.showPage, });
    }
  };

  $scope.load = function(){
    Saving.query(function(data) {
      $scope.datas = data.result;
      $scope.paginator = data.paginator;
    });
    $('.pagination-page').parent().removeClass('active');
  };
  
  
  $scope.remove = function (saving) {
    console.log(saving);
    bootbox.confirm('Are you sure you want to delete saving account ' + saving.Saving.code + ' ?', function (c) {
      if (c) {
        Saving.remove({ id: saving.Saving.id }, function (e) {
          if (e.ok) {
            $scope.load();
          }
        });
      }
    });

  }

});
app.controller('SavingViewController', function($scope, $stateParams, Saving, GetOptions, $filter, GetCode, SavingSub){
  GetOptions.get({id:'members'}, function(e){$scope.members = e.result;});
  
  $scope.load = function(){
    Saving.get({id:$stateParams.id}, function(e){
      $scope.data = e.result;
      $scope.balance = e.balance;
      $scope.withdrawal = e.withdrawal;
      $scope.deposit = e.deposit;
    });
  }
  
  $scope.load();

  $scope.newSavingSub = { SavingSub: {} };
  
  $scope.newTransaction = function(){
    GetCode.get({id:'saving-subs'}, function(e){$scope.newSavingSub.SavingSub.or_number = e.code;});
    $scope.newSavingSub.SavingSub.saving_id = $stateParams.id;
    $('#add-transaction').modal('show');
  };
  
  $scope.saveTransaction = function(){
    valid = $("#add-form").validationEngine('validate');
    console.log(valid);
    if(valid){
      SavingSub.save($scope.newSavingSub, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message, position: 'bottom-left' });
          $('#add-transaction').modal('hide');
          $scope.newSavingSub.SavingSub = {};
          Saving.get({id:$stateParams.id}, function(e){
            $scope.data = e.result;
            $scope.balance = e.balance;
            $scope.withdrawal = e.withdrawal;
            $scope.deposit = e.deposit;
          });
        }
        $scope.load();
      });
    }
  };
  
  $scope.deleteTransaction = function(sub){
    cnf = confirm('Are you sure you want to delete this transaction?');
    if(cnf){
      SavingSub.remove({id:sub.id}, function(e){
        if(e.response){
         $scope.load();
        }
      });
    }
  }

});
app.controller('SavingAddController', function($scope, Saving, GetCode, GetOptions){
  GetCode.get({id: 'savings'}, function(e){$scope.code = e.code});
  GetOptions.get({id:'members'}, function(e){$scope.members = e.result;});
  
  $scope.save = function(){
    valid = $("#form").validationEngine('validate');
    console.log(valid);
    if(valid){
      Saving.save($scope.data, function(e){
        if(e.response){
          console.log(e);
          $.gritter.add({ title: 'Successful!', text: e.message });
          window.location = '#savings'; 
        }
      });
    }
  }
});
app.controller('SavingEditController', function($scope, $stateParams, Saving, GetOptions){
  GetOptions.get({id:'members'}, function(e){$scope.members = e.result;});
  Saving.get({id:$stateParams.id}, function(e){$scope.data = e.result;});
  
  $scope.update = function(){
    valid = $("#form").validationEngine('validate');
    console.log(valid);
    if(valid){
      Saving.save({id:$stateParams.id}, $scope.data, function(e){
        if(e.response){
          console.log(e);
          $.gritter.add({ title: 'Successful!', text: e.message });
          window.location = '#savings'; 
        }
      });
    }
  }
});


// settings
app.controller('SettingController', function($scope, Setting){
  $scope.datas = {};
  $scope.paginator = {};
  $scope.showPage = 5;
  $scope.startPage = 1;
  $scope.endPage = null;
  
  $scope.datas = Setting.query(function(data) {
    $scope.datas = data.result;
    $scope.paginator = data.paginator;
    $scope.endPage = $scope.paginator.pageCount < $scope.showPage? $scope.paginator.pageCount:$scope.showPage;
    $scope.showPage = $scope.paginator.pageCount < $scope.showPage? $scope.paginator.pageCount:$scope.showPage;
  });

  $scope.search = function(strSearch){
    Setting.search({search:strSearch}, function(data) {
      $scope.datas = data.result;
    });
  };
  
  $scope.page = function(page){
    if(page >= 1 && page <= $scope.paginator.pageCount){
      Setting.search({page:page}, function(data) {
        $scope.datas = data.result;
      });
      $scope.paginator.page = page;
      if(page <= Math.round($scope.showPage/2)) $scope.startPage = 1;
      else if(page > $scope.paginator.pageCount-Math.round($scope.showPage/2)) $scope.startPage = $scope.paginator.pageCount-($scope.showPage-1);
      else $scope.startPage = page-Math.floor($scope.showPage/2);
      if($scope.startPage + ($scope.showPage-1) > $scope.paginator.pageCount){
        $scope.startPage = $scope.paginator.pageCount - ($scope.showPage-1);
        $scope.endPage = $scope.paginator.pageCount;
      } else $scope.endPage = $scope.startPage + ($scope.showPage-1);
      $('.pagination-page').removeClass('active');
      $('li[data-page='+ page +']').addClass('active');
      log({ startpage:$scope.startPage, endpage:$scope.endPage, currentPage:$scope.paginator.page, showpage:$scope.showPage, });
    }
  };

  $scope.load = function(){
    Setting.query(function(data) {
      $scope.datas = data.result;
      $scope.paginator = data.paginator;
    });
    $('.pagination-page').parent().removeClass('active');
  };

});
app.controller('SettingViewController', function($scope, Setting){

});
app.controller('SettingAddController', function($scope, Setting){

});
app.controller('SettingEditController', function($scope, $stateParams, Setting){
  Setting.get({id:$stateParams.id}, function(e){
    $scope.data = e.result;
  });

  $scope.update = function(){
    valid = $("#form").validationEngine('validate');
    console.log(valid);
    if(valid){
      Setting.save({id:$stateParams.id}, $scope.data, function(e){
        if(e.response){
          console.log(e);
          $.gritter.add({ title: 'Successful!', text: e.message });
          window.location = '#settings';  
        }
      });
    }
  }
});


// departments
app.controller('DepartmentController', function($scope, Department){
  $scope.datas = {};
  $scope.paginator = {};
  $scope.showPage = 5;
  $scope.startPage = 1;
  $scope.endPage = null;
  $scope.datas = Department.query(function(data) {
    $scope.datas = data.result;
    $scope.paginator = data.paginator;
    $scope.endPage = $scope.paginator.pageCount < $scope.showPage? $scope.paginator.pageCount:$scope.showPage;
    $scope.showPage = $scope.paginator.pageCount < $scope.showPage? $scope.paginator.pageCount:$scope.showPage;
  });
  $scope.search = function(strSearch){
    Department.search({search:strSearch}, function(data) {
      $scope.datas = data.result;
    });
  };
  $scope.page = function(page){
    if(page >= 1 && page <= $scope.paginator.pageCount){
      Department.search({page:page}, function(data) {
        $scope.datas = data.result;
      });
      $scope.paginator.page = page;
      if(page <= Math.round($scope.showPage/2)) $scope.startPage = 1;
      else if(page > $scope.paginator.pageCount-Math.round($scope.showPage/2)) $scope.startPage = $scope.paginator.pageCount-($scope.showPage-1);
      else $scope.startPage = page-Math.floor($scope.showPage/2);
      if($scope.startPage + ($scope.showPage-1) > $scope.paginator.pageCount){
        $scope.startPage = $scope.paginator.pageCount - ($scope.showPage-1);
        $scope.endPage = $scope.paginator.pageCount;
      } else $scope.endPage = $scope.startPage + ($scope.showPage-1);
      $('.pagination-page').removeClass('active');
      $('li[data-page='+ page +']').addClass('active');
    }
  };
  $scope.load = function(){
    Department.query(function(data) {
      $scope.datas = data.result;
      $scope.totalShares = data.totalShares;
      $scope.paginator = data.paginator;
    });
    $('.pagination-page').parent().removeClass('active');
  };
  $scope.remove = function(data){
    msg = confirm('Are you sure you want to delete?');
    if(msg){
      Department.remove({ id:data.Department.id }, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          $scope.datas.splice( $scope.datas.indexOf(data), 1 );
        }
      });
      
    } 
  }
});
app.controller('DepartmentViewController', function($scope, Department){

});
app.controller('DepartmentAddController', function($scope, Department){
  $scope.save = function(){
    console.log($scope.data);
    valid = $("#form").validationEngine('validate');
    if(valid){
      Department.save($scope.data, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          window.location = '#departments'; 
        }
      });
    }
  }
});
app.controller('DepartmentEditController', function($scope, $stateParams, Department){
  Department.get({id:$stateParams.id}, function(e){
    $scope.data = e.result;
  });
  $scope.save = function(){
    valid = $("#form").validationEngine('validate');
    if(valid){
      Department.update({id:$stateParams.id}, $scope.data, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          window.location = '#departments'; 
        }
      });
    }
  }
});





// loan types
app.controller('LoanTypeController', function($scope, LoanType){
  $scope.datas = {};
  $scope.paginator = {};
  $scope.showPage = 5;
  $scope.startPage = 1;
  $scope.endPage = null;
  $scope.datas = LoanType.query(function(data) {
    $scope.datas = data.result;
    $scope.paginator = data.paginator;
    $scope.endPage = $scope.paginator.pageCount < $scope.showPage? $scope.paginator.pageCount:$scope.showPage;
    $scope.showPage = $scope.paginator.pageCount < $scope.showPage? $scope.paginator.pageCount:$scope.showPage;
  });
  $scope.search = function(strSearch){
    LoanType.search({search:strSearch}, function(data) {
      $scope.datas = data.result;
    });
  };
  $scope.page = function(page){
    if(page >= 1 && page <= $scope.paginator.pageCount){
      LoanType.search({page:page}, function(data) {
        $scope.datas = data.result;
      });
      $scope.paginator.page = page;
      if(page <= Math.round($scope.showPage/2)) $scope.startPage = 1;
      else if(page > $scope.paginator.pageCount-Math.round($scope.showPage/2)) $scope.startPage = $scope.paginator.pageCount-($scope.showPage-1);
      else $scope.startPage = page-Math.floor($scope.showPage/2);
      if($scope.startPage + ($scope.showPage-1) > $scope.paginator.pageCount){
        $scope.startPage = $scope.paginator.pageCount - ($scope.showPage-1);
        $scope.endPage = $scope.paginator.pageCount;
      } else $scope.endPage = $scope.startPage + ($scope.showPage-1);
      $('.pagination-page').removeClass('active');
      $('li[data-page='+ page +']').addClass('active');
    }
  };
  $scope.load = function(){
    LoanType.query(function(data) {
      $scope.datas = data.result;
      $scope.totalShares = data.totalShares;
      $scope.paginator = data.paginator;
    });
    $('.pagination-page').parent().removeClass('active');
  };
  $scope.remove = function(data){
    msg = confirm('Are you sure you want to delete?');
    if(msg){
      LoanType.remove({ id:data.LoanType.id }, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          $scope.datas.splice( $scope.datas.indexOf(data), 1 );
        }
      });
      
    } 
  }
});
app.controller('LoanTypeViewController', function($scope, LoanType){

});
app.controller('LoanTypeAddController', function($scope, LoanType){
  $scope.save = function(){
    console.log($scope.data);
    valid = $("#form").validationEngine('validate');
    if(valid){
      LoanType.save($scope.data, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          window.location = '#loan-types';  
        }
      });
    }
  }
});
app.controller('LoanTypeEditController', function($scope, $stateParams, LoanType){
  LoanType.get({id:$stateParams.id}, function(e){
    $scope.data = e.result;
  });
  $scope.save = function(){
    valid = $("#form").validationEngine('validate');
    if(valid){
      LoanType.update({id:$stateParams.id}, $scope.data, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          window.location = '#loan-types';  
        }
      });
    }
  }
});


// accounts



// request logs
app.controller('RequestLogController', function($scope, RequestLog){
  $scope.datas = {};
  $scope.paginator = {};
  $scope.showPage = 5;
  $scope.startPage = 1;
  $scope.endPage = null;
  $scope.datas = RequestLog.query(function(data) {
    $scope.datas = data.result;
    $scope.paginator = data.paginator;
    $scope.endPage = $scope.paginator.pageCount < $scope.showPage? $scope.paginator.pageCount:$scope.showPage;
    $scope.showPage = $scope.paginator.pageCount < $scope.showPage? $scope.paginator.pageCount:$scope.showPage;
  });
  $scope.search = function(strSearch){
    RequestLog.search({search:strSearch}, function(data) {
      $scope.datas = data.result;
    });
  };
  $scope.page = function(page){
    if(page >= 1 && page <= $scope.paginator.pageCount){
      RequestLog.search({page:page}, function(data) {
        $scope.datas = data.result;
      });
      $scope.paginator.page = page;
      if(page <= Math.round($scope.showPage/2)) $scope.startPage = 1;
      else if(page > $scope.paginator.pageCount-Math.round($scope.showPage/2)) $scope.startPage = $scope.paginator.pageCount-($scope.showPage-1);
      else $scope.startPage = page-Math.floor($scope.showPage/2);
      if($scope.startPage + ($scope.showPage-1) > $scope.paginator.pageCount){
        $scope.startPage = $scope.paginator.pageCount - ($scope.showPage-1);
        $scope.endPage = $scope.paginator.pageCount;
      } else $scope.endPage = $scope.startPage + ($scope.showPage-1);
      $('.pagination-page').removeClass('active');
      $('li[data-page='+ page +']').addClass('active');
    }
  };
  $scope.load = function(){
    RequestLog.query(function(data) {
      $scope.datas = data.result;
      $scope.totalShares = data.totalShares;
      $scope.paginator = data.paginator;
    });
    $('.pagination-page').parent().removeClass('active');
  };
  $scope.remove = function(data){
    msg = confirm('Are you sure you want to delete?');
    if(msg){
      RequestLog.remove({ id:data.RequestLog.id }, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          $scope.datas.splice( $scope.datas.indexOf(data), 1 );
        }
      });
      
    } 
  }
});
app.controller('RequestLogViewController', function($scope, RequestLog){

});
app.controller('RequestLogAddController', function($scope, RequestLog){
  $scope.save = function(){
    console.log($scope.data);
    valid = $("#form").validationEngine('validate');
    if(valid){
      RequestLog.save($scope.data, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          window.location = '#request-logs';  
        }
      });
    }
  }
});
app.controller('RequestLogEditController', function($scope, $stateParams, RequestLog){
  RequestLog.get({id:$stateParams.id}, function(e){
    $scope.data = e.result;
  });
  $scope.save = function(){
    valid = $("#form").validationEngine('validate');
    if(valid){
      RequestLog.update({id:$stateParams.id}, $scope.data, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          window.location = '#request-logs';  
        }
      });
    }
  }
});







// accounting books
app.controller('AccountingBookController', function($scope, AccountingBook){
  $scope.datas = {};
  $scope.paginator = {};
  $scope.showPage = 5;
  $scope.startPage = 1;
  $scope.endPage = null;
  $scope.datas = AccountingBook.query(function(data) {
    $scope.datas = data.result;
    $scope.paginator = data.paginator;
    $scope.endPage = $scope.paginator.pageCount < $scope.showPage? $scope.paginator.pageCount:$scope.showPage;
    $scope.showPage = $scope.paginator.pageCount < $scope.showPage? $scope.paginator.pageCount:$scope.showPage;
  });
  $scope.search = function(strSearch){
    AccountingBook.search({search:strSearch}, function(data) {
      $scope.datas = data.result;
    });
  };
  $scope.page = function(page){
    if(page >= 1 && page <= $scope.paginator.pageCount){
      AccountingBook.search({page:page}, function(data) {
        $scope.datas = data.result;
      });
      $scope.paginator.page = page;
      if(page <= Math.round($scope.showPage/2)) $scope.startPage = 1;
      else if(page > $scope.paginator.pageCount-Math.round($scope.showPage/2)) $scope.startPage = $scope.paginator.pageCount-($scope.showPage-1);
      else $scope.startPage = page-Math.floor($scope.showPage/2);
      if($scope.startPage + ($scope.showPage-1) > $scope.paginator.pageCount){
        $scope.startPage = $scope.paginator.pageCount - ($scope.showPage-1);
        $scope.endPage = $scope.paginator.pageCount;
      } else $scope.endPage = $scope.startPage + ($scope.showPage-1);
      $('.pagination-page').removeClass('active');
      $('li[data-page='+ page +']').addClass('active');
    }
  };
  $scope.load = function(){
    AccountingBook.query(function(data) {
      $scope.datas = data.result;
      $scope.totalShares = data.totalShares;
      $scope.paginator = data.paginator;
    });
    $('.pagination-page').parent().removeClass('active');
  };
  $scope.remove = function(data){
    msg = confirm('Are you sure you want to delete?');
    if(msg){
      AccountingBook.remove({ id:data.AccountingBook.id }, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          $scope.datas.splice( $scope.datas.indexOf(data), 1 );
        }
      });
      
    } 
  }
});
app.controller('AccountingBookViewController', function($scope, $stateParams, AccountingBook){
  AccountingBook.get({id:$stateParams.id}, function(e){
    $scope.data = e.result;
  });
  
});
app.controller('AccountingBookAddController', function($scope, AccountingBook){
  $scope.save = function(){
    console.log($scope.data);
    valid = $("#form").validationEngine('validate');
    if(valid){
      AccountingBook.save($scope.data, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          window.location = '#accounting-books';  
        }
      });
    }
  }
});
app.controller('AccountingBookEditController', function($scope, $stateParams, AccountingBook){
  AccountingBook.get({id:$stateParams.id}, function(e){
    $scope.data = e.result;
  });
  $scope.save = function(){
    valid = $("#form").validationEngine('validate');
    if(valid){
      AccountingBook.update({id:$stateParams.id}, $scope.data, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          window.location = '#accounting-books';  
        }
      });
    }
  }
});




// payment notifications
app.controller('PaymentNotificationController', function($scope, PaymentNotification){
$scope.datas = {};
  $scope.paginator = {};
  $scope.showPage = 5;
  $scope.startPage = 1;
  $scope.endPage = null;
  $scope.datas = PaymentNotification.query({date:Date.parse('today').toString('yyyy-MM-dd')}, function(data) {
    $scope.datas = data.result;
    $scope.paginator = data.paginator;
    $scope.endPage = $scope.paginator.pageCount < $scope.showPage? $scope.paginator.pageCount:$scope.showPage;
    $scope.showPage = $scope.paginator.pageCount < $scope.showPage? $scope.paginator.pageCount:$scope.showPage;
  });
  $scope.searchTxt = Date.parse('today').toString('yyyy-MM-dd');
  $scope.search = function(strSearch){
    $scope.searchDate = Date.parse(strSearch).toString('MMMM, dd yyyy');
    if(strSearch == ''){
      strSearch = Date.parse('today').toString('yyyy-MM-dd');
    }
    PaymentNotification.query({date:strSearch}, function(data) {
      $scope.datas = data.result;
    });
  };
  $scope.page = function(page){
    if(page >= 1 && page <= $scope.paginator.pageCount){
      RequestLog.search({page:page}, function(data) {
        $scope.datas = data.result;
      });
      $scope.paginator.page = page;
      if(page <= Math.round($scope.showPage/2)) $scope.startPage = 1;
      else if(page > $scope.paginator.pageCount-Math.round($scope.showPage/2)) $scope.startPage = $scope.paginator.pageCount-($scope.showPage-1);
      else $scope.startPage = page-Math.floor($scope.showPage/2);
      if($scope.startPage + ($scope.showPage-1) > $scope.paginator.pageCount){
        $scope.startPage = $scope.paginator.pageCount - ($scope.showPage-1);
        $scope.endPage = $scope.paginator.pageCount;
      } else $scope.endPage = $scope.startPage + ($scope.showPage-1);
      $('.pagination-page').removeClass('active');
      $('li[data-page='+ page +']').addClass('active');
    }
  };
  $scope.load = function(){
    PaymentNotification.query(function(data) {
      $scope.datas = data.result;
      $scope.totalShares = data.totalShares;
      $scope.paginator = data.paginator;
    });
    $('.pagination-page').parent().removeClass('active');
  };
  $scope.remove = function(data){
    msg = confirm('Are you sure you want to delete?');
    if(msg){
      PaymentNotification.remove({ id:data.id }, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          $scope.datas.splice( $scope.datas.indexOf(data), 1 );
        }
      });
      
    } 
  }
  // new payment
  $scope.pay = function(data){
    $scope.newPayment = data;
    $scope.Payment = {};
    $scope.Payment.LoanPayment = {
                        

    }
    $('#payment-modal').modal('show');
  }
  $scope.save = function(){
    valid = $("#form").validationEngine('validate');
    if(valid){
      $scope.Payment.LoanPayment.principal = number_format($scope.Payment.LoanPayment.principal, 2, '.', '');
      $scope.Payment.LoanPayment.interest = number_format($scope.Payment.LoanPayment.interest, 2, '.', '');
      $scope.Payment.LoanPayment.penalty = number_format($scope.Payment.LoanPayment.penalty, 2, '.', '');
    
      LoanPayment.save($scope.Payment, function(response){
        if(response.response){
          $.gritter.add({ title: 'Successful!', text: response.message });
          $('#payment-modal').modal('hide');
          $scope.load();
        }
      });
    }
  }
});
app.controller('PaymentNotificationViewController', function($scope, PaymentNotification){

});
app.controller('PaymentNotificationAddController', function($scope, PaymentNotification){
  $scope.save = function(){
    console.log($scope.data);
    valid = $("#form").validationEngine('validate');
    if(valid){
      RequestLog.save($scope.data, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          window.location = '#request-logs';  
        }
      });
    }
  }
});
app.controller('PaymentNotificationEditController', function($scope, $stateParams, PaymentNotification){
  PaymentNotification.get({id:$stateParams.id}, function(e){
    $scope.data = e.result;
  });
  $scope.save = function(){
    valid = $("#form").validationEngine('validate');
    if(valid){
      RequestLog.update({id:$stateParams.id}, $scope.data, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          window.location = '#request-logs';  
        }
      });
    }
  }
});



// deduction exports
app.controller('DeductionExportController', function($scope, DeductionExport){
  
  $scope.datas = DeductionExport.query({date:Date.parse('today').toString('yyyy-MM-dd')}, function(data) {
    $scope.datas = data.result;
    $scope.types = data.types;
    $scope.total = data.total;
  });
  
  $scope.searchTxt = Date.parse('today').toString('MMM-dd-yyyy');
  $scope.search = function(strSearch){
    if(strSearch == ''){
      strSearch = Date.parse('today').toString('yyyy-MM-dd');
    }
    DeductionExport.query({date:strSearch}, function(data) {
      $scope.data = data;
    });
  };
});



// trial balances




// income statements
app.controller('IncomeStatementController', function($scope, IncomeStatement){
  $scope.datas = {};
  $scope.datas = IncomeStatement.query({date:Date.parse('today').toString('yyyy-MM-dd')}, function(data) {
    $scope.data = data;
  });
  $scope.searchTxt = Date.parse('today').toString('MMM-dd-yyyy');
  $scope.search = function(strSearch){
    if(strSearch == ''){
      strSearch = Date.parse('today').toString('yyyy-MM-dd');
    }
    IncomeStatement.query({date:strSearch}, function(data) {
      $scope.data = data;
    });
  };
});



// balance sheets







// daily payment
app.controller('DailyPaymentController', function($scope, DailyPayment, LoanPayment){
  
  $scope.strSearch = Date.today().toString('yyyy-MM-dd');
  $scope.load = function(){
    DailyPayment.search({search:$scope.strSearch}, function(e){
      $scope.datas = e.result;
      
    });
  }
  $scope.load();
  $scope.search = function(searchTxt){
    DailyPayment.search({search:$scope.strSearch}, function(e){
      $scope.datas = e.result;
    });
  }
  
  // new payment
  $scope.pay = function(payment){
    $scope.newPayment = payment;
    $scope.Payment = {};
    $scope.Payment.LoanPayment = {
      or_number: '',
      loan_id: payment.loan_id,
      loan_sub_id: payment.id,
      principal: payment.principal,
      interest: payment.interest,
      penalty: payment.penalty
    }
    $('#payment-modal').modal('show');
  }
  
  $scope.save = function(){
    if ($scope.Payment.LoanPayment.or_number == '') {
      $.gritter.add({ title: 'Warning!', text: 'O.R number is required.' });
      
    } else {
      $scope.Payment.LoanPayment.principal = number_format($scope.Payment.LoanPayment.principal, 2, '.', '');
      $scope.Payment.LoanPayment.interest = number_format($scope.Payment.LoanPayment.interest, 2, '.', '');
      $scope.Payment.LoanPayment.penalty = number_format($scope.Payment.LoanPayment.penalty, 2, '.', '');
    
      LoanPayment.save($scope.Payment, function(response){
        if(response.response){
          $.gritter.add({ title: 'Successful!', text: response.message });
          $('#payment-modal').modal('hide');
          $scope.load();
        }
      });
    }
  }
  
});


// cash book




// inventories
app.controller('InventoryController', function($scope, Inventory){
  $scope.datas = {};
  $scope.paginator = {};
  $scope.showPage = 5;
  $scope.startPage = 1;
  $scope.endPage = null;
  $scope.datas = Inventory.query(function(data) {
    $scope.datas = data.result;
    $scope.paginator = data.paginator;
    $scope.endPage = $scope.paginator.pageCount < $scope.showPage? $scope.paginator.pageCount:$scope.showPage;
    $scope.showPage = $scope.paginator.pageCount < $scope.showPage? $scope.paginator.pageCount:$scope.showPage;
  });
  $scope.search = function(strSearch){
    Inventory.search({search:strSearch}, function(data) {
      $scope.datas = data.result;
    });
  };
  $scope.page = function(page){
    if(page >= 1 && page <= $scope.paginator.pageCount){
      Inventory.search({page:page}, function(data) {
        $scope.datas = data.result;
      });
      $scope.paginator.page = page;
      if(page <= Math.round($scope.showPage/2)) $scope.startPage = 1;
      else if(page > $scope.paginator.pageCount-Math.round($scope.showPage/2)) $scope.startPage = $scope.paginator.pageCount-($scope.showPage-1);
      else $scope.startPage = page-Math.floor($scope.showPage/2);
      if($scope.startPage + ($scope.showPage-1) > $scope.paginator.pageCount){
        $scope.startPage = $scope.paginator.pageCount - ($scope.showPage-1);
        $scope.endPage = $scope.paginator.pageCount;
      } else $scope.endPage = $scope.startPage + ($scope.showPage-1);
      $('.pagination-page').removeClass('active');
      $('li[data-page='+ page +']').addClass('active');
    }
  };
  $scope.load = function(){
    Inventory.query(function(data) {
      $scope.datas = data.result;
      $scope.totalShares = data.totalShares;
      $scope.paginator = data.paginator;
    });
    $('.pagination-page').parent().removeClass('active');
  };
  $scope.remove = function(data){
    msg = confirm('Are you sure you want to delete?');
    if(msg){
      Inventory.remove({ id:data.Inventory.id }, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          $scope.datas.splice( $scope.datas.indexOf(data), 1 );
        }
      });
    } 
  }
});
app.controller('InventoryViewController', function($scope, $stateParams, Inventory){
  Inventory.get({id:$stateParams.id}, function(e){
    $scope.data = e.result;
  });
  
});

app.controller('InventoryAddController', function($scope, Inventory){
  $scope.save = function(){
        console.log($scope.data);
    valid = $("#form").validationEngine('validate');
    if(valid){
      Inventory.save($scope.data, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          window.location = '#inventories'; 
        }
      });
    }
  }
});
app.controller('InventoryEditController', function($scope, $stateParams, Inventory){
  Inventory.get({id:$stateParams.id}, function(e){
    $scope.data = e.result;
  });
  $scope.save = function(){
    valid = $("#form").validationEngine('validate');
    if(valid){
      Inventory.update({id:$stateParams.id}, $scope.data, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          window.location = '#inventories'; 
        }
      });
    }
  }
});

app.controller('AccountingBookEditController', function($scope, $stateParams, AccountingBook){
  AccountingBook.get({id:$stateParams.id}, function(e){
    $scope.data = e.result;
  });
  $scope.save = function(){
    valid = $("#form").validationEngine('validate');
    if(valid){
      AccountingBook.update({id:$stateParams.id}, $scope.data, function(e){
        if(e.response){
          $.gritter.add({ title: 'Successful!', text: e.message });
          window.location = '#accounting-books';  
        }
      });
    }
  }
});











PaymentSchedule = function(data){
  var result = {
    totalInterest: null,
    payments: []
  };

  data.amount = data.amount || 0;
  data.interestType = data.interestType || 'monthly';
  data.interest = data.interest || 0;
  data.advanceInterest = data.advanceInterest || false;
    
  data.paymentType = data.paymentType || 3;
  data.months = data.months || 0;
  data.years = data.years || 0;
  data.amortization_date = data.amortization_date || '';
  
  totalMonths = parseInt(data.months) + parseInt(data.years*12);
  interestRate = data.interestType == 'annual'? data.interest : data.interest*12;
  advanceInterestAmount = 0;
  
  if(data.paymentType == 1){
    paymentCount = totalMonths * 4;
    interestRate = (interestRate/12)/4;
  }else if(data.paymentType == 2){
    paymentCount = totalMonths * 2;
    interestRate = (interestRate/12)/2;
  }else if(data.paymentType == 3){
    paymentCount = totalMonths * 1;
    interestRate = (interestRate/12);
  }else if(data.paymentType == 4){
    paymentCount = totalMonths/4;
    interestRate = (interestRate/4);
  }else if(data.paymentType == 5){
    paymentCount = totalMonths/6;
    interestRate = (interestRate/2);
  }else if(data.paymentType == 6){
    paymentCount = totalMonths/12;
    interestRate = interestRate;
  }else if(data.paymentType == 7){
    paymentCount = totalMonths * 30;
    interestRate = (interestRate/12)/30;
  }

  //totalInterest = data.amount * ((paymentCount*interestRate)/100);
  principal = data.amount/paymentCount;
  interest = 0;
  installment = principal + interest;
  startDate = Date.parse(data.amortization_date);
  for(i=1; i<=paymentCount; i++){
    balance = data.amount - (principal * i);
    datares = {
      date: startDate.toString('yyyy-MM-dd'),
      balance: balance,
      principal: principal,
      interest: interest,
      penalty: 0,
      installment: installment
    };
    
    if(data.paymentType == 7){
      startDate = startDate.add(1).day();
    }else if(data.paymentType == 1){
      startDate = startDate.add(1).week();
    }else if(data.paymentType == 2){
      startDate = startDate.add(2).weeks();
    }else if(data.paymentType == 3){
      startDate = startDate.add(1).month();
    }if(data.paymentType == 4){
      startDate = startDate.add(3).months();
    }if(data.paymentType == 5){
      startDate = startDate.add(6).months();
    }if(data.paymentType == 6){
      startDate = startDate.add(1).year();
    }
    
    result.payments.push(datares);
  }

  return result;
}*/
