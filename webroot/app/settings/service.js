app.factory("Setting", function($resource) {

  return $resource( api + 'settings/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

})

app.factory("SettingType", function($resource) {

  return $resource( api + "daily_time_records/change_type/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});