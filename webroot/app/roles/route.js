app.config(function($routeProvider) {

  $routeProvider

    .when('/roles', {

    templateUrl: tmp + 'roles__index',

    controller: 'RoleController',

  })

  .when('/roles/add', {

    templateUrl: tmp + 'roles__add',

    controller: 'RoleAddController',

  })

  .when('/roles/view/:id', {

    templateUrl: tmp + 'roles__view',

    controller: 'RoleViewController',

  })

  .when('/roles/edit/:id', {

    templateUrl: tmp + 'roles__edit',

    controller: 'RoleEditController',

  });

});


