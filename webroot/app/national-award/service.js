 app.factory("NationalAward", function($resource) {

  return $resource( api + "national_awards/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { 

    method: 'POST',

   	headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        nationalawardImage = document.getElementById('nationalawardImage');

        if (nationalawardImage != null && nationalawardImage.files.length > 0)

        var count = nationalawardImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', nationalawardImage.files[i]);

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

        nationalawardImage = document.getElementById('nationalawardImage');

        if (nationalawardImage != null && nationalawardImage.files.length > 0)

        var count = nationalawardImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', nationalawardImage.files[i]);

        }

        return formData;

      }

	}

  });

});

app.factory("NationalAwardImage", function($resource) {

  return $resource( api + "national_award_images/:id", { id: '@id' }, {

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

        nationalawardImage = document.getElementById('nationalawardImage');

        // console.log(nationalawardImage);

        if (nationalawardImage != null && nationalawardImage.files.length > 0)

        var count = nationalawardImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', nationalawardImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("NationalAwardRemoveImage", function($resource) {

  return $resource( api + "national_awards/deleteImage/:id", { id: '@id' }, {

  });

});

