app.config(function($routeProvider) {

  $routeProvider

  .when('/pay-type', {

    templateUrl: tmp + 'pay_type__index',

    controller: 'PayTypeController',

  })

 .when('/pay-type/add', {

   templateUrl: tmp + 'pay_type__add',

  controller: 'PayTypeAddController',

 })

 .when('/pay-type/edit/:id', {

   templateUrl: tmp + 'pay_type__edit',

   controller: 'PayTypeEditController',

  })

 .when('/pay-type/view/:id', {

    templateUrl: tmp + 'pay_type__view',

    controller: 'PayTypeViewController',

  });

});


