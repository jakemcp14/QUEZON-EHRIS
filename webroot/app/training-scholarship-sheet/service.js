 app.factory("TrainingScholarshipSheet", function($resource) {

  return $resource( api + "training_scholarship_sheets/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});



