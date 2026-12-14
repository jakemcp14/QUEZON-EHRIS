 app.factory("NewsAndEvents", function($resource) {

  return $resource( api + "news_and_events/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

