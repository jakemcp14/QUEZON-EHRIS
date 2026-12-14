app.config(function($routeProvider) {

  $routeProvider

  .when('/social-security-system', {

    templateUrl: tmp + 'social_security_system__index',

    controller: 'SssController',

  })

  .when('/social-security-system/add', {

    templateUrl: tmp + 'social_security_system__add',

    controller: 'SssAddController',

  })

  .when('/social-security-system/edit/:id', {

    templateUrl: tmp + 'social_security_system__edit',

    controller: 'SssEditController',

  });

});