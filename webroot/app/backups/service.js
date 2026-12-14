// libi service
app.factory("Backup", function($resource) {
  return $resource( api + 'backups/:id', {id:'@id'}, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' }
  });
});

app.factory("BackupNew", function($resource) {

  return $resource( api + 'backups/new/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("Restore", function($resource) {

  return $resource( api + 'backups/restore/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});