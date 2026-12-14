app.config(function($routeProvider) {

  $routeProvider

  .when('/longevity-pay', {

    templateUrl: tmp +'longevity_pay__index',

    controller: 'LongevityPayController',

  })

  .when('/longevity-pay/add', {

    templateUrl: tmp + 'longevity_pay__add',

    controller: 'LongevityPayAddController',

  })

  .when('/longevity-pay/edit/:id', {

    templateUrl: tmp + 'longevity_pay__edit',

    controller: 'LongevityPayEditController',

  })

  .when('/longevity-pay/view/:id', {

    templateUrl: tmp + 'longevity_pay__view',

    controller: 'LongevityPayViewController',

  });

});