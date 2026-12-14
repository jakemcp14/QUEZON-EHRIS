app.config(function($routeProvider) {

  $routeProvider

    .when('/online-job-applicants', {

    templateUrl: tmp + 'online_job_applicants__index',

    controller: 'OnlineJobApplicantController',

 })

    .when('/online-job-applicants/add', {

     templateUrl: tmp + 'online_job_applicants__add',

     controller: 'OnlineJobApplicantAddController',

 })

    .when('/online-job-applicants/view/:id', {

    templateUrl: tmp + 'online_job_applicants__view',

    controller: 'OnlineJobApplicantViewController',

  })

    .when('/online-job-applicants/edit/:id', {

    templateUrl: tmp + 'online_job_applicants__edit',

    controller: 'OnlineJobApplicantEditController',

  });

});


