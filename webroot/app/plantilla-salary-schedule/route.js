// app.config(function($routeProvider) {
//   $routeProvider
//   .when('/plantillas', {
//     templateUrl: tmp + 'plantillas__index',
//     controller: 'PlantillasController',
//   })
//  .when('/plantillas/add', {
//    templateUrl: tmp + 'plantillas__add',
//   controller: 'PlantillasAddController',
//  })
//  .when('/plantillas/edit/:id', {
//    templateUrl: tmp + 'plantillas__edit',
//    controller: 'PlantillasEditController',
//   })
//  .when('/plantillas/view/:id', {
//     templateUrl: tmp + 'plantillas__view',
//     controller: 'PlantillasViewController',
//   });

// });


app.config(function($routeProvider) {
  $routeProvider
  .when('/plantilla-salary-schedule', {
    templateUrl: tmp + 'plantilla_salary_schedule__index',
    controller: 'PlantillaSalaryScheduleController',
  })
 .when('/plantilla-salary-schedule/add', {
   templateUrl: tmp + 'plantilla_salary_schedule__add',
  controller: 'PlantillaSalaryScheduleAddController',
 })
 .when('/plantilla-salary-schedule/edit/:id', {
   templateUrl: tmp + 'plantilla_salary_schedule__edit',
   controller: 'PlantillaSalaryScheduleEditController',
  })
 .when('/plantilla-salary-schedule/view/:id', {
    templateUrl: tmp + 'plantilla_salary_schedule__view',
    controller: 'PlantillaSalaryScheduleViewController',
  });

});


