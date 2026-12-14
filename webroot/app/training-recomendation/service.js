 app.factory("TrainingRecomendation", function($resource) {

  return $resource( api + "training_recomendations/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("TrainingRecomendationImage", function($resource) {

  return $resource( api + "training_recomendation_images/:id", { id: '@id' }, {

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

        recommendationImage = document.getElementById('recommendationImage');

        if (recommendationImage != null && recommendationImage.files.length > 0)

        var count = recommendationImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', recommendationImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("TrainingRecomendationRemoveImage", function($resource) {

  return $resource( api + "training_recomendations/deleteImage/:id", { id: '@id' }, {

  });

});

