 app.factory("TrainingActivity", function($resource) {

  return $resource( api + "training_activities/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});



