 app.factory("TrainingProvider", function($resource) {

  return $resource( api + "training_providers/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});


