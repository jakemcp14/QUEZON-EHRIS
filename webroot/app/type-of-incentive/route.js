app.config(function($routeProvider) {

  $routeProvider

  .when('/type-of-incentive', {

    templateUrl: tmp + 'type_of_incentive__index',

    controller: 'TypeOfIncentiveController',

  })

 .when('/type-of-incentive/add', {

   templateUrl: tmp + 'type_of_incentive__add',

  controller: 'TypeOfIncentiveAddController',

 })

 .when('/type-of-incentive/edit/:id', {

   templateUrl: tmp + 'type_of_incentive__edit',

   controller: 'TypeOfIncentiveEditController',

  })

 .when('/type-of-incentive/view/:id', {

    templateUrl: tmp + 'type_of_incentive__view',

    controller: 'TypeOfIncentiveViewController',

  });

});


