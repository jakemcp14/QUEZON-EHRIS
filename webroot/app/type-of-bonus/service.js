 app.factory("TypeOfBonus", function($resource) {

  return $resource( api + "type_of_bonuses/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

