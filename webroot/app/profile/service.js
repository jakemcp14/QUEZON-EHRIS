app.factory("Profile", function($resource) {

  return $resource( api + "profiles/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        profileImage = document.getElementById('profileImage');

        if (profileImage != null && profileImage.files.length > 0)

        var count = applicantImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('profileImage[]', applicantImage.files[i]);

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

        profileImage = document.getElementById('profileImage');

        if (profileImage != null && profileImage.files.length > 0)

        var count = profileImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', profileImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("ProfileImage", function($resource) {

  return $resource( api + "profile_images/:id", { id: '@id' }, {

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

        profileImage = document.getElementById('profileImage');

        if (profileImage != null && profileImage.files.length > 0)

        var count = profileImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', profileImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("ProfileRemoveImage", function($resource) {

  return $resource( api + "profiles/deleteImage/:id", { id: '@id' }, {

  });

});