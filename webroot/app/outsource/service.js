app.factory("Outsource", function($resource) {

  return $resource( api + "outsources/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        outsourceImage = document.getElementById('outsourceImage');

        if (outsourceImage != null && outsourceImage.files.length > 0)

        var count = outsourceImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', outsourceImage.files[i]);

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

        outsourceImage = document.getElementById('outsourceImage');

        if (outsourceImage != null && outsourceImage.files.length > 0)

        var count = outsourceImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', outsourceImage.files[i]);

        }

        return formData;

      }

    },

    search: { method: 'GET' },

  });

});

app.factory("OutsourceImage", function($resource) {

  return $resource( api + "outsources_images/:id", { id: '@id' }, {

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

        outsourceImage = document.getElementById('outsourceImage');

        if (outsourceImage != null && outsourceImage.files.length > 0)

        var count = outsourceImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', outsourceImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("OutsourceRemoveImage", function($resource) {

  return $resource( api + "outsources/deleteImage/:id", { id: '@id' }, {

  });

});  
