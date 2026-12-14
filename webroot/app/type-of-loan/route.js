app.config(function($routeProvider) {

  $routeProvider

  .when('/type-of-loan', {

    templateUrl: tmp + 'type_of_loan__index',

    controller: 'LoanTypeController',

  })

 .when('/type-of-loan/add', {

   templateUrl: tmp + 'type_of_loan__add',

  controller: 'LoanTypeAddController',

 })

 .when('/type-of-loan/view/:id', {

   templateUrl: tmp + 'type_of_loan__view',

   controller: 'LoanTypeViewController',

  })

 .when('/type-of-loan/edit/:id', {

    templateUrl: tmp + 'type_of_loan__edit',

    controller: 'LoanTypeEditController',

  });

});


