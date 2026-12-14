 app.factory("TrainingTitle", function($resource) {

  return $resource( api + "training_titles/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});



