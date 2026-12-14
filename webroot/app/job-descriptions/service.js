app.factory("JobDescription", function($resource) {

  return $resource( api + 'job_descriptions/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {

        $image = data.JobDescription.image;

        delete data.JobDescription.image;

        $data = data;

        var formData = new FormData();

        formData.append('data', JSON.stringify($data));

        if ($image != null)

          formData.append("file", $image.file);

        return formData;

      }

    },

    save: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {

        $image = data.JobDescription.image;

        delete data.JobDescription.image;

        $data = data;

        var formData = new FormData();

        formData.append('data', JSON.stringify($data));

        if ($image != null)

          formData.append("file", $image.file);

        return formData;

      }

    }

  });

});