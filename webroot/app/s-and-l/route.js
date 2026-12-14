app.config(function($routeProvider) {

  $routeProvider

  .when('/s-and-l', {

    templateUrl: tmp +'s_and_l__index',

    controller: 'SlController',

  })

  .when('/s-and-l/add', {

    templateUrl: tmp + 's_and_l__add',

    controller: 'SlAddController',

  })

  .when('/s-and-l/edit/:id', {

    templateUrl: tmp + 's_and_l__edit',

    controller: 'SlEditController',

  })

  .when('/s-and-l/view/:id', {

    templateUrl: tmp + 's_and_l__view',

    controller: 'SlViewController',

  });

});