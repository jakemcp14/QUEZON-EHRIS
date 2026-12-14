app.controller('AccountNewController', function($scope, Account){

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Account.query(options, function(e) {

      if (e.ok) {

        $scope.data = e.data;

        //pagination

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    }); 

  }

  $scope.load();

  $scope.active = 'assets';

  $scope.tabs = function(active) {

    $scope.active = active;

  }

  // $('a[data-target="#disclosure"]').tab('show');

  $scope.search = function(search) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0) {

      $scope.load({search: search});

    } else {

      $scope.load();

    }

    // alert('Under Development. Sorry!')

  }
  
  // remove member

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete this ChartOfAccount type ' + data.name + '?', function(b) {

      if (b) {

        Account.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  'Account has been removed.'

            });

            $scope.load();

          }

        });

      }

    });

  }
  
});

app.controller('AccountViewController', function($scope, Account){

});

app.controller('AccountAddController', function($scope, Account, Select){

  Select.get({code:'account-types'}, function(e){

    $scope.accountTypes = e.data;

    console.log(e.data);

  });

  $scope.save = function(){

    console.log($scope.data);

    valid = $("#form").validationEngine('validate');

    if(valid){

      $('.save').attr('disabled',true);

      Select.get({code:'account-code-check',accountCode : $scope.data.Account.code}, function(e){

        if(e.data){

          $scope.data.Account.code = '01';

          $scope.data.Account.code3 = '000';

          $('.save').attr('disabled',true);

          Account.save($scope.data, function(e){

            if(e.ok){

              $.gritter.add({ title: 'Successful!', text: e.msg });

              window.location = '#/accounts';  

              $('.save').attr('disabled',false);

            }

          });

        }else{

          $.gritter.add({ title: 'Warning!', text: 'Account Code already exist.' });

          $('.save').attr('disabled',false);

        }

      });

    }

  }

  $scope.getHeader = function(id) {

    Select.get({code:'headers',account_type:id},function(e){

      $scope.headers = e.data;

    });

  }

});

app.controller('AccountEditController', function($scope, $routeParams, Account, Select){

  Account.get({id:$routeParams.id}, function(e){

    $scope.data = e.result;
    
  });
  
  $scope.save = function(){

    console.log($scope.data);

    valid = $("#form").validationEngine('validate');

    if(valid){

      $scope.data.Account.code = '01';

      $scope.data.Account.code3 = '000';

      $('.save').attr('disabled',true);

      $scope.data.Account.edit = true;

      Account.save($scope.data, function(e){

        if(e.ok){

          $.gritter.add({ title: 'Successful!', text: e.msg });

          window.location = '#/accounts';  

          $('.save').attr('disabled',false);

        }

      });

    }

  }

  $scope.getHeader = function(id) {

    Select.get({code:'headers',account_type:id},function(e){

      $scope.headers = e.data;

    });
    
  }
  
});