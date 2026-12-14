app.config(function($routeProvider) {

  $routeProvider

  .when('/type-of-allowances', {

    templateUrl: tmp + 'type_of_allowances__index',

    controller: 'TypeOfAllowanceController',

  })

 .when('/type-of-allowances/add', {

   templateUrl: tmp + 'type_of_allowances__add',

  controller: 'TypeOfAllowanceAddController',

 })

 .when('/type-of-allowances/edit/:id', {

   templateUrl: tmp + 'type_of_allowances__edit',

   controller: 'TypeOfAllowanceEditController',

  })

 .when('/type-of-allowances/view/:id', {

    templateUrl: tmp + 'type_of_allowances__view',

    controller: 'TypeOfAllowanceViewController',

  });

});


