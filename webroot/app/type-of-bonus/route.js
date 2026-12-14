app.config(function($routeProvider) {

  $routeProvider

  .when('/type-of-bonus', {

    templateUrl: tmp + 'type_of_bonus__index',

    controller: 'TypeOfBonusController',

  })

 .when('/type-of-bonus/add', {

   templateUrl: tmp + 'type_of_bonus__add',

  controller: 'TypeOfBonusAddController',

 })

 .when('/type-of-bonus/edit/:id', {

   templateUrl: tmp + 'type_of_bonus__edit',

   controller: 'TypeOfBonusEditController',

  });

});


