app.config(function($routeProvider) {

  $routeProvider

    .when('/generation-salary-adjustment', {

    templateUrl: tmp + 'generation_salary_adjustment__index',

    controller: 'GenerationSalaryAdjustmentController',

  })

  .when('/generation-salary-adjustment/add', {

     templateUrl: tmp + 'generation_salary_adjustment__add',

     controller: 'GenerationSalaryAdjustmentAddController',

  })

  .when('/generation-salary-adjustment/add-multiple', {

     templateUrl: tmp + 'generation_salary_adjustment__add_multiple',

     controller: 'GenerationSalaryAdjustmentAddMultipleController',

  })

  .when('/generation-salary-adjustment/view/:id', {

    templateUrl: tmp + 'generation_salary_adjustment__view',

    controller: 'GenerationSalaryAdjustmentViewController',

  })

    .when('/generation-salary-adjustment/edit/:id', {

    templateUrl: tmp + 'generation_salary_adjustment__edit',

    controller: 'GenerationSalaryAdjustmentEditController',

  })

 ;

});