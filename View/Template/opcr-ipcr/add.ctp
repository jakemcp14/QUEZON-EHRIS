<div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW EMPLOYMENT CERTIFICATE REQUEST </div>
    <div class="panel-body">
        <div class="col-md-12">
            <form id="form">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr class="bg-info">
                                    <th class="text-center" colspan="2">EMPLOYEE INFORMATION</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th class="text-left" style="width: 15%"> EMPLOYEE NUMBER </th>
                                    <td class="text-left uppercase">{{ data.OpcrIpcrRequest.employee_number }}</td>
                                </tr>
                                <tr>
                                    <th class="text-left"> EMPLOYEE NAME </th>
                                    <td class="text-left uppercase">{{ data.OpcrIpcrRequest.employee_name }}</td>
                                </tr>
                                <tr>
                                    <th class="text-left"> OFFICE </th>
                                    <td class="text-left uppercase">{{ data.OpcrIpcrRequest.office }}</td>
                                </tr>
                                <tr>
                                    <th class="text-left"> POSITION </th>
                                    <td class="text-left uppercase">{{ data.OpcrIpcrRequest.position }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="clearfix"></div>
                    <hr>
                    <!-- <div class="col-md-3">
            <div class="form-group">
              <label> TYPE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.OpcrIpcrRequest.type" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="Certificate Only">Certificate Only</option>
                <option value="Certificate with gross">Certificate with gross</option>
              </select>
            </div>
          </div> -->
                    <div class="col-md-3">
                        <div class="form-group">
                            <label> DATE REQUESTED <i class="required">*</i></label>
                            <input type="text" class="form-control datepicker" id="date" ng-model="data.OpcrIpcrRequest.date_requested" data-validation-engine="validate[required]">
                        </div>
                    </div>



                    <div class="col-md-3">
                        <div class="form-group">
                            <label> REQUEST TYPE <i class="required">*</i></label>
                            <select ng-model="data.OpcrIpcrRequest.type_id" class="form-control">
                                <option value="1">OPCR</option>
                                <option value="2">IPCR</option>
                            </select>
                        </div>
                    </div>


                    <div class="clearfix"></div>
                    <hr>

                    <div class="col-md-12">
                        <ul class="list-group">
                            <div class="col-md-3">
                                <span class="btn btn-primary btn-block btn-sm btn-file">
                                    UPLOAD FILE
                                    <input ng-file-model="files" id="opcrImage" multiple="multiple" name="picture" class="form-control" type="file">
                                </span>
                            </div>
                        </ul>
                        <div class="clearfix"></div>
                        <div id="upload_prev"></div>
                    </div>
                </div>
            </form>
        </div>
        <div class="clearfix"></div>
        <hr>
        <div class="row">
            <div class="col-md-2 pull-right">
                <button class="btn btn-primary btn-sm btn-block" ng-click="save();saveImages(files);">SAVE</button>
            </div>
        </div>
    </div>
</div>


<script>
    $(document).on('click', '#close', function() {
        $(this).parents('span').remove();

    })

    document.getElementById('opcrImage').onchange = uploadOnChange;

    function uploadOnChange() {

        var filename = this.value;

        var lastIndex = filename.lastIndexOf("\\");

        if (lastIndex >= 0) {

            filename = filename.substring(lastIndex + 1);

        }

        var files = $('#opcrImage')[0].files;

        for (var i = 0; i < files.length; i++) {

            $("#upload_prev").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id = "close" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');

        }
    }
</script>