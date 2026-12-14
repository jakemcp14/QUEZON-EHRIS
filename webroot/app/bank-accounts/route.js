// lnlp route
app.config(function($routeProvider) {

  $routeProvider

    .when('/bank-accounts', {

    templateUrl: tmp + 'bank_accounts__index',

    controller: 'BankAccountController',

  })

  .when('/bank-accounts/add', {

    templateUrl: tmp + 'bank_accounts__add',

    controller: 'BankAccountAddController',

  })

  .when('/bank-accounts/view/:id', {

    templateUrl: tmp + 'bank_accounts__view',

    controller: 'BankAccountViewController',

  })

  .when('/bank-accounts/edit/:id', {

    templateUrl: tmp + 'bank_accounts__edit',

    controller: 'BankAccountEditController',

  });

});


