app.config(function($routeProvider) {

  $routeProvider

    .when('/incentives', {

    templateUrl: tmp + 'incentives__index',

    controller: 'IncentiveController',

 })

    .when('/incentives/add', {

     templateUrl: tmp + 'incentives__add',

     controller: 'IncentiveAddController',

 })

    .when('/incentives/view/:id', {

    templateUrl: tmp + 'incentives__view',

    controller: 'IncentiveViewController',

  })

    .when('/incentives/edit/:id', {

    templateUrl: tmp + 'incentives__edit',

    controller: 'IncentiveEditController',

  });

});


