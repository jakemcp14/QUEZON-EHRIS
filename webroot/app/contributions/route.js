app.config(function($routeProvider) {

  $routeProvider

  .when('/contributions', {

    templateUrl: tmp + 'contributions__index',

    controller: 'HdmfContributionController',

  })

  .when('/contributions/philhealth', {

    templateUrl: tmp + 'contributions__philhealth',

    controller: 'PhilhealthContributionController',

  })

  .when('/contributions/sss', {

    templateUrl: tmp + 'contributions__sss',

    controller: 'SssContributionController',

  });

});