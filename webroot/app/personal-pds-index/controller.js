app.controller('PersonalPdsAdminIndexController', function ($scope, PersonalPdsIndex, PersonalPdsIndexApprove, PersonalPdsIndexEditRequest) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true

  });





  // $scope.pending = function (options) {

  //   options = typeof options !== 'undefined' ? options : {};

  //   options['status'] = 0;

  //   PersonalPdsIndex.query(options, function (e) {

  //     if (e.ok) {

  //       $scope.datas = e.data;

  //       $scope.conditionsPrintPending = e.conditionsPrint;

  //       // paginator

  //       $scope.paginator = e.paginator;

  //       $scope.pages = paginator($scope.paginator, 5);

  //     }

  //   });

  // }


  // $scope.approved = function (options) {

  //   options = typeof options !== 'undefined' ? options : {};

  //   options['status'] = 1;

  //   PersonalPdsIndex.query(options, function (e) {

  //     if (e.ok) {

  //       $scope.datasApproved = e.data;

  //       $scope.conditionsPrintApproved = e.conditionsPrint;

  //       // paginator

  //       $scope.paginatorApproved = e.paginator;

  //       $scope.pagesApproved = paginator($scope.paginatorApproved, 5);

  //     }

  //   });

  // }

  // $scope.confirmed = function (options) {

  //   options = typeof options !== 'undefined' ? options : {};

  //   options['status'] = 4;

  //   PersonalPdsIndex.query(options, function (e) {

  //     if (e.ok) {

  //       $scope.datasConfirmed = e.data;

  //       $scope.conditionsPrintConfirmed = e.conditionsPrint;

  //       // paginator

  //       $scope.paginatorConfirmed = e.paginator;

  //       $scope.pagesConfirmed = paginator($scope.paginatorConfirmed, 5);

  //     }

  //   });

  // }

  // $scope.disapproved = function (options) {

  //   options = typeof options !== 'undefined' ? options : {};

  //   options['status'] = 2;

  //   PersonalPdsIndex.query(options, function (e) {

  //     if (e.ok) {

  //       $scope.datasDisapproved = e.data;

  //       $scope.conditionsPrintDispproved = e.conditionsPrint;

  //       // paginator

  //       $scope.paginatorDisapproved = e.paginator;

  //       $scope.pagesDisapproved = paginator($scope.paginatorDisapproved, 5);

  //     }

  //   });

  // }

  // $scope.cancelled = function (options) {

  //   options = typeof options !== 'undefined' ? options : {};

  //   options['status'] = 3;

  //   PersonalPdsIndex.query(options, function (e) {

  //     if (e.ok) {

  //       $scope.datasCancelled = e.data;

  //       $scope.conditionsPrintCancelled = e.conditionsPrint;

  //       // paginator

  //       $scope.paginatorCancelled = e.paginator;

  //       $scope.pagesCancelled = paginator($scope.paginatorCancelled, 5);

  //     }

  //   });

  // }

  // $scope.load = function (options) {

  //   $scope.pending(options);

  //   $scope.approved(options);

  //   $scope.confirmed(options);

  //   $scope.disapproved(options);

  //   $scope.cancelled(options);

  // }
  $scope.statusTabs = [
    { key: 'pending', label: 'PENDING', status: 0 },
    { key: 'approved', label: 'APPROVED', status: 1 },
    { key: 'confirmed', label: 'CONFIRMED', status: 4 },
    { key: 'disapproved', label: 'DISAPPROVED', status: 2 },
    { key: 'cancelled', label: 'CANCELLED', status: 3 }
  ];

  $scope.lists = {};       // lists['pending'] = [...]
  $scope.paginators = {};
  $scope.pageLists = {};
  $scope.printConds = {};

  $scope.filters = function () {
    return {
      search: $scope.strSearch,
      date: $scope.dateToday,
      startDate: $scope.startDate,
      endDate: $scope.endDate
    };
  };

  $scope.fetch = function (tab, options) {
    var params = angular.extend({}, $scope.filters(), options || {});
    params.status = tab.status;

    PersonalPdsIndex.query(params, function (e) {
      if (e.ok) {
        $scope.lists[tab.key] = e.data;
        $scope.printConds[tab.key] = e.conditionsPrint;
        $scope.paginators[tab.key] = e.paginator;
        $scope.pageLists[tab.key] = paginator(e.paginator, 5);
      }
    });
  };

  $scope.load = function (options) {
    angular.forEach($scope.statusTabs, function (tab) {
      $scope.fetch(tab, options);
    });
  };

  $scope.goTo = function (tab, page) {
    var p = $scope.paginators[tab.key];
    if (!p || page < 1 || page > p.pageCount) return;
    $scope.fetch(tab, { page: page });
  };

  $scope.load();

  $scope.reload = function () {
    $scope.search = {};
    $scope.advanceSearch = false;
    $scope.strSearch = '';
    $scope.dateToday = null;
    $scope.startDate = null;
    $scope.endDate = null;
    $scope.load();
  };

  $scope.searching = function (search) {
    $scope.strSearch = search || '';
    $scope.load();
  };

  $scope.print = function (tab) {
    var cond = $scope.printConds[tab.key] || '';
    printTable(base + 'print/pds_approval?print=1' + cond);
  };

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

    bootbox.confirm('Are you sure you want to delete ' + data.emp_num + '?', function (b) {

      if (b) {

        PersonalPdsIndex.remove({ id: data.id }, function (e) {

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
  $scope.approve = function (data) {

    bootbox.confirm('Are you sure you want to approve ' + data.emp_num + '?', function (b) {

      if (b) {

        PersonalPdsIndexEditRequest.save({ id: data.id }, function (e) {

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

  // $scope.print = function () {

  //   if ($scope.conditionsPrintPending !== '') {

  //     printTable(base + 'print/pds_approval?print=1' + $scope.conditionsPrintPending);

  //   } else {

  //     printTable(base + 'print/pds_approval?print=1');

  //   }

  // }

  // $scope.print = function (tab, type) {
  //   var cond = $scope.printConds[tab.key + '-' + type.key] || '';
  //   printTable(base + 'print/pds_approval?print=1' + cond);
  // };

  $scope.printApproved = function () {

    if ($scope.conditionsPrintApproved !== '') {

      printTable(base + 'print/pds_approval?print=1' + $scope.conditionsPrintApproved);

    } else {

      printTable(base + 'print/pds_approval?print=1');

    }

  }

  $scope.printConfirmed = function () {

    if ($scope.conditionsPrintApproved !== '') {

      printTable(base + 'print/pds_approval?print=1' + $scope.conditionsPrintConfirmed);

    } else {

      printTable(base + 'print/pds_approval?print=1');

    }

  }

  $scope.printDisapproved = function () {

    if ($scope.conditionsPrintDispproved !== '') {

      printTable(base + 'print/pds_approval?print=1' + $scope.conditionsPrintDispproved);

    } else {

      printTable(base + 'print/pds_approval?print=1');

    }

  }

  $scope.printCancelled = function () {

    if ($scope.conditionsPrintCancelled !== '') {

      printTable(base + 'print/pds_approval?print=1' + $scope.conditionsPrintCancelled);

    } else {

      printTable(base + 'print/pds_approval?print=1');

    }

  }

});

app.controller('PersonalPdsAdminViewController', function ($scope, $routeParams, DeleteSelected, PersonalPdsIndex, PersonalPdsIndexEdit, Select, PdsApprove, PdsConfirm, PdsDisapproved, PdsCancel) {

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function () {

    PersonalPdsIndexEdit.get({ id: $scope.id }, function (e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.approve = function (data) {

    bootbox.confirm('Are you sure you want to approve application ' + data.Employee.employeeNumber + '?', function (e) {

      if (e) {

        PdsApprove.get({ id: data.PdsRequest.id }, function (e) {

          if (e.ok) {

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'PDS has been approved.'

            });

          }

          window.location = "#/pds-approvals";

        });

      }

    });

  }

  $scope.confirm = function (data) {

    bootbox.confirm('Are you sure you want to confirm application ' + data.Employee.employeeNumber + '?', function (e) {

      if (e) {

        PdsConfirm.get({ id: data.PdsRequest.id }, function (e) {

          if (e.ok) {

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'PDS has been confirmed.'

            });

            window.location = "#/pds-approvals";

          }

        });

      }

    });

  }

  $scope.cancel = function (data) {

    bootbox.confirm('Are you sure you want to cancel application ' + data.Employee.employeeNumber + '?', function (b) {

      if (b) {

        bootbox.prompt('REASON ?', function (result) {

          if (result) {

            $scope.data = {

              explanation: result

            };

            PdsCancel.update({ id: data.PdsRequest.id }, $scope.data, function (e) {

              if (e.ok) {

                $.gritter.add({

                  title: 'Successful!',

                  text: 'PDS has been cancelled.'

                });

                $scope.load();

                window.location = "#/pds-approvals";

              }

            });

          }

        });

      }

    });

  }

  $scope.disapprove = function (data) {

    bootbox.confirm('Are you sure you want to disapprove application ' + data.Employee.employeeNumber + '?', function (b) {

      if (b) {

        bootbox.prompt('REASON ?', function (result) {

          if (result) {

            $scope.data = {

              explanation: result

            };

            PdsDisapproved.update({ id: data.PdsRequest.id }, $scope.data, function (e) {

              if (e.ok) {

                $.gritter.add({

                  title: 'Successful!',

                  text: 'PDS has been disapproved.'

                });

                $scope.load();

                window.location = "#/pds-approvals";

              }

            });

          }

        });

      }

    });

  }

});

app.controller('PersonalPdsIndexEditController', function ($scope, $routeParams, PersonalPdsIndex, Select, PersonalPdsIndexEditRequest) {

  $scope.employeeId = $routeParams.id;

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Employee: {

      image: null,

    },

    EmployeePreviousEmployer: [],

    EmployeeSalary: [],

    EmployeeChildren: [],

    EmployeeBonus: [],

    EmployeePds: {},

    EmployeeService: [],

    EmployeeVoluntary: [],

    EmployeeLearning: [],

    EmployeeOther: [],

    EmployeeReference: []

  };




  // departments selection

  Select.get({ code: 'countries' }, function (e) {

    $scope.countries = e.data;

  });

  // departments selection

  Select.get({ code: 'departments' }, function (e) {

    $scope.departments = e.data;

  });

  // positions selection

  $scope.getPosition = function (deptId) {

    Select.get({ code: 'positions', dept_id: deptId }, function (e) {

      $scope.positions = e.data;

    });

  }

  // status selection

  Select.get({ code: 'status' }, function (e) {

    $scope.status = e.data;

  });


  // cats selection

  Select.get({ code: 'categories' }, function (e) {

    $scope.cats = e.data;

  });

  // types selection

  Select.get({ code: 'types' }, function (e) {

    $scope.types = e.data;

  });


  // load

  $scope.load = function () {

    Select.get({ code: '' }, function (e) {

      PersonalPdsIndex.get({ id: e.employeeId }, function (e) {

        $scope.data = e.data;

        $scope.employeeId = e.employeeId;

        // disabled them all select and input

        if ($scope.data.Employee.flag == 0) {
          $('input').prop('disabled', true);
          $('select').prop('disabled', true);

        }

      });

    });

  }

  $scope.load();


  $scope.request_edit = function (data) {

    valid = $("#form").validationEngine('validate');

    if (valid) {


      bootbox.confirm('Are you sure you want request enabling the PDS ?', function (b) {

        if (b) {

          $('#save').attr('disabled', true);

          PersonalPdsIndex.update({ id: $scope.employeeId }, $scope.data, function (e) {

            if (e.ok) {

              $.gritter.add({

                title: 'Successful!',

                text: e.msg

              });

              window.location = '#/personal-pds-index/edit';

            } else {

              $('#save').attr('disabled', false);

              $.gritter.add({

                title: 'Warning!',

                text: e.msg

              });

            }

          });

        }

      });

    }

  }

  $scope.printPds = function (id) {

    // Select.get({ code: '' },function(e){

    printTable(base + 'print/employeePds/' + id);

    // });

  }

  $scope.transfer = function () {

    $scope.data.Employee.permanent_house_no = $scope.data.Employee.residential_house_no;

    $scope.data.Employee.permanent_street = $scope.data.Employee.residential_street;

    $scope.data.Employee.permanent_subdivision = $scope.data.Employee.residential_subdivision;

    $scope.data.Employee.permanent_barangay = $scope.data.Employee.residential_barangay;

    $scope.data.Employee.permanent_city = $scope.data.Employee.residential_city;

    $scope.data.Employee.permanent_province = $scope.data.Employee.residential_province;

    $scope.data.Employee.permanent_zip = $scope.data.Employee.residential_zip;

  }

  // add voluntary work

  $scope.addVoluntary = function () {

    $('#voluntary_form').validationEngine('attach');

    $scope.voluntary = {};

    $('#add-voluntary-modal').modal('show');

  }

  $scope.saveVoluntary = function (data) {

    valid = $("#voluntary_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeVoluntary.push(data);

      $('#add-voluntary-modal').modal('hide');

    }

  }

  $scope.editVoluntary = function (index, data) {

    $('#edit_voluntary_form').validationEngine('attach');

    data.index = index;

    $scope.voluntary = data;

    $('#edit-voluntary-modal').modal('show');

  }

  $scope.updateVoluntary = function (data) {

    valid = $("#edit_voluntary_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeVoluntary[data.index] = data;

      $('#edit-voluntary-modal').modal('hide');

    }

  }

  $scope.removeVoluntary = function (index) {

    $scope.data.EmployeeVoluntary.splice(index, 1);

  }

  // add learning

  $scope.addLearning = function () {

    $('#learning_form').validationEngine('attach');

    $scope.learning = {};

    $('#add-learning-modal').modal('show');

  }

  $scope.saveLearning = function (data) {

    valid = $("#learning_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeLearning.push(data);

      $('#add-learning-modal').modal('hide');

    }

  }

  $scope.editLearning = function (index, data) {

    $('#edit_learning_form').validationEngine('attach');

    data.index = index;

    $scope.learning = data;

    $('#edit-learning-modal').modal('show');

  }

  $scope.updateLearning = function (data) {

    valid = $("#edit_learning_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeLearning[data.index] = data;

      $('#edit-learning-modal').modal('hide');

    }

  }

  $scope.removeLearning = function (index) {

    $scope.data.EmployeeLearning.splice(index, 1);

  }

  // add other

  $scope.addOther = function () {

    $('#other_form').validationEngine('attach');

    $scope.other = {};

    $('#add-other-modal').modal('show');

  }

  $scope.saveOther = function (data) {

    valid = $("#other_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeOther.push(data);

      $('#add-other-modal').modal('hide');

    }

  }

  $scope.editOther = function (index, data) {

    $('#edit_other_form').validationEngine('attach');

    data.index = index;

    $scope.other = data;

    $('#edit-other-modal').modal('show');

  }

  $scope.updateOther = function (data) {

    valid = $("#edit_learning_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeOther[data.index] = data;

      $('#edit-other-modal').modal('hide');

    }

  }

  $scope.removeOther = function (index) {

    $scope.data.EmployeeOther.splice(index, 1);

  }

  // add reference

  $scope.addReference = function () {

    $('#reference_form').validationEngine('attach');

    $scope.reference = {};

    $('#add-reference-modal').modal('show');

  }

  $scope.saveReference = function (data) {

    valid = $("#reference_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeReference.push(data);

      $('#add-reference-modal').modal('hide');

    }

  }

  $scope.editReference = function (index, data) {

    $('#edit_reference_form').validationEngine('attach');

    data.index = index;

    $scope.reference = data;

    $('#edit-reference-modal').modal('show');

  }

  $scope.updateReference = function (data) {

    valid = $("#edit_reference_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeReference[data.index] = data;

      $('#edit-reference-modal').modal('hide');

    }

  }

  $scope.removeReference = function (index) {

    $scope.data.EmployeeReference.splice(index, 1);

  }

  // add previous employer

  $scope.addWork = function () {

    $('#work_form').validationEngine('attach');

    $scope.work = {};

    $('#add-work-modal').modal('show');

  }

  $scope.saveWork = function (data) {

    valid = $("#work_form").validationEngine('validate');

    if (valid) {

      data.salary = number_format(data.salary, 2, '.', '');

      $scope.data.EmployeePreviousEmployer.push(data);

      $('#add-work-modal').modal('hide');

    }

  }

  $scope.editWork = function (index, data) {

    $('#edit_work_form').validationEngine('attach');

    data.index = index;

    $scope.work = data;

    $('#edit-work-modal').modal('show');

  }

  $scope.updateWork = function (data) {

    valid = $("#edit_work_form").validationEngine('validate');

    if (valid) {

      data.salary = number_format(data.salary, 2, '.', '');

      $scope.data.EmployeePreviousEmployer[data.index] = data;

      $('#edit-work-modal').modal('hide');

    }

  }

  $scope.removeWork = function (index) {

    $scope.data.EmployeePreviousEmployer.splice(index, 1);

  }

  // add  service eligibility

  $scope.addService = function () {

    $('#service_form').validationEngine('attach');

    $scope.service = {};

    $('#add-service-modal').modal('show');

  }

  $scope.saveService = function (data) {

    valid = $("#service_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeService.push(data);

      $('#add-service-modal').modal('hide');

    }

  }

  $scope.editService = function (index, data) {

    $('#edit_work_form').validationEngine('attach');

    data.index = index;

    $scope.service = data;

    $('#edit-service-modal').modal('show');

  }

  $scope.updateService = function (data) {

    valid = $("#edit_work_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeService[data.index] = data;

      $('#edit-service-modal').modal('hide');

    }

  }

  $scope.removeService = function (index) {

    $scope.data.EmployeeService.splice(index, 1);

  }


  // add salary

  $scope.addSalary = function () {

    $('#salary_form').validationEngine('attach');

    $scope.salary = {};

    $('#add-salary-modal').modal('show');

  }

  $scope.saveSalary = function (data) {

    valid = $("#salary_form").validationEngine('validate');

    if (valid) {

      data.daily_rate = number_format(data.daily_rate, 2, '.', '');

      data.annual_salary = number_format(data.annual_salary, 2, '.', '');

      $scope.data.EmployeeSalary.push(data);

      $('#add-salary-modal').modal('hide');

    }

  }

  $scope.editSalary = function (index, data) {

    $('#edit_salary_form').validationEngine('attach');

    data.index = index;

    $scope.work = data;

    $('#edit-salary-modal').modal('show');

  }

  $scope.updateSalary = function (data) {

    valid = $("#edit_salary_form").validationEngine('validate');

    if (valid) {

      data.daily_rate = number_format(data.daily_rate, 2, '.', '');

      data.annual_salary = number_format(data.annual_salary, 2, '.', '');

      $scope.data.EmployeeSalary[data.index] = data;

      $('#edit-salary-modal').modal('hide');

    }

  }

  $scope.removeSalary = function (index) {

    $scope.data.EmployeeSalary.splice(index, 1);

  }

  // add bonus

  $scope.addBonus = function () {

    $('#bonus_form').validationEngine('attach');

    $scope.bonus = {};

    $('#add-bonus-modal').modal('show');

  }

  $scope.saveBonus = function (data) {

    valid = $("#bonus_form").validationEngine('validate');

    if (valid) {

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.EmployeeBonus.push(data);

      $('#add-bonus-modal').modal('hide');

    }

  }

  $scope.editBonus = function (index, data) {

    $('#edit_bonus_form').validationEngine('attach');

    data.index = index;

    $scope.bonus = data;

    $('#edit-bonus-modal').modal('show');

  }

  $scope.updateBonus = function (data) {

    valid = $("#edit_bonus_form").validationEngine('validate');

    if (valid) {

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.EmployeeBonus[data.index] = data;

      $('#edit-bonus-modal').modal('hide');

    }

  }

  $scope.removeBonus = function (index) {

    $scope.data.EmployeeBonus.splice(index, 1);

  }


  $scope.addChild = function () {

    $('#child_form').validationEngine('attach');

    $scope.adata = {};

    $('#add-child-modal').modal('show');

  }

  $scope.saveChild = function (data) {

    valid = $("#child_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeChildren.push(data);

      $('#add-child-modal').modal('hide');

      $scope.countChildren();

    }

  }

  $scope.removeChild = function (index) {

    $scope.data.EmployeeChildren.splice(index, 1);

    $scope.countChildren();

  }

  $scope.countChildren = function () {

    if ($scope.data.EmployeeChildren.length != 0) {

      $scope.data.EmployeePds.numberOfChildren = $scope.data.EmployeeChildren.length;

    } else {

      $scope.data.EmployeePds.numberOfChildren = '';

    }

  }

  $scope.cancel = function () {

    bootbox.confirm('Are you sure you want to cancel this transaction ?', function (b) {

      if (b) {

        window.location = '#/employees';

      }

    });

  }

  $scope.isPlace = false;

  // save employee

  $scope.update = function (data) {

    valid = $("#form").validationEngine('validate');

    if (valid) {


      bootbox.confirm('Are you sure you want request this changes to your PDS ?', function (b) {

        if (b) {

          $('#save').attr('disabled', true);

          PersonalPdsIndex.update({ id: $scope.employeeId }, $scope.data, function (e) {

            if (e.ok) {

              $.gritter.add({

                title: 'Successful!',

                text: e.msg

              });

              window.location = '#/personal-pds-index/edit';

            } else {

              $('#save').attr('disabled', false);

              $.gritter.add({

                title: 'Warning!',

                text: e.msg

              });

            }

          });

        }

      });

    }

  }

});

