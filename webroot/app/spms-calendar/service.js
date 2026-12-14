 app.factory("SpmsCalendar", function($resource) {

  return $resource( api + "spms_calendars/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

