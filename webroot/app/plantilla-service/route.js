app.config(function($routeProvider) {
  
  $routeProvider

  .when('/plantilla-service', {

    templateUrl: tmp + 'plantilla_service__index',

    controller: 'PlantillaServiceController',

  })

 .when('/plantilla-service/add', {

   templateUrl: tmp + 'plantilla_service__add',

  controller: 'PlantillaServiceAddController',

 })

 .when('/plantilla-service/edit/:id', {

   templateUrl: tmp + 'plantilla_service__edit',

   controller: 'PlantillaServiceEditController',

  })

 .when('/plantilla-service/view/:id', {

    templateUrl: tmp + 'plantilla_service__view',

    controller: 'PlantillaServiceViewController',

  });

});


