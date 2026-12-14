app.config(function($routeProvider) {

  $routeProvider

  .when('/bonuses', {

    templateUrl: tmp + 'bonuses__index',

    controller: 'BonusesController',

  })

  .when('/bonuses/add', {

    templateUrl: tmp + 'bonuses__add',

    controller: 'BonusesAddController',

  })

  .when('/bonuses/add-multiple', {

    templateUrl: tmp + 'bonuses__add_multiple',

    controller: 'BonusesAddMultipleController',

  })

  .when('/bonuses/view/:id', {

    templateUrl: tmp + 'bonuses__view',

    controller: 'BonusesViewController',

  })

  .when('/bonuses/edit/:id', {

    templateUrl: tmp + 'bonuses__edit',

    controller: 'BonusesEditController',

  });

});


