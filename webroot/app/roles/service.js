 app.factory("Role", function($resource) {

  return $resource( api + "roles/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("RolePermission", function($resource) {

  return $resource( api + 'role_permissions/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});
