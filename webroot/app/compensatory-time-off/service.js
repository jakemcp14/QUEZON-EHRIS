app.factory("CompensatoryTimeOff", function($resource) {

  return $resource( api + "compensatory_time_offs/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        ctoImage = document.getElementById('ctoImage');

        if (ctoImage != null && ctoImage.files.length > 0)

        var count = ctoImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', ctoImage.files[i]);

        }

        return formData;

      }

    },

    save: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {

        // transform data

        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        ctoImage = document.getElementById('ctoImage');

        if (ctoImage != null && ctoImage.files.length > 0)

        var count = ctoImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', ctoImage.files[i]);

        }

        return formData;

      }

    },

    search: { method: 'GET' },

  });

});

app.factory("CompensatoryTimeOffImage", function($resource) {

  return $resource( api + "compensatory_time_off_images/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT'},

    save: {

      method: 'POST',
      
      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {

        // transform data

        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        ctoImage = document.getElementById('ctoImage');

        if (ctoImage != null && ctoImage.files.length > 0)

        var count = ctoImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', ctoImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("CompensatoryTimeOffRemoveImage", function($resource) {

  return $resource( api + "compensatory_time_offs/deleteImage/:id", { id: '@id' }, {

  });

});  


app.factory("CompensatoryTimeOffApprove", function($resource) {

  return $resource( api + "compensatory_time_offs/approve/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("CompensatoryTimeOffConfirm", function($resource) {

  return $resource( api + "compensatory_time_offs/confirm/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("CompensatoryTimeOffDisapproved", function($resource) {

  return $resource( api + "compensatory_time_offs/disapprove/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("CompensatoryTimeOffCancel", function($resource) {

  return $resource( api + "compensatory_time_offs/cancel/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

