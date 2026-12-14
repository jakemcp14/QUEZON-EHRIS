app.config(function($routeProvider) {

  $routeProvider

  .when('/job-descriptions', {

    templateUrl: tmp + 'job_descriptions__index',

    controller: 'JobDescriptionController',

  })

  .when('/job-descriptions/add', {

    templateUrl: tmp + 'job_descriptions__add',

    controller: 'JobDescriptionAddController',

  })

  .when('/job-descriptions/edit/:id', {

    templateUrl: tmp + 'job_descriptions__edit',

    controller: 'JobDescriptionEditController',

  })

  .when('/job-descriptions/view/:id', {

    templateUrl: tmp + 'job_descriptions__view',

    controller: 'JobDescriptionViewController',

  });

});