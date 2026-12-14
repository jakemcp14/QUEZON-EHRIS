app.factory("Casual", function($resource) {

  return $resource( api + "casuals/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        casualImage = document.getElementById('casualImage');

        if (casualImage != null && casualImage.files.length > 0)

        var count = casualImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', casualImage.files[i]);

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

        casualImage = document.getElementById('casualImage');

        if (casualImage != null && casualImage.files.length > 0)

        var count = casualImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', casualImage.files[i]);

        }

        return formData;

      }

    },

    search: { method: 'GET' },

  });

});

app.factory("CasualImage", function($resource) {

  return $resource( api + "casual_images/:id", { id: '@id' }, {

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

        casualImage = document.getElementById('casualImage');

        if (casualImage != null && casualImage.files.length > 0)

        var count = casualImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', casualImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("CasualRemoveImage", function($resource) {

  return $resource( api + "casuals/deleteImage/:id", { id: '@id' }, {

  });

});