app.factory("PublicationVacantPosition", function($resource) {

  return $resource( api + "publication_vacant_positions/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        positionImage = document.getElementById('positionImage');

        if (positionImage != null && positionImage.files.length > 0)

        var count = positionImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', positionImage.files[i]);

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

        positionImage = document.getElementById('positionImage');

        if (positionImage != null && positionImage.files.length > 0)

        var count = positionImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', positionImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("PublicationVacantPositionImage", function($resource) {

  return $resource( api + "publication_vacant_position_images/:id", { id: '@id' }, {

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

        positionImage = document.getElementById('positionImage');

        if (positionImage != null && positionImage.files.length > 0)

        var count = positionImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', positionImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("PublicationVacantPositionRemoveImage", function($resource) {

  return $resource( api + "publication_vacant_positions/deleteImage/:id", { id: '@id' }, {

  });

});

app.factory("PublicationVacantPositionSubmit", function($resource) {

  return $resource( api + "publication_vacant_positions/submit/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});