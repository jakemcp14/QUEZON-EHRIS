 app.factory("TrainingEvaluationSheet", function($resource) {

  return $resource( api + "training_evaluation_sheets/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});



