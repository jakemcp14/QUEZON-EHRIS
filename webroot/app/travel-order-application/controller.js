app.controller('TravelOrderApplicationController', function ($scope, TravelOrderApplication, $uibModalInstance) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true

  });



  $scope.pending = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['status'] = 0;

    options['per_employee'] = 1;

    TravelOrderApplication.query(options, function (e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrintPending = e.conditionsPrint;

        // paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.approved = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['status'] = 1;

    options['per_employee'] = 1;

    TravelOrderApplication.query(options, function (e) {

      if (e.ok) {

        $scope.datasApproved = e.data;

        $scope.conditionsPrintApproved = e.conditionsPrint;

        // paginator

        $scope.paginatorApproved = e.paginator;

        $scope.pagesApproved = paginator($scope.paginatorApproved, 5);

      }

    });

  }

  $scope.confirmed = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['status'] = 4;

    options['per_employee'] = 1;

    TravelOrderApplication.query(options, function (e) {

      if (e.ok) {

        $scope.datasConfirmed = e.data;

        $scope.conditionsPrintConfirmed = e.conditionsPrint;

        // paginator

        $scope.paginatorConfirmed = e.paginator;

        $scope.pagesConfirmed = paginator($scope.paginatorConfirmed, 5);

      }

    });

  }

  $scope.disapproved = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['status'] = 2;

    options['per_employee'] = 1;

    TravelOrderApplication.query(options, function (e) {

      if (e.ok) {

        $scope.datasDisapproved = e.data;

        $scope.conditionsPrintDispproved = e.conditionsPrint;

        // paginator

        $scope.paginatorDisapproved = e.paginator;

        $scope.pagesDisapproved = paginator($scope.paginatorDisapproved, 5);

      }

    });

  }

  $scope.cancelled = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['status'] = 3;

    options['per_employee'] = 1;

    TravelOrderApplication.query(options, function (e) {

      if (e.ok) {

        $scope.datasCancelled = e.data;

        $scope.conditionsPrintCancelled = e.conditionsPrint;

        // paginator

        $scope.paginatorCancelled = e.paginator;

        $scope.pagesCancelled = paginator($scope.paginatorCancelled, 5);

      }

    });

  }

  $scope.load = function (options) {

    $scope.pending(options);

    $scope.approved(options);

    $scope.confirmed(options);

    $scope.disapproved(options);

    $scope.cancelled(options);

  }

  $scope.load();

  $scope.reload = function (options) {

    $scope.search = {};

    $scope.advanceSearch = false;

    $scope.strSearch = '';

    $scope.load();

  }

  $scope.searching = function (search, type = null) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0) {

      $scope.load({

        search: search,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

      });

    } else {

      $scope.load({

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

      });

    }

  }

  $scope.advanceSearch = false;

  $scope.advance_search = function () {

    $scope.search = {};

    $scope.advanceSearch = false;

    $('.monthpicker').datepicker({ format: 'MM', autoclose: true, minViewMode: 'months', maxViewMode: 'months' });

    $('.input-daterange').datepicker({

      format: 'mm/dd/yyyy'

    });

    $('#advance-search-modal').modal('show');

  }

  $scope.searchFilter = function (search) {

    $scope.filter = false;

    $scope.advanceSearch = true;

    $scope.searchTxt = '';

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

      $scope.startDate = search.startDate;

      $scope.endDate = search.endDate;

    }

    $scope.load({

      date: $scope.dateToday,

      startDate: $scope.startDate,

      endDate: $scope.endDate

    });

    $('#advance-search-modal').modal('hide');

  }

  // remove

  $scope.remove = function (data) {

    bootbox.confirm('Are you sure you want to delete ' + data.reference + '?', function (b) {

      if (b) {

        TravelOrderApplication.remove({ id: data.id }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            $scope.load();

          } else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    });

  }

  $scope.print = function () {

    if ($scope.conditionsPrintPending !== '') {

      printTable(base + 'print/travel_order_application?print=1' + $scope.conditionsPrintPending);

    } else {

      printTable(base + 'print/travel_order_application?print=1');

    }

  }

  $scope.printApproved = function () {

    if ($scope.conditionsPrintApproved !== '') {

      printTable(base + 'print/travel_order_application?print=1' + $scope.conditionsPrintApproved);

    } else {

      printTable(base + 'print/travel_order_application?print=1');

    }

  }

  $scope.printConfirmed = function () {

    if ($scope.conditionsPrintConfirmed !== '') {

      printTable(base + 'print/travel_order_application?print=1' + $scope.conditionsPrintConfirmed);

    } else {

      printTable(base + 'print/travel_order_application?print=1');

    }

  }

  $scope.printDisapproved = function () {

    if ($scope.conditionsPrintDispproved !== '') {

      printTable(base + 'print/travel_order_application?print=1' + $scope.conditionsPrintDispproved);

    } else {

      printTable(base + 'print/travel_order_application?print=1');

    }

  }

  $scope.printCancelled = function () {

    if ($scope.conditionsPrintCancelled !== '') {

      printTable(base + 'print/travel_order_application?print=1' + $scope.conditionsPrintCancelled);

    } else {

      printTable(base + 'print/travel_order_application?print=1');

    }

  }

});

app.controller('TravelOrderApplicationAddController', function ($scope, TravelOrderApplication, Employee, Select) {

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

  });

  $scope.data = {

    TravelOrderApplication: {}

  };

  Select.get({ code: 'plantilla_office' }, function (e) {

    $scope.office = e.data;

  });

  Select.get({ code: 'travelapplication' }, function (e) {

    $scope.data.TravelOrderApplication.reference = e.data;

    Employee.get({ id: e.employeeId }, function (response) {

      $scope.data.TravelOrderApplication.employee_name = response.data.Employee.full_name;

      $scope.data.TravelOrderApplication.emp_num = response.data.Employee.employeeNumber;

      $scope.data.TravelOrderApplication.position = response.data.PlantillaPosition.name;

      $scope.data.TravelOrderApplication.contact = response.data.Employee.contact_no;

      $scope.data.TravelOrderApplication.designation = response.data.Employee.designation;

    });

  });

  $scope.save = function () {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({ code: 'travelapplication' }, function (e) {

        $scope.data.TravelOrderApplication.reference = e.data;

        TravelOrderApplication.save($scope.data, function (e) {


          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            window.location = '#/travel-order-application';

          } else {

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

app.controller('TravelOrderApplicationViewController', function ($scope, TravelOrderApplication, $routeParams) {

  $scope.id = $routeParams.id;

  $scope.load = function () {

    TravelOrderApplication.get({ id: $scope.id }, function (e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.print = function (id) {

    printTable(base + 'print/travel_order_application_view/' + id);

  }

  // remove 
  $scope.remove = function (data) {

    bootbox.confirm('Are you sure you want to remove ' + data.code + ' ?', function (c) {

      if (c) {

        TravelOrderApplication.remove({ id: data.id }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            window.location = "#/travel-order-application";

          }

        });

      }

    });

  }

    ;

});

app.controller('TravelOrderApplicationEditController', function ($scope, TravelOrderApplication, Select, Employee, $routeParams, Select) {

  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

  });

  $scope.data = {

    TravelOrderApplication: {}

  };

  Select.get({ code: 'plantilla_office' }, function (e) {

    $scope.office = e.data;

  });

  $scope.load = function () {

    TravelOrderApplication.get({ id: $scope.id }, function (e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.save = function () {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      TravelOrderApplication.update({ id: $scope.id }, $scope.data, function (e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text: e.msg,

          });

          window.location = '#/travel-order-application';

        } else {

          $.gritter.add({

            title: 'Warning!',

            text: e.msg,

          });
        }

      });

    }

  }

});

app.controller('AdminTravelOrderApplicationController', function ($scope, TravelOrderApplication) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true

  });

  $scope.pending = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['status'] = 0;

    TravelOrderApplication.query(options, function (e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrintPending = e.conditionsPrint;

        // paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.approved = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['status'] = 1;

    TravelOrderApplication.query(options, function (e) {

      if (e.ok) {

        $scope.datasApproved = e.data;

        $scope.conditionsPrintApproved = e.conditionsPrint;

        // paginator

        $scope.paginatorApproved = e.paginator;

        $scope.pagesApproved = paginator($scope.paginatorApproved, 5);

      }

    });

  }

  $scope.confirmed = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['status'] = 4;

    TravelOrderApplication.query(options, function (e) {

      if (e.ok) {

        $scope.datasConfirmed = e.data;

        $scope.conditionsPrintConfirmed = e.conditionsPrint;

        // paginator

        $scope.paginatorConfirmed = e.paginator;

        $scope.pagesConfirmed = paginator($scope.paginatorConfirmed, 5);

      }

    });

  }

  $scope.disapproved = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['status'] = 2;

    TravelOrderApplication.query(options, function (e) {

      if (e.ok) {

        $scope.datasDisapproved = e.data;

        $scope.conditionsPrintDispproved = e.conditionsPrint;

        // paginator

        $scope.paginatorDisapproved = e.paginator;

        $scope.pagesDisapproved = paginator($scope.paginatorDisapproved, 5);

      }

    });

  }

  $scope.cancelled = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['status'] = 3;

    TravelOrderApplication.query(options, function (e) {

      if (e.ok) {

        $scope.datasCancelled = e.data;

        $scope.conditionsPrintCancelled = e.conditionsPrint;

        // paginator

        $scope.paginatorCancelled = e.paginator;

        $scope.pagesCancelled = paginator($scope.paginatorCancelled, 5);

      }

    });

  }

  $scope.load = function (options) {

    $scope.pending(options);

    $scope.approved(options);

    $scope.confirmed(options);

    $scope.disapproved(options);

    $scope.cancelled(options);

  }

  $scope.load();

  $scope.reload = function (options) {

    $scope.search = {};

    $scope.advanceSearch = false;

    $scope.strSearch = '';

    $scope.load();

  }

  $scope.searching = function (search, type = null) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0) {

      $scope.load({

        search: search,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

      });

    } else {

      $scope.load({

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

      });

    }

  }

  $scope.advanceSearch = false;

  $scope.advance_search = function () {

    $scope.search = {};

    $scope.advanceSearch = false;

    $('.monthpicker').datepicker({ format: 'MM', autoclose: true, minViewMode: 'months', maxViewMode: 'months' });

    $('.input-daterange').datepicker({

      format: 'mm/dd/yyyy'

    });

    $('#advance-search-modal').modal('show');

  }

  $scope.searchFilter = function (search) {

    $scope.filter = false;

    $scope.advanceSearch = true;

    $scope.searchTxt = '';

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

      $scope.startDate = search.startDate;

      $scope.endDate = search.endDate;

    }

    $scope.load({

      date: $scope.dateToday,

      startDate: $scope.startDate,

      endDate: $scope.endDate

    });

    $('#advance-search-modal').modal('hide');

  }

  // remove

  $scope.remove = function (data) {

    bootbox.confirm('Are you sure you want to delete ' + data.reference + '?', function (b) {

      if (b) {

        TravelOrderApplication.remove({ id: data.id }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            $scope.load();

          } else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    });

  }

  $scope.print = function () {

    if ($scope.conditionsPrintPending !== '') {

      printTable(base + 'print/travel_order_application?print=1' + $scope.conditionsPrintPending);

    } else {

      printTable(base + 'print/travel_order_application?print=1');

    }

  }

  $scope.printApproved = function () {

    if ($scope.conditionsPrintApproved !== '') {

      printTable(base + 'print/travel_order_application?print=1' + $scope.conditionsPrintApproved);

    } else {

      printTable(base + 'print/travel_order_application?print=1');

    }

  }

  $scope.printConfirmed = function () {

    if ($scope.conditionsPrintConfirmed !== '') {

      printTable(base + 'print/travel_order_application?print=1' + $scope.conditionsPrintConfirmed);

    } else {

      printTable(base + 'print/travel_order_application?print=1');

    }

  }

  $scope.printDisapproved = function () {

    if ($scope.conditionsPrintDispproved !== '') {

      printTable(base + 'print/travel_order_application?print=1' + $scope.conditionsPrintDispproved);

    } else {

      printTable(base + 'print/travel_order_application?print=1');

    }

  }

  $scope.printCancelled = function () {

    if ($scope.conditionsPrintCancelled !== '') {

      printTable(base + 'print/travel_order_application?print=1' + $scope.conditionsPrintCancelled);

    } else {

      printTable(base + 'print/travel_order_application?print=1');

    }

  }

});

app.controller('AdminTravelOrderApplicationAddController', function ($scope, TravelOrderApplication, Employee, Select) {

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

  });

  $scope.data = {

    TravelOrderApplication: {}

  };

  Select.get({ code: 'plantilla_office' }, function (e) {

    $scope.office = e.data;

  });

  Select.get({ code: 'travelapplication' }, function (e) {

    $scope.data.TravelOrderApplication.reference = e.data;

  });

  $scope.searchEmployee = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['code'] = 'search-employees';

    Select.query(options, function (e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function (employee) {

    $scope.employee = {

      id: employee.id,

      code: employee.code,

      name: employee.name

    };

  }

  $scope.employeeData = function (id) {

    $scope.data.TravelOrderApplication.employee_id = $scope.employee.id;

    $scope.data.TravelOrderApplication.employee_name = $scope.employee.name;

    $scope.data.TravelOrderApplication.emp_num = $scope.employee.code;

    Employee.get({ id: $scope.data.TravelOrderApplication.employee_id }, function (response) {

      $scope.data.TravelOrderApplication.contact = response.data.Employee.contact_no;

      $scope.data.TravelOrderApplication.position = response.data.PlantillaPosition.name;

      $scope.data.TravelOrderApplication.designation = response.data.Employee.designation;

    });

  }

  $scope.save = function () {

    valid = $("#form").validationEngine('validate');

    if ($scope.data.TravelOrderApplication.employee_id == undefined || $scope.data.TravelOrderApplication.employee_id == null || $scope.data.TravelOrderApplication.employee_id == '') {

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    } else if (valid) {

      Select.get({ code: 'travelapplication' }, function (e) {

        $scope.data.TravelOrderApplication.reference = e.data;

        TravelOrderApplication.save($scope.data, function (e) {


          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            window.location = '#/admin-travel-order-application';

          } else {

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

app.controller('AdminTravelOrderApplicationViewController', function ($scope, TravelOrderApplication, $routeParams, TravelOrderApplicationApprove, TravelOrderApplicationConfirm, TravelOrderApplicationDisapproved, TravelOrderApplicationCancel) {

  $scope.id = $routeParams.id;

  $scope.load = function () {

    TravelOrderApplication.get({ id: $scope.id }, function (e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.approve = function (data) {

    bootbox.confirm('Are you sure you want to approve application ' + data.reference + '?', function (e) {

      if (e) {

        TravelOrderApplicationApprove.get({ id: data.id }, function (e) {

          if (e.ok) {

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'Travel Order Application has been approved.'

            });

          }

          window.location = "#/admin-travel-order-application";

        });

      }

    });

  }

  $scope.confirm = function (data) {

    bootbox.confirm('Are you sure you want to cancel application ' + data.reference + '?', function (b) {

      if (b) {

        TravelOrderApplicationConfirm.get({ id: data.id }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: 'Travel Order Application has been confirmed.'

            });

            $scope.load();

            window.location = "#/admin-travel-order-application";

          }

        });

      }

    });

  }

  $scope.cancel = function (data) {

    bootbox.confirm('Are you sure you want to cancel application ' + data.reference + '?', function (b) {

      if (b) {

        bootbox.prompt('REASON ?', function (result) {

          if (result) {

            $scope.data = {

              explanation: result

            };

            TravelOrderApplicationCancel.update({ id: data.id }, $scope.data, function (e) {

              if (e.ok) {

                $.gritter.add({

                  title: 'Successful!',

                  text: 'Travel Order Application has been cancelled.'

                });

                $scope.load();

                window.location = "#/admin-travel-order-application";

              }

            });

          }

        });

      }

    });

  }

  $scope.disapprove = function (data) {

    bootbox.confirm('Are you sure you want to disapprove application ' + data.reference + '?', function (b) {

      if (b) {

        bootbox.prompt('REASON ?', function (result) {

          if (result) {

            $scope.data = {

              explanation: result

            };

            TravelOrderApplicationDisapproved.update({ id: data.id }, $scope.data, function (e) {

              if (e.ok) {

                $.gritter.add({

                  title: 'Successful!',

                  text: 'Travel Order Application has been disapproved.'

                });

                $scope.load();

                window.location = "#/admin-travel-order-application";

              }

            });

          }

        });

      }

    });

  }

  $scope.print = function (id) {

    printTable(base + 'print/travel_order_application_view/' + id);

  }

  $scope.remove = function (data) {

    bootbox.confirm('Are you sure you want to remove ' + data.reference + ' ?', function (c) {

      if (c) {

        TravelOrderApplication.remove({ id: data.id }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            window.location = "#/travel-order-application";

          }

        });

      }

    });

  }

});

app.controller('AdminTravelOrderApplicationEditController', function ($scope, TravelOrderApplication, Select, Employee, $routeParams, Select) {

  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

  });

  $scope.data = {

    TravelOrderApplication: {}

  };

  Select.get({ code: 'plantilla_office' }, function (e) {

    $scope.office = e.data;

  });

  $scope.load = function () {

    TravelOrderApplication.get({ id: $scope.id }, function (e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.searchEmployee = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['code'] = 'search-employees';

    Select.query(options, function (e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function (employee) {

    $scope.employee = {

      id: employee.id,

      code: employee.code,

      name: employee.name

    };

  }

  $scope.employeeData = function (id) {

    $scope.data.TravelOrderApplication.employee_id = $scope.employee.id;

    $scope.data.TravelOrderApplication.employee_name = $scope.employee.name;

    $scope.data.TravelOrderApplication.emp_num = $scope.employee.code;

    Employee.get({ id: $scope.data.TravelOrderApplication.employee_id }, function (response) {

      $scope.data.TravelOrderApplication.contact = response.data.Employee.contact_no;

      $scope.data.TravelOrderApplication.position = response.data.PlantillaPosition.name;

      $scope.data.TravelOrderApplication.designation = response.data.Employee.designation;

    });

  }

  $scope.save = function () {

    valid = $("#form").validationEngine('validate');

    if ($scope.data.TravelOrderApplication.employee_id == undefined || $scope.data.TravelOrderApplication.employee_id == null || $scope.data.TravelOrderApplication.employee_id == '') {

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    } else if (valid) {

      TravelOrderApplication.update({ id: $scope.id }, $scope.data, function (e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text: e.msg,

          });

          window.location = '#/admin-travel-order-application';

        } else {

          $.gritter.add({

            title: 'Warning!',

            text: e.msg,

          });
        }

      });

    }

  }

}); 
