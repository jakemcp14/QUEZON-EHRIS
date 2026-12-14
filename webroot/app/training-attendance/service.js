 app.factory("TrainingAttendance", function($resource) {

  return $resource( api + "training_attendances/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});



