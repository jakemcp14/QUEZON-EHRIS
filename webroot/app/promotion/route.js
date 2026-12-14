app.config(function($routeProvider) {

  $routeProvider

    .when('/promotion', {

    templateUrl: tmp + 'promotion__index',

    controller: 'PromotionController',

 })

    .when('/promotion/add', {

     templateUrl: tmp + 'promotion__add',

     controller: 'PromotionAddController',

 })

    .when('/promotion/view/:id', {

    templateUrl: tmp + 'promotion__view',

    controller: 'PromotionViewController',

  })

    .when('/promotion/edit/:id', {

    templateUrl: tmp + 'promotion__edit',

    controller: 'PromotionEditController',

  });

});