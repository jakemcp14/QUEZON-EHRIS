app.config(function($routeProvider) {

  $routeProvider

  .when('/competencies-assessment', {

    templateUrl: tmp + 'competencies_assessment__index',

    controller: 'CompetenciesAssessmentController',

  })

  .when('/competencies-assessment/add', {

    templateUrl: tmp + 'competencies_assessment__add',

    controller: 'CompetenciesAssessmentAddController',

  })

  .when('/competencies-assessment/edit/:id', {

   templateUrl: tmp + 'competencies_assessment__edit',

   controller: 'CompetenciesAssessmentEditController',

  })

  .when('/competencies-assessment/view/:id', {

    templateUrl: tmp + 'competencies_assessment__view',

    controller: 'CompetenciesAssessmentViewController',

  })

  .when('/admin-competencies-assessment', {

    templateUrl: tmp + 'competencies_assessment__admin_index',

    controller: 'AdminCompetenciesAssessmentController',

  })

  .when('/admin-competencies-assessment/add', {

    templateUrl: tmp + 'competencies_assessment__admin_add',

    controller: 'AdminCompetenciesAssessmentAddController',

  })

  .when('/admin-competencies-assessment/edit/:id', {

   templateUrl: tmp + 'competencies_assessment__admin_edit',

   controller: 'AdminCompetenciesAssessmentEditController',

  })

  .when('/admin-competencies-assessment/view/:id', {

    templateUrl: tmp + 'competencies_assessment__admin_view',

    controller: 'AdminCompetenciesAssessmentViewController',

  });

});


