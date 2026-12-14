app.config(function($routeProvider) {

  $routeProvider

    .when('/contract-service', {

    templateUrl: tmp + 'contract_service__index',

    controller: 'ContractServiceController',

  })

  .when('/contract-service/add', {

    templateUrl: tmp + 'contract_service__add',

    controller: 'ContractServiceAddController',

  })

  .when('/contract-service/view/:id', {

    templateUrl: tmp + 'contract_service__view',

    controller: 'ContractServiceViewController',

  })

  .when('/contract-service/edit/:id', {

    templateUrl: tmp + 'contract_service__edit',

    controller: 'ContractServiceEditController',

  });

});


