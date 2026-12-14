app.config(function($routeProvider) {

  $routeProvider

  .when('/contractual', {

    templateUrl: tmp +'contractual__index',

    controller: 'ContractualController',

  })

  .when('/contractual/add', {

    templateUrl: tmp + 'contractual__add',

    controller: 'ContractualAddController',

  })

  .when('/contractual/edit/:id', {

    templateUrl: tmp + 'contractual__edit',

    controller: 'ContractualEditController',

  })

  .when('/contractual/view/:id', {

    templateUrl: tmp + 'contractual__view',

    controller: 'ContractualViewController',

  });

});