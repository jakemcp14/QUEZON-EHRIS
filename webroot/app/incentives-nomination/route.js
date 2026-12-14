app.config(function($routeProvider) {

  $routeProvider

  .when('/incentives-nomination', {

    templateUrl: tmp + 'incentives_nomination__index',

    controller: 'IncentiveNominationController',

  })

  .when('/incentives-nomination/add', {

    templateUrl: tmp + 'incentives_nomination__add',

    controller: 'IncentiveNominationAddController',

  })

  .when('/incentives-nomination/view/:id', {

    templateUrl: tmp + 'incentives_nomination__view',

    controller: 'IncentiveNominationViewController',

  })

  .when('/incentives-nomination/edit/:id', {

    templateUrl: tmp + 'incentives_nomination__edit',

    controller: 'IncentiveNominationEditController',

  });

});


