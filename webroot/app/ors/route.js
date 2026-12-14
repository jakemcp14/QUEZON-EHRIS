app.config(function($routeProvider) {

  $routeProvider

  .when('/ors', {

    templateUrl: tmp + 'ors__index',

    controller: 'OrsController',

  })

  .when('/ors/view/:id', {

    templateUrl: tmp + 'ors__view',

    controller: 'OrsViewController',

  })

  .when('/ors/edit/:id', {

    templateUrl: tmp + 'ors__edit',

    controller: 'OrsEditController',

  })

  .when('/ors/add', {

    templateUrl: tmp + 'ors__add',

    controller: 'OrsAddController',

  });

});











