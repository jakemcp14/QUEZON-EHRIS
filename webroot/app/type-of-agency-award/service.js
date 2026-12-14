 app.factory("TypeOfAgencyAward", function($resource) {

  return $resource( api + "type_of_agency_awards/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

