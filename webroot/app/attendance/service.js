app.factory("Attendance", function($resource) {

  return $resource( api + "daily_time_records/in_out/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});