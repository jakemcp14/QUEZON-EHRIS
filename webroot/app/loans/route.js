app.config(function($routeProvider) {

  $routeProvider

  .when('/loans', {

    templateUrl: tmp + 'loans__index',

    controller: 'LoanController',

  })

  .when('/loan/add', {

    templateUrl: tmp + 'loans__add',

    controller: 'LoanAddController',

  })

  .when('/loan/edit/:id', {

    templateUrl: tmp + 'loans__edit',

    controller: 'LoanEditController',

  })

  .when('/loan/view/:id', {

    templateUrl: tmp + 'loans__view',

    controller: 'LoanViewController',

  })

  .when('/self-loans', {

    templateUrl: tmp + 'loans__self_index',

    controller: 'SelfLoanController',

  })

  .when('/self-loan/view/:id', {

    templateUrl: tmp + 'loans__self_view',

    controller: 'SelfLoanViewController',

  });

});