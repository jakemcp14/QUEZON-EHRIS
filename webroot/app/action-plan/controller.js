app.controller('ActionPlanContoller', function ($scope, ActionPlan) {

    $scope.today = Date.parse('today').toString('MM/dd/yyyy');

    $('.datepicker').datepicker({

        format: 'mm/dd/yyyy',

        autoclose: true,

        todayHighlight: true

    });

    // load data

    $scope.load = function (options) {

        options = typeof options !== 'undefined' ? options : {};

        ActionPlan.query(options, function (e) {

            if (e.ok) {

                $scope.actionplans = e.data;

                $scope.conditionsPrint = e.conditionsPrint;

                //pagination

                $scope.paginator = e.paginator;

                $scope.pages = paginator($scope.paginator, 5);

            }

        });

    }

    $scope.reload = function (options) {

        $scope.search = {};

        $scope.searchTxt = '';

        $scope.dateToday = null;

        $scope.startDate = null;

        $scope.endDate = null;

        $scope.load();

    }

    $scope.load();

    $scope.searchy = function (search) {

        search = typeof search !== 'undefined' ? search : '';

        $scope.searchTxts = search;

        if (search.length > 0) {

            $scope.load({

                search: search,

                date: $scope.dateToday,

                startDate: $scope.startDate,

                endDate: $scope.endDate

            });

        } else {

            $scope.load({

                date: $scope.dateToday,

                startDate: $scope.startDate,

                endDate: $scope.endDate

            });

        }

    }

    $scope.advanceSearch = false;

    $scope.advance_search = function () {

        $scope.search = {};

        $scope.advanceSearch = false;

        $('.monthpicker').datepicker({ format: 'MM', autoclose: true, minViewMode: 'months', maxViewMode: 'months' });

        $('.input-daterange').datepicker({ format: 'mm/dd/yyyy' });

        $('#advance-search-modal').modal('show');

    }

    $scope.searchFilter = function (search) {

        $scope.filter = false;

        $scope.advanceSearch = true;

        $scope.dateToday = null;

        $scope.startDate = null;

        $scope.endDate = null;

        if (search.filterBy == 'today') {

            $scope.dateToday = Date.parse($scope.today).toString('yyyy-MM-dd');

        } else if (search.filterBy == 'date') {

            $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');

        } else if (search.filterBy == 'month') {

            date = $('.monthpicker').datepicker('getDate');

            year = date.getFullYear();

            month = date.getMonth() + 1;

            lastDay = new Date(year, month, 0);

            if (month < 10) month = '0' + month;

            $scope.startDate = year + '-' + month + '-01';

            $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

        } else if (search.filterBy == 'this-month') {

            date = new Date();

            year = date.getFullYear();

            month = date.getMonth() + 1;

            lastDay = new Date(year, month, 0);

            if (month < 10) month = '0' + month;

            $scope.startDate = year + '-' + month + '-01';

            $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

        } else if (search.filterBy == 'custom-range') {

            $scope.startDate = Date.parse(search.startDate).toString('yyyy-MM-dd');

            $scope.endDate = Date.parse(search.endDate).toString('yyyy-MM-dd');

        }

        $scope.load({

            date: $scope.dateToday,

            startDate: $scope.startDate,

            endDate: $scope.endDate

        });

        $('#advance-search-modal').modal('hide');

    }

    $scope.print = function () {

        date = "";

        if ($scope.conditionsPrint !== '') {


            printTable(base + 'print/action_plan?print=1' + $scope.conditionsPrint);

        } else {

            printTable(base + 'print/action_plan?print=1');

        }

    }

    // remove 

    $scope.remove = function (data) {

        bootbox.confirm('Are you sure you want to remove ' + data.code + ' ?', function (c) {

            if (c) {

                ActionPlan.remove({ id: data.id }, function (e) {

                    if (e.ok) {

                        $.gritter.add({

                            title: 'Successful!',

                            text: e.msg,

                        });

                        $scope.load();

                    } else {

                        $.gritter.add({

                            title: 'Warning!',

                            text: e.msg,

                        });

                        $scope.load();

                    }

                });

            }

        });

    }

});

app.controller('ActionPlanAddContoller', function ($scope, ActionPlan, Select) {

    $('#form').validationEngine('attach');

    $scope.today = Date.parse('today').toString('MM/dd/yyyy');

    $('.datepicker').datepicker({

        format: 'mm/dd/yyyy',

        autoclose: true,

        todayHighlight: true,

    });

    $scope.data = {

        CalendarActivity: {

            date: $scope.today

        },

        CalendarActivitySub: []

    };

    Select.get({ code: 'learning-code' }, function (e) {

        $scope.data.ActionPlan.code = e.data;

    });


    // add Activity



    $scope.searchNominee = function (options) {

        options = typeof options !== 'undefined' ? options : {};

        options['code'] = 'search-employees';

        Select.query(options, function (e) {

            $scope.employees = e.data.result;

            $scope.employee = {};

            // paginator

            $scope.paginator = e.data.paginator;

            $scope.pages = paginator($scope.paginator, 10);

            $("#searched-employee1-modal").modal('show');

        });

    }

    $scope.selectedNominated = function (employee) {

        $scope.employee = {

            id: employee.id,

            name: employee.name

        };

    }

    $scope.nominatedByData = function (id) {

        $scope.data.ActionPlan.employee_name = $scope.employee.name;

        $scope.data.ActionPlan.employee_id = $scope.employee.id;

    }


    $scope.addRecord = function () {

        $('#record_form').validationEngine('attach');

        $scope.record = {};

        $('#add-record-modal').modal('show');

    }

    $scope.saveRecord = function (data) {

        valid = $("#record_form").validationEngine('validate');

        if (valid) {

            $scope.data.CalendarActivitySub.push(data);

            $('#add-record-modal').modal('hide');

        }

    }

    $scope.editRecord = function (index, data) {

        $('#edit_record_form').validationEngine('attach');

        data.index = index;

        $scope.record = data;

        $('#edit-record-modal').modal('show');

    }

    $scope.updateRecord = function (data) {

        valid = $("#edit_record_form").validationEngine('validate');

        if (valid) {

            $scope.data.CalendarActivitySub[data.index] = data;

            $('#edit-record-modal').modal('hide');

        }

    }

    $scope.removeRecord = function (index) {

        $scope.data.CalendarActivitySub.splice(index, 1);

    }

    $scope.save = function () {

        valid = $("#form").validationEngine('validate');

        if (valid) {

            Select.get({ code: 'activity-code' }, function (e) {

                $scope.data.CalendarActivity.code = e.data;

                $('#save').attr('disabled', true);

                ActionPlan.save($scope.data, function (e) {

                    if (e.ok) {

                        $.gritter.add({

                            title: 'Successful!',

                            text: e.msg,

                        });

                        window.location = '#/learning-action-plan';

                    } else {

                        $('#save').attr('disabled', false);

                        $.gritter.add({

                            title: 'Warning!',

                            text: e.msg,

                        });

                    }

                });

            });

        }

    }

});

app.controller('ActionPlanViewContoller', function ($scope, ActionPlan, $routeParams) {

    $scope.data = {};

    $scope.id = $routeParams.id;

    // load 

    $scope.load = function () {

        ActionPlan.get({ id: $scope.id }, function (e) {

            $scope.data = e.data;

        });

    }

    $scope.load();


       $scope.print = function () {

        if ($scope.id !== '') {


            printTable(base + 'print/action_plan_view/' + $scope.id );

        } else {

            printTable(base + 'print/action_plan?print=1');

        }

    }

    // remove 
    $scope.remove = function (data) {

        bootbox.confirm('Are you sure you want to remove ' + data.code + ' ?', function (c) {

            if (c) {

                Activity.remove({ id: data.id }, function (e) {

                    if (e.ok) {

                        $.gritter.add({

                            title: 'Successful!',

                            text: e.msg,

                        });

                        window.location = "#/learning-action-plan";

                    }

                });

            }

        });

    }

});

app.controller('ActionPlanEditContoller', function ($scope, ActionPlan, $routeParams, Select) {

    $('#form').validationEngine('attach');

    $scope.today = Date.parse('today').toString('MM/dd/yyyy');

    $('.datepicker').datepicker({

        format: 'mm/dd/yyyy',

        autoclose: true,

        todayHighlight: true,

    });

    $scope.data = {

        CalendarActivity: {

            date: $scope.today

        },

        CalendarActivitySub: []

    };

    $scope.id = $routeParams.id;


    // load 

    $scope.load = function () {

        ActionPlan.get({ id: $scope.id }, function (e) {

            $scope.data = e.data;

        });

    }

    $scope.load();


    // add Activity

    $scope.addRecord = function () {

        $('#record_form').validationEngine('attach');

        $scope.record = {};

        $('#add-record-modal').modal('show');

    }

    $scope.saveRecord = function (data) {

        valid = $("#record_form").validationEngine('validate');

        if (valid) {

            $scope.data.CalendarActivitySub.push(data);

            $('#add-record-modal').modal('hide');

        }

    }

    $scope.editRecord = function (index, data) {

        $('#edit_record_form').validationEngine('attach');

        data.index = index;

        $scope.record = data;

        $('#edit-record-modal').modal('show');

    }

    $scope.updateRecord = function (data) {

        valid = $("#edit_record_form").validationEngine('validate');

        if (valid) {

            $scope.data.CalendarActivitySub[data.index] = data;

            $('#edit-record-modal').modal('hide');

        }

    }

    $scope.removeRecord = function (index) {

        $scope.data.CalendarActivitySub.splice(index, 1);

    }

    $scope.save = function () {

        valid = $("#form").validationEngine('validate');

        if (valid) {

            $('#save').attr('disabled', true);

            ActionPlan.update({ id: $scope.id }, $scope.data, function (e) {

                if (e.ok) {

                    $.gritter.add({

                        title: 'Successful!',

                        text: e.msg,

                    });

                    window.location = '#/learning-action-plan';

                } else {

                    $('#save').attr('disabled', false);

                    $.gritter.add({

                        title: 'Warning!',

                        text: e.msg,

                    });

                }

            });

        }

    }

}); 
