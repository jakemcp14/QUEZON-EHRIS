app.factory("PlantillaPersonnel", function($resource) {

  return $resource( api + "plantilla_personnels/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        personnelImage = document.getElementById('personnelImage');

        if (personnelImage != null && personnelImage.files.length > 0)

        var count = personnelImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', personnelImage.files[i]);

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

        personnelImage = document.getElementById('personnelImage');

        if (personnelImage != null && personnelImage.files.length > 0)

        var count = personnelImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', personnelImage.files[i]);

        }

        return formData;

      }

    },

    search: { method: 'GET' },

  });

});

app.factory("PlantillaPersonnelImage", function($resource) {

  return $resource( api + "plantilla_personnel_images/:id", { id: '@id' }, {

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

        personnelImage = document.getElementById('personnelImage');

        if (personnelImage != null && personnelImage.files.length > 0)

        var count = personnelImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', personnelImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("PlantillaPersonnelRemoveImage", function($resource) {

  return $resource( api + "plantilla_personnels/deleteImage/:id", { id: '@id' }, {

  });

});