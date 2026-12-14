app.config(function($routeProvider) {

  $routeProvider

    .when('/generation-odp', {

    templateUrl: tmp + 'generation_odp__index',

    controller: 'GenerationOdpController',

  })

  .when('/generation-odp/add', {

    templateUrl: tmp + 'generation_odp__add',

    controller: 'GenerationOdpAddController',

  })

  .when('/generation-odp/view/:id', {

    templateUrl: tmp + 'generation_odp__view',

    controller: 'GenerationOdpViewController',

  })

  .when('/generation-odp/edit/:id', {

    templateUrl: tmp + 'generation_odp__edit',

    controller: 'GenerationOdpEditController',

  });

});


