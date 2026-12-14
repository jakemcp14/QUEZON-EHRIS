app.config(function($routeProvider) {

  $routeProvider

  .when('/overtime', {

    templateUrl: tmp + 'overtime__index',

    controller: 'OvertimeController',

  })

  .when('/overtime/add', {

    templateUrl: tmp + 'overtime__add',

    controller: 'OvertimeAddController',

  })

  .when('/overtime/view/:id', {

    templateUrl: tmp + 'overtime__view',

    controller: 'OvertimeViewController',

  })

  .when('/overtime/edit/:id', {

    templateUrl: tmp + 'overtime__edit',

    controller: 'OvertimeEditController',

  });

});


