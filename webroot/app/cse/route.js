app.config(function($routeProvider) {

  $routeProvider

  .when('/cse', {

    templateUrl: tmp + 'cse__index',

    controller: 'CseController',

  })

 .when('/cse/add', {

   templateUrl: tmp + 'cse__add',

  controller: 'CseAddController',

 })

 .when('/cse/edit/:id', {

   templateUrl: tmp + 'cse__edit',

   controller: 'CseEditController',

  })

 .when('/cse/view/:id', {

    templateUrl: tmp + 'cse__view',

    controller: 'CseViewController',

  });

});


