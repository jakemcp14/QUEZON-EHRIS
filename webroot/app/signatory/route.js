app.config(function($routeProvider) {

  $routeProvider

  .when('/signatory', {

    templateUrl: tmp + 'signatory__index',

    controller: 'SignatoryController',

  })

 .when('/signatory/add', {

   templateUrl: tmp + 'signatory__add',

  controller: 'SignatoryAddController',

 })

 .when('/signatory/edit/:id', {

   templateUrl: tmp + 'signatory__edit',

   controller: 'SignatoryEditController',

  })

 .when('/signatory/view/:id', {

    templateUrl: tmp + 'signatory__view',

    controller: 'SignatoryViewController',

  });

});


