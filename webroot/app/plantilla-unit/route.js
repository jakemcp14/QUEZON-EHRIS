app.config(function($routeProvider) {
  
  $routeProvider

  .when('/plantilla-unit', {

    templateUrl: tmp + 'plantilla_unit__index',

    controller: 'PlantillaUnitController',

  })

 .when('/plantilla-unit/add', {

   templateUrl: tmp + 'plantilla_unit__add',

  controller: 'PlantillaUnitAddController',

 })

 .when('/plantilla-unit/edit/:id', {

   templateUrl: tmp + 'plantilla_unit__edit',

   controller: 'PlantillaUnitEditController',

  })

 .when('/plantilla-unit/view/:id', {

    templateUrl: tmp + 'plantilla_unit__view',

    controller: 'PlantillaUnitViewController',

  });

});


