app.controller('TypeOfLeaveController', function($scope, TypeOfLeave) {

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ? options : {};

    TypeOfLeave.query(options, function(e) {

      if (e.ok) {

        $scope.leaves = e.data;

        // paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  };

  $scope.load();

  //search

  $scope.search = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0) $scope.load({

      search: search

    });

    else $scope.load();

  }
    
  // remove

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete TypeOfLeave ' + data.name + '?', function(b) {

      if (b) {

        TypeOfLeave.remove({

          id: data.id

        }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            $scope.load();

          }

        });

      }

    });

  }

});

app.controller('TypeOfLeaveAddController', function($scope, TypeOfLeave,Select) {

  $("#form").validationEngine('attach');

  Select.get({ code: 'user-logs-TypeOfLeave'}, function(e) {});

  $scope.save = function() {

    console.log($scope.data);

    valid = $("#form").validationEngine('validate');

    if (valid) {

      TypeOfLeave.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text: e.msg

          });

          window.location = '#/type-of-leave';

        }

      });

    }

  }

});

app.controller('TypeOfLeaveEditController', function($scope, $routeParams, TypeOfLeave,Select) {

  $('#form').validationEngine('attach');

  Select.get({ code: 'user-logs-TypeOfLeave-edit'}, function(e) {});

  $scope.data = {

    TypeOfLeave: {}

  };

  // load member data

  $scope.load = function() {

    TypeOfLeave.get({

      id: $routeParams.id

    }, function(e) {

      if (e.ok) {

        $scope.data = e.data;

      }

    });

  }

  $scope.load();

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      TypeOfLeave.get({

        code: $scope.data.TypeOfLeave.code

      }, function(res) {

        if (res.ok) {

          $scope.data.TypeOfLeave.action = 'edit';

          TypeOfLeave.save($scope.data, function(e) {

            if (e.ok) {

              $.gritter.add({

                title: 'Successful!',

                text: 'TypeOfLeave has been updated.'

              });

              window.location = '#/type-of-leave';

            }

          });

        }

      });

    }

  }

});

app.controller('TypeOfLeaveViewController', function($scope, $routeParams, Select, TypeOfLeave, SavingSub) {

  $scope.data = {

    SavingSub: []

  };

  $scope.newSavingSub = {

    SavingSub: {}

  };

  $scope.dateToday = Date.today().toString('yyyy-mm-dd');

  $('.decimal').inputmask({

    alias: 'decimal',

    rightAlign: false

  });

  $('.integer').inputmask({

    alias: 'integer',

    rightAlign: false

  });

  $('.datepicker').datepicker({

    format: 'yyyy-mm-dd',

    autoclose: true,

    todayHighlight: true

  });

  $scope.load = function() {

    TypeOfLeave.get({

      id: $routeParams.id

    }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.newTransaction = function() {

    $("#add-form").validationEngine('attach');

    $('#today').attr('disabled', false);

    $('.datepicker').datepicker('setDate', '');

    $scope.savingsBalance = $scope.data.balance;

    $('#add-transaction-modal').modal('show');

  }

  $scope.saveTransaction = function() {

    valid = $("#add-form").validationEngine('validate');

    console.log(valid);

    if ($scope.newSavingSub.SavingSub.type == 'withdraw') {

      if ($scope.newSavingSub.SavingSub.amount > $scope.data.balance) {

        $.gritter.add({

          title: 'Warning!',

          text: 'Savings balance is not enough.'

        });

        acceptWithdraw = false;

      }

      else {

        acceptWithdraw = true

      }

    }

    else {

      acceptWithdraw = true;

    }

    if (valid && acceptWithdraw == true) {

      $('#saveTransaction').attr('disabled', true);

      $scope.newSavingSub.SavingSub.saving_id = $routeParams.id;

      SavingSub.save($scope.newSavingSub, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text: e.msg

          });

          $('#add-transaction-modal').modal('hide');

          $scope.newSavingSub.SavingSub = {};

          $('#saveTransaction').attr('disabled', false);

        }

        $scope.load();

      });

    }

  }

  $scope.deleteTransaction = function(sub) {

    if (sub.type == true) subType = 'deposit';

    else subType = 'withdrawal';

    bootbox.confirm('Are you sure you want to delete this ' + sub.amount + ' ' + subType + ' transaction?', function(b) {

      if (b) {

        SavingSub.remove({

          id: sub.id

        }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.print = function() {

    printTable(base + 'print/member_savings/' + $routeParams.id);

  }

});