app.config(function($routeProvider) {

  $routeProvider

  .when('/plantilla-personnels', {

    templateUrl: tmp +'plantilla_personnels__index',

    controller: 'PlantillaPersonnelsController',

  })

  .when('/plantilla-personnels/add', {

    templateUrl: tmp + 'plantilla_personnels__add',

    controller: 'PlantillaPersonnelsAddController',

  })

  .when('/plantilla-personnels/edit/:id', {

    templateUrl: tmp + 'plantilla_personnels__edit',

    controller: 'PlantillaPersonnelsEditController',

  })

  .when('/plantilla-personnels/view/:id', {

    templateUrl: tmp + 'plantilla_personnels__view',

    controller: 'PlantillaPersonnelsViewController',

  });

});