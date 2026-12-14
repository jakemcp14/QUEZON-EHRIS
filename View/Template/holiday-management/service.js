 app.factory("HolidayManagement", function($resource) {

  return $resource( api + "holiday_managements/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

    sync: { method: 'GET', url: api + 'holiday_managements/sync/:id' },

  });

});

