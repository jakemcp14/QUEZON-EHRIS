app.config(function($routeProvider) {

  $routeProvider

  .when('/permissions', {

    templateUrl: tmp + 'permissions__index',

    controller: 'PermissionsController',

  })

  .when('/permissions/add', {

    templateUrl: tmp + 'permissions__add',

    controller: 'PermissionsAddController',

  })

  .when('/permissions/edit/:id', {

    templateUrl: tmp + 'permissions__edit',

    controller: 'PermissionsEditController',

  })

  // .when('/user/view/:id', {

  //   templateUrl: tmp + 'users__view',

  //   controller: 'UsersViewController',

  // })

  ;



});