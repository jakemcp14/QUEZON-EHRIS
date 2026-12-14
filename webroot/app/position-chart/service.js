app.factory("PositionChart", function($resource) {

  return $resource( api + 'position_charts/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {

        $image = data.PositionChart.image;

        delete data.PositionChart.image;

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

        $image = data.PositionChart.image;

        delete data.PositionChart.image;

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