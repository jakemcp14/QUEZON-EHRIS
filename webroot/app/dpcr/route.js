app.config(function($routeProvider) {

  $routeProvider

    .when('/dpcr', {

    templateUrl: tmp + 'dpcr__index',

    controller: 'DpcrController',

  })

  .when('/dpcr/add', {

    templateUrl: tmp + 'dpcr__add',

    controller: 'DpcrAddController',

  })

  .when('/dpcr/view/:id', {

    templateUrl: tmp + 'dpcr__view',

    controller: 'DpcrViewController',

  })

  .when('/dpcr/edit/:id', {

    templateUrl: tmp + 'dpcr__edit',

    controller: 'DpcrEditController',

  });

});


