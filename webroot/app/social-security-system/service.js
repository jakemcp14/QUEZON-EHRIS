 app.factory("SocialSecuritySystem", function($resource) {

  return $resource( api + "social_security_systems/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
