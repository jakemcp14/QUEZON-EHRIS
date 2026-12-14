app.factory("Probationary", function($resource) {

  return $resource( api + "probationaries/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        probationaryImage = document.getElementById('probationaryImage');

        if (probationaryImage != null && probationaryImage.files.length > 0)

        var count = probationaryImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', probationaryImage.files[i]);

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

        probationaryImage = document.getElementById('probationaryImage');

        if (probationaryImage != null && probationaryImage.files.length > 0)

        var count = probationaryImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', probationaryImage.files[i]);

        }

        return formData;

      }

    },

    search: { method: 'GET' },

  });

});

app.factory("ProbationaryImage", function($resource) {

  return $resource( api + "probationary_images/:id", { id: '@id' }, {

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

        probationaryImage = document.getElementById('probationaryImage');

        if (probationaryImage != null && probationaryImage.files.length > 0)

        var count = probationaryImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', probationaryImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("ProbationaryRemoveImage", function($resource) {

  return $resource( api + "probationaries/deleteImage/:id", { id: '@id' }, {

  });

});