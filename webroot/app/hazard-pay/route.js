app.config(function($routeProvider) {

  $routeProvider

  .when('/hazard-pay', {

    templateUrl: tmp +'hazard_pay__index',

    controller: 'HazardPayController',

  })

  .when('/hazard-pay/add', {

    templateUrl: tmp + 'hazard_pay__add',

    controller: 'HazardPayAddController',

  })

  .when('/hazard-pay/edit/:id', {

    templateUrl: tmp + 'hazard_pay__edit',

    controller: 'HazardPayEditController',

  })

  .when('/hazard-pay/view/:id', {

    templateUrl: tmp + 'hazard_pay__view',

    controller: 'HazardPayViewController',

  });

});