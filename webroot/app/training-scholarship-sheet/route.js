app.config(function($routeProvider) {

  $routeProvider

  .when('/training-scholarship-sheet', {

    templateUrl: tmp + 'training_scholarship_sheet__index',

    controller: 'TrainingScholarshipSheetController',

  })

  .when('/training-scholarship-sheet/add', {

    templateUrl: tmp + 'training_scholarship_sheet__add',

    controller: 'TrainingScholarshipSheetAddController',

  })

    .when('/training-scholarship-sheet/view/:id', {

    templateUrl: tmp + 'training_scholarship_sheet__view',

    controller: 'TrainingScholarshipSheetViewController',

  })

  .when('/training-scholarship-sheet/edit/:id', {

    templateUrl: tmp + 'training_scholarship_sheet__edit',

    controller: 'TrainingScholarshipheetEditController',

  });

});


