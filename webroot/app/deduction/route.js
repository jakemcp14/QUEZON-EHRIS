app.config(function($routeProvider) {

  $routeProvider

  .when('/deduction', {

    templateUrl: tmp + 'deduction__index',

    controller: 'DeductionController',

  })

 .when('/deduction/add', {

   templateUrl: tmp + 'deduction__add',

  controller: 'DeductionAddController',

 })

 .when('/deduction/edit/:id', {

   templateUrl: tmp + 'deduction__edit',

   controller: 'DeductionEditController',

  })

 .when('/deduction/view/:id', {

    templateUrl: tmp + 'deduction__view',

    controller: 'DeductionViewController',

  });

});


