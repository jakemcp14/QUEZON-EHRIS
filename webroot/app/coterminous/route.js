app.config(function($routeProvider) {

  $routeProvider

  .when('/coterminous', {

    templateUrl: tmp +'coterminous__index',

    controller: 'CoterminousController',

  })

  .when('/coterminous/add', {

    templateUrl: tmp + 'coterminous__add',

    controller: 'CoterminousAddController',

  })

  .when('/coterminous/edit/:id', {

    templateUrl: tmp + 'coterminous__edit',

    controller: 'CoterminousEditController',

  })

  .when('/coterminous/view/:id', {

    templateUrl: tmp + 'coterminous__view',

    controller: 'CoterminousViewController',

  });

});