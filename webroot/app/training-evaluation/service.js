 app.factory("TrainingEvaluation", function($resource) {

  return $resource( api + "training_evaluations/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});



