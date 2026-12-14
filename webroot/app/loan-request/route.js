app.config(function($routeProvider) {

  $routeProvider

  .when('/loan-request', {

    templateUrl: tmp + 'loan_request__index',

    controller: 'LoanRequestController',

          resolve: {
        passwordCheck: function (PasswordGuard) {
          return PasswordGuard.check();
        }
      }

  })

  .when('/loan-request/add', {

    templateUrl: tmp + 'loan_request__add',

    controller: 'LoanRequestAddController',

  })

  .when('/loan-request/edit/:id', {

    templateUrl: tmp + 'loan_request__edit',

    controller: 'LoanRequestEditController',

  })

  .when('/loan-request/view/:id', {

    templateUrl: tmp + 'loan_request__view',

    controller: 'LoanRequestViewController',

  })

  .when('/admin-loan-request', {

    templateUrl: tmp + 'loan_request__admin_loan_request',

    controller: 'AdminLoanRequestController',

  })

  .when('/admin-view-loan-request/:id', {

    templateUrl: tmp + 'loan_request__admin_view_loan_request',

    controller: 'AdminViewLoanRequestController',

  });

});