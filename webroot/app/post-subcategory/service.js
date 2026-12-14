 app.factory("PostSubCategory", function($resource) {

  return $resource( api + "post_subcategories/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

