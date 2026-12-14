 app.factory("RaterBuildUp", function($resource) {
  return $resource( api + "rater_build_ups/:id", { id: '@id', search: '@search' }, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});

