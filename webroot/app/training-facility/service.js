 app.factory("TrainingFacility", function($resource) {

  return $resource( api + "training_facilities/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    search: { method: 'GET' },

  });

});

