app.config(function($routeProvider) {

  $routeProvider

    .when('/generation-idp', {

    templateUrl: tmp + 'generation_idp__index',

    controller: 'GenerationIdpController',

  })

  .when('/generation-idp/add', {

    templateUrl: tmp + 'generation_idp__add',

    controller: 'GenerationIdpAddController',

  })

  .when('/generation-idp/view/:id', {

    templateUrl: tmp + 'generation_idp__view',

    controller: 'GenerationIdpViewController',

  })

  .when('/generation-idp/edit/:id', {

    templateUrl: tmp + 'generation_idp__edit',

    controller: 'GenerationIdpEditController',

  });

});


