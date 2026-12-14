 app.factory("Bonuses", function($resource) {

  return $resource( api + "bonuses/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("BonusMultiple", function($resource) {

  return $resource( api + 'bonuses/multiple/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
