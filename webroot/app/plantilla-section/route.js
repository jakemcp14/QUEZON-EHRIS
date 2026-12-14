app.config(function($routeProvider) {
  $routeProvider
  .when('/plantilla-section', {
    templateUrl: tmp + 'plantilla_section__index',
    controller: 'PlantillaSectionController',
  })
 .when('/plantilla-section/add', {
   templateUrl: tmp + 'plantilla_section__add',
  controller: 'PlantillaSectionAddController',
 })
 .when('/plantilla-section/edit/:id', {
   templateUrl: tmp + 'plantilla_section__edit',
   controller: 'PlantillaSectionEditController',
  })
 .when('/plantilla-section/view/:id', {
    templateUrl: tmp + 'plantilla_section__view',
    controller: 'PlantillaSectionViewController',
  });

});


