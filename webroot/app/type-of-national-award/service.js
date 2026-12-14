 app.factory("TypeOfNationalAward", function($resource) {

  return $resource( api + "type_of_national_awards/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

