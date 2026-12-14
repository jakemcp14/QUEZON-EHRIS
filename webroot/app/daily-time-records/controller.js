app.controller(
  "DailyTimeRecordController",
  function ($scope, $timeout, DailyTimeRecord, Select) {
    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    // Initialize drag and drop sorting
    $scope.initSortable = function() {
      $timeout(function() {
        var $sortable = $("#sortable-dtr-list");
        if ($sortable.length && typeof $sortable.sortable === 'function') {
          if ($sortable.hasClass('ui-sortable')) {
            $sortable.sortable('destroy');
          }
          $sortable.sortable({
            items: '> tr',
            handle: 'td',
            axis: 'y',
            cursor: 'move',
            opacity: 0.7,
            placeholder: 'sortable-placeholder',
            helper: function(e, ui) {
              var $helper = ui.clone();
              $helper.children().each(function(index) {
                $(this).width(ui.children().eq(index).width());
              });
              return $helper;
            },
            appendTo: 'body',
            distance: 5,
            scroll: true,
            forcePlaceholderSize: true,
            cancel: 'a,button,input,textarea,select,option',
            start: function(e, ui) {
              ui.placeholder.height(ui.item.height());
              ui.placeholder.width(ui.item.width());
              ui.placeholder.css('display', 'table-row');
            },
            stop: function(e, ui) {
              $scope.onReorder();
            }
          }).disableSelection();
        }
      }, 200);
    };

    // load data

    $scope.load = function (options) {
      options = typeof options !== "undefined" ? options : {};

      DailyTimeRecord.query(options, function (e) {
        if (e.ok) {
          $scope.dtrs = e.data;

          $scope.applySavedOrder();

          $scope.conditionsPrint = e.conditionsPrint;

          //pagination

          $scope.paginator = e.paginator;

          $scope.pages = paginator($scope.paginator, 5);

          // Initialize sortable after data loads
          $scope.initSortable();
        }
      });
    };

    $scope.getDtrOrderKey = function() {
      var filterKey = ($scope.dateToday || 'all') + ':' + ($scope.officeId || 'all') + ':' + ($scope.searchTxt || '');
      return 'dtr-order:' + filterKey;
    };

    $scope.applySavedOrder = function() {
      var saved = localStorage.getItem($scope.getDtrOrderKey());
      if (!saved || !$scope.dtrs || !$scope.dtrs.length) {
        return;
      }
      try {
        var ids = JSON.parse(saved);
        if (!Array.isArray(ids) || !ids.length) {
          return;
        }

        var ordered = [];
        var unmatched = [];

        angular.forEach(ids, function(id) {
          var item = $scope.dtrs.find(function(row) {
            return row.id == id;
          });
          if (item) {
            ordered.push(item);
          }
        });

        angular.forEach($scope.dtrs, function(item) {
          if (!ordered.find(function(row) { return row.id == item.id; })) {
            unmatched.push(item);
          }
        });

        $scope.dtrs = unmatched.concat(ordered);
      } catch (ex) {
        console.error('Failed to restore saved DTR order', ex);
      }
    };

    $scope.saveDtrOrder = function() {
      var order = [];
      $('#sortable-dtr-list tr[data-id]').each(function() {
        var id = $(this).data('id');
        if (id) {
          order.push(id);
        }
      });
      localStorage.setItem($scope.getDtrOrderKey(), JSON.stringify(order));
    };

    // Handle reordering
    $scope.onReorder = function() {
      var rowOrder = [];
      $('#sortable-dtr-list tr[data-id]').each(function() {
        var id = $(this).data('id');
        if (id) {
          rowOrder.push(id);
        }
      });

      if (!rowOrder.length) {
        return;
      }

      var ordered = [];
      angular.forEach(rowOrder, function(id) {
        var item = $scope.dtrs.find(function(row) {
          return row.id == id;
        });
        if (item) {
          ordered.push(item);
        }
      });

      $scope.dtrs = ordered;
      $scope.saveDtrOrder();
      $scope.$applyAsync();
    };

    $scope.reload = function (options) {
      $scope.search = {};
      $scope.searchTxt = "";
      $scope.dateToday = null;
      $scope.startDate = null;
      $scope.endDate = null;
      $scope.officeId = null; // **NEW**
      $scope.dtrs = []; // Reset sorted list

      $scope.load();
    };

    $scope.load();

    Select.get({ code: "get-office" }, function (e) {
      $scope.getOffice = e.data;
    });

    $scope.searchy = function (search) {
      search = typeof search !== "undefined" ? search : "";
      $scope.searchTxts = search;

      if (search.length > 0) {
        $scope.load({
          search: search,
          date: $scope.dateToday,
          startDate: $scope.startDate,
          endDate: $scope.endDate,
          officeId: $scope.officeId, // **NEW**
        });
      } else {
        $scope.load({
          date: $scope.dateToday,
          startDate: $scope.startDate,
          endDate: $scope.endDate,
          officeId: $scope.officeId, // **NEW**
        });
      }
    };

    $scope.advanceSearch = false;

    $scope.advance_search = function () {
      $scope.search = {};

      $scope.advanceSearch = false;

      $(".monthpicker").datepicker({
        format: "MM",
        autoclose: true,
        minViewMode: "months",
        maxViewMode: "months",
      });

      $(".input-daterange").datepicker({ format: "mm/dd/yyyy" });

      $("#advance-search-modal").modal("show");
    };

    $scope.searchFilter = function (search) {
      $scope.filter = false;
      $scope.advanceSearch = true;
      $scope.dateToday = null;
      $scope.startDate = null;
      $scope.endDate = null;
      $scope.officeId = null; // **NEW: Reset office filter**

      if (search.filterBy == "today") {
        $scope.dateToday = Date.parse($scope.today).toString("yyyy-MM-dd");
      } else if (search.filterBy == "date") {
        $scope.dateToday = Date.parse(search.date).toString("yyyy-MM-dd");
      } else if (search.filterBy == "month") {
        date = $(".monthpicker").datepicker("getDate");
        year = date.getFullYear();
        month = date.getMonth() + 1;
        lastDay = new Date(year, month, 0);

        if (month < 10) month = "0" + month;

        $scope.startDate = year + "-" + month + "-01";
        $scope.endDate = year + "-" + month + "-" + lastDay.getDate();
      } else if (search.filterBy == "this-month") {
        date = new Date();
        year = date.getFullYear();
        month = date.getMonth() + 1;
        lastDay = new Date(year, month, 0);

        if (month < 10) month = "0" + month;

        $scope.startDate = year + "-" + month + "-01";
        $scope.endDate = year + "-" + month + "-" + lastDay.getDate();
      } else if (search.filterBy == "custom-range") {
        $scope.startDate = Date.parse(search.startDate).toString("yyyy-MM-dd");
        $scope.endDate = Date.parse(search.endDate).toString("yyyy-MM-dd");
      } else if (search.filterBy == "office") {
        // **NEW: Handle office filter**
        $scope.officeId = search.filterByOffice;
      }

      $scope.load({
        date: $scope.dateToday,
        startDate: $scope.startDate,
        endDate: $scope.endDate,
        officeId: $scope.officeId, // **NEW: Pass office filter**
      });

      $("#advance-search-modal").modal("hide");
    };

    $scope.print = function () {
      date = "";

      if ($scope.conditionsPrint !== "") {
        printTable(
          base + "print/daily_time_record?print=1" + $scope.conditionsPrint,
        );
      } else {
        printTable(base + "print/daily_time_record?print=1");
      }
    };

    // remove

    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to remove " + data.code + " ?",
        function (c) {
          if (c) {
            DailyTimeRecord.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                $scope.load();
              } else {
                $.gritter.add({
                  title: "Warning!",

                  text: e.msg,
                });

                $scope.load();
              }
            });
          }
        },
      );
    };
  },
);

app.controller(
  "DailyTimeRecordAddController",
  function ($scope, DailyTimeRecord, Select) {
    $("#form").validationEngine("attach");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $(".monthpicker").datepicker({
      format: "yyyy-mm",

      minViewMode: "months",

      autoclose: true,

      pickTime: false,
    });

    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $scope.data = {
      DailyTimeRecord: {
        date: $scope.today,
      },

      DailyTimeRecordEmployee: [],
    };

    // get plantilla_office

    Select.query({ code: "plantilla_office" }, function (e) {
      $scope.plantillaoffice = e.data;
    });

    Select.get({ code: "dtr-code" }, function (e) {
      $scope.data.DailyTimeRecord.code = e.data;
    });

    Select.get({ code: "status" }, function (e) {
      $scope.status = e.data;
    });

    $scope.selectall = function () {
      if ($scope.selectAll) {
        bool = true;
      } else {
        bool = false;
      }

      for (i in $scope.data.DailyTimeRecordEmployee) {
        $scope.data.DailyTimeRecordEmployee[i].selected = bool;
      }
    };

    // $scope.selectPeriods = function() {

    //   if ($scope.data.DailyTimeRecord.selectPeriod != '' && $scope.data.DailyTimeRecord.selectPeriod != null && $scope.data.DailyTimeRecord.month != '' && $scope.data.DailyTimeRecord.month != null) {

    //     if ($scope.data.DailyTimeRecord.selectPeriod == 'first') {

    //       selection =  Date.parse($scope.data.DailyTimeRecord.month).toString('yyyy-MM');

    //       date  = new Date(selection);

    //       year  = date.getFullYear();

    //       month = date.getMonth() + 1;

    //       lastDay = new Date(year, month, 0);

    //       if (month < 10 ) month = '0' + month;

    //       $scope.data.DailyTimeRecord.startDate = month + '/01/' + year;

    //       $scope.data.DailyTimeRecord.endDate   =  month +'/15/' + year;

    //     }

    //     if ($scope.data.DailyTimeRecord.selectPeriod == 'second') {

    //       selection =  Date.parse($scope.data.DailyTimeRecord.month).toString('yyyy-MM');

    //       date  = new Date(selection);

    //       year  = date.getFullYear();

    //       month = date.getMonth() + 1;

    //       lastDay = new Date(year, month, 0);

    //       if (month < 10 ) month = '0' + month;

    //       $scope.data.DailyTimeRecord.startDate = month + '/16/' + year;

    //       $scope.data.DailyTimeRecord.endDate   =  month +'/' + lastDay.getDate() +'/' + year;

    //     }

    //   }

    // }

    // $scope.selectPeriods = function () {
    //   if (
    //     $scope.data.DailyTimeRecord.selectPeriod != "" &&
    //     $scope.data.DailyTimeRecord.selectPeriod != null &&
    //     $scope.data.DailyTimeRecord.month != "" &&
    //     $scope.data.DailyTimeRecord.month != null
    //   ) {
    //     if ($scope.data.DailyTimeRecord.selectPeriod == "first") {
    //       selection = Date.parse($scope.data.DailyTimeRecord.month).toString(
    //         "yyyy-MM",
    //       );

    //       date = new Date(selection);

    //       if (date.getMonth() == 0) {
    //         year = date.getFullYear() - 1;

    //         month = "12";

    //         if (month < 10) month = "0" + month;

    //         $scope.data.DailyTimeRecord.startDate = month + "/26/" + year;

    //         month = "01";

    //         year = date.getFullYear();

    //         $scope.data.DailyTimeRecord.endDate = month + "/10/" + year;
    //       } else {
    //         month = date.getMonth();

    //         year = date.getFullYear();

    //         if (month < 10) month = "0" + month;

    //         $scope.data.DailyTimeRecord.startDate = month + "/26/" + year;

    //         month = date.getMonth() + 1;

    //         $scope.data.DailyTimeRecord.endDate = month + "/10/" + year;
    //       }
    //     }

    //     if ($scope.data.DailyTimeRecord.selectPeriod == "second") {
    //       selection = Date.parse($scope.data.DailyTimeRecord.month).toString(
    //         "yyyy-MM",
    //       );

    //       date = new Date(selection);

    //       year = date.getFullYear();

    //       month = date.getMonth() + 1;

    //       lastDay = new Date(year, month, 0);

    //       if (month < 10) month = "0" + month;

    //       $scope.data.DailyTimeRecord.startDate = month + "/11/" + year;

    //       $scope.data.DailyTimeRecord.endDate = month + "/25/" + year;
    //     }
    //   }
    // };

    $scope.getRange = function(date){

      date = $('.monthpicker').datepicker('getDate');

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;

      $scope.data.DailyTimeRecord.startDate =  month + '/01/' + year;

      $scope.data.DailyTimeRecord.endDate =  month + '/' + lastDay.getDate() + '/' + year;

    }

    $scope.next = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        Select.get(
          {
            code: "employee-records",

            officeId: $scope.data.DailyTimeRecord.officeId,

            employmentStatusId: $scope.data.DailyTimeRecord.employmentStatusId,

            startDate: $scope.data.DailyTimeRecord.startDate,

            endDate: $scope.data.DailyTimeRecord.endDate,
          },
          function (e) {
            $scope.data.DailyTimeRecordEmployee =
              e.data.DailyTimeRecordEmployee;
          },
        );

        $('a[data-target="#employee"]').tab("show");
      }
    };

    $scope.backSheet = function () {
      $('a[data-target="#period"]').tab("show");
    };

    // save dtr

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      Select.get(
        {
          code: "validate-dtr",
          tmpId: $scope.data.DailyTimeRecord.officeId,
          month: $scope.data.DailyTimeRecord.month,
          period: $scope.data.DailyTimeRecord.period,
          officeId: $scope.data.DailyTimeRecord.officeId,
          employmentStatusId: $scope.data.DailyTimeRecord.employmentStatusId,
          selectPeriod: $scope.data.DailyTimeRecord.selectPeriod,
        },
        function (e) {
          if (e.data.ok) {
            if (valid) {
              Select.get({ code: "dtr-code" }, function (e) {
                $scope.data.DailyTimeRecord.code = e.data;

                $("#save").attr("disabled", true);

                DailyTimeRecord.save($scope.data, function (e) {
                  if (e.ok) {
                    $.gritter.add({
                      title: "Successful!",

                      text: e.msg,
                    });

                    window.location = "#/daily-time-record/view/" + e.id;
                  } else {
                    $.gritter.add({
                      title: "Warning!",

                      text: e.msg,
                    });
                  }
                });
              });
            }
          } else {
            $.gritter.add({
              title: "Warning!",

              text: e.data.msg,
            });
          }
        },
      );
    };
  },
);

app.controller(
  "DailyTimeRecordEditController",
  function ($scope, $routeParams, DailyTimeRecord, Select) {
    $("#form").validationEngine("attach");

    $scope.id = $routeParams.id;

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $(".clockpicker").clockpicker({
      donetext: "Done",

      twelvehour: true,

      placement: "bottom",
    });

    $(".monthpicker").datepicker({
      format: "yyyy-mm",

      minViewMode: "months",

      autoclose: true,

      pickTime: false,
    });

    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $scope.data = {
      DailyTimeRecord: {
        date: $scope.today,
      },

      DailyTimeRecordEmployee: [],
    };

    // get plantilla_office

    Select.query({ code: "plantilla_office" }, function (e) {
      $scope.plantillaoffice = e.data;
    });

    Select.get({ code: "status" }, function (e) {
      $scope.status = e.data;
    });

    // load settings

    $scope.load = function () {
      DailyTimeRecord.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;

        // $('.monthpicker').datepicker('setDate',$scope.data.DailyTimeRecord.month);
      });
    };

    $scope.load();

    $scope.selectall = function () {
      if ($scope.selectAll) {
        bool = true;
      } else {
        bool = false;
      }

      for (i in $scope.data.DailyTimeRecordEmployee) {
        $scope.data.DailyTimeRecordEmployee[i].selected = bool;
      }
    };

    $scope.getRange = function(date){

      date = $('.monthpicker').datepicker('getDate');

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;

      $scope.data.DailyTimeRecord.startDate =  month + '/01/' + year;

      $scope.data.DailyTimeRecord.endDate =  month + '/' + lastDay.getDate() + '/' + year;

    }

    // $scope.selectPeriods = function() {

    //   if ($scope.data.DailyTimeRecord.selectPeriod != '' && $scope.data.DailyTimeRecord.selectPeriod != null && $scope.data.DailyTimeRecord.month != '' && $scope.data.DailyTimeRecord.month != null) {

    //     if ($scope.data.DailyTimeRecord.selectPeriod == 'first') {

    //       selection =  Date.parse($scope.data.DailyTimeRecord.month).toString('yyyy-MM');

    //       date  = new Date(selection);

    //       year  = date.getFullYear();

    //       month = date.getMonth() + 1;

    //       lastDay = new Date(year, month, 0);

    //       if (month < 10 ) month = '0' + month;

    //       $scope.data.DailyTimeRecord.startDate = month + '/01/' + year;

    //       $scope.data.DailyTimeRecord.endDate   =  month +'/15/' + year;

    //     }

    //     if ($scope.data.DailyTimeRecord.selectPeriod == 'second') {

    //       selection =  Date.parse($scope.data.DailyTimeRecord.month).toString('yyyy-MM');

    //       date  = new Date(selection);

    //       year  = date.getFullYear();

    //       month = date.getMonth() + 1;

    //       lastDay = new Date(year, month, 0);

    //       if (month < 10 ) month = '0' + month;

    //       $scope.data.DailyTimeRecord.startDate = month + '/16/' + year;

    //       $scope.data.DailyTimeRecord.endDate   =  month +'/' + lastDay.getDate() +'/' + year;

    //     }

    //   }

    // }

    // $scope.selectPeriods = function () {
    //   if (
    //     $scope.data.DailyTimeRecord.selectPeriod != "" &&
    //     $scope.data.DailyTimeRecord.selectPeriod != null &&
    //     $scope.data.DailyTimeRecord.month != "" &&
    //     $scope.data.DailyTimeRecord.month != null
    //   ) {
    //     if ($scope.data.DailyTimeRecord.selectPeriod == "first") {
    //       selection = Date.parse($scope.data.DailyTimeRecord.month).toString(
    //         "yyyy-MM",
    //       );

    //       date = new Date(selection);

    //       if (date.getMonth() == 0) {
    //         year = date.getFullYear() - 1;

    //         month = "12";

    //         if (month < 10) month = "0" + month;

    //         $scope.data.DailyTimeRecord.startDate = month + "/26/" + year;

    //         month = "01";

    //         year = date.getFullYear();

    //         $scope.data.DailyTimeRecord.endDate = month + "/10/" + year;
    //       } else {
    //         month = date.getMonth();

    //         year = date.getFullYear();

    //         if (month < 10) month = "0" + month;

    //         $scope.data.DailyTimeRecord.startDate = month + "/26/" + year;

    //         month = date.getMonth() + 1;

    //         $scope.data.DailyTimeRecord.endDate = month + "/10/" + year;
    //       }
    //     }

    //     if ($scope.data.DailyTimeRecord.selectPeriod == "second") {
    //       selection = Date.parse($scope.data.DailyTimeRecord.month).toString(
    //         "yyyy-MM",
    //       );

    //       date = new Date(selection);

    //       year = date.getFullYear();

    //       month = date.getMonth() + 1;

    //       lastDay = new Date(year, month, 0);

    //       if (month < 10) month = "0" + month;

    //       $scope.data.DailyTimeRecord.startDate = month + "/11/" + year;

    //       $scope.data.DailyTimeRecord.endDate = month + "/25/" + year;
    //     }
    //   }
    // };

    $scope.next = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        Select.get(
          {
            code: "employee-records",

            officeId: $scope.data.DailyTimeRecord.officeId,

            employmentStatusId: $scope.data.DailyTimeRecord.employmentStatusId,

            startDate: $scope.data.DailyTimeRecord.startDate,

            endDate: $scope.data.DailyTimeRecord.endDate,
          },
          function (e) {
            $scope.data.DailyTimeRecordEmployee =
              e.data.DailyTimeRecordEmployee;
          },
        );

        $('a[data-target="#employee"]').tab("show");
      }
    };

    $scope.backSheet = function () {
      $('a[data-target="#period"]').tab("show");
    };

    // save dtr

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      Select.get(
        {
          code: "validate-dtr",
          dtr_id: $scope.data.DailyTimeRecord.id,
          month: $scope.data.DailyTimeRecord.month,
          period: $scope.data.DailyTimeRecord.period,
          officeId: $scope.data.DailyTimeRecord.officeId,
          employmentStatusId: $scope.data.DailyTimeRecord.employmentStatusId,
        },
        function (e) {
          if (e.data.ok) {
            if (valid) {
              $("#save").attr("disabled", true);

              DailyTimeRecord.save(
                { id: $scope.id },
                $scope.data,
                function (e) {
                  if (e.ok) {
                    $.gritter.add({
                      title: "Successful!",

                      text: e.msg,
                    });

                    window.location = "#/daily-time-record/view/" + e.id;
                  } else {
                    $.gritter.add({
                      title: "Warning!",

                      text: e.msg,
                    });
                  }
                },
              );
            }
          } else {
            $.gritter.add({
              title: "Warning!",

              text: e.data.msg,
            });
          }
        },
      );
    };
  },
);

app.controller(
  "DailyTimeRecordViewController",
  function (
    $scope,
    $routeParams,
    Select,
    DailyTimeRecord,
    DtrApprove,
    DtrApproveAll,
    DailyTimeRecordSub,
    DailyTimeRecordSync,
    DailyTimeRecordCompute,
    DailyTimeRecordRemoveImport,
    DailyTimeRecordSyncLogs 
  ) {
    $scope.id = $routeParams.id;

    //Date Picker

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $(".clockpicker").clockpicker({
      donetext: "Done",

      twelvehour: true,

      placement: "bottom",
    });

    // load settings

    $scope.load = function (options, callback) {
      options = typeof options !== "undefined" ? options : {};

      options["id"] = $scope.id;

      DailyTimeRecord.get(options, function (e) {
        $scope.data = e.data;
        // attach holidays returned by the API so the view can use data.Holidays
        if (typeof e.holidays !== 'undefined') {
          $scope.data.Holidays = e.holidays;
        }

        //pagination

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

        if (typeof callback === 'function') {
          callback();
        }
      });

      $scope.selectAlldelete = false;
    };

    $scope.load();

    $scope.selectall = function () {
      var bool = !!$scope.selectAll;

      for (var i = 0; i < $scope.data.DailyTimeRecordEmployee.length; i++) {
        if ($scope.data.DailyTimeRecordEmployee[i].approved_by_id == null) {
          $scope.data.DailyTimeRecordEmployee[i].check = bool;
        }
      }
    };

    $scope.approveAll = function (data) {
      forApproval = [];

      if ($scope.data.DailyTimeRecordEmployee.length > 0) {
        $.each($scope.data.DailyTimeRecordEmployee, function (i, value) {
          if (value.approved_by_id == null && value.check) {
            forApproval.push({
              daily_time_record_employee_id: value.id,
              tardiness: value.tardiness,
            });
          }
        });
      }

      bootbox.confirm(
        "Are you sure you want to approve all selected dtr ?",
        function (b) {
          if (b) {
            DtrApproveAll.update({ id: $scope.id }, forApproval, function (e) {
              if (e.ok) {
                $.gritter.add({ title: "Successful!", text: e.msg });

                $scope.load();

                window.location = "#/daily-time-record/view/" + $scope.id;
              }
            });
          }
        },
      );
    };

    $scope.approve = function (data) {
      bootbox.confirm(
        "Are you sure you want to approve " + data.employeeNumber + "?",
        function (b) {
          if (b) {
            DtrApprove.update({ id: data.id }, { tardiness: data.tardiness }, function (e) {
              if (e.ok) {
                $.gritter.add({ title: "Successful!", text: e.msg });

                $scope.load();

                window.location = "#/daily-time-record/view/" + $scope.id;
              }
            });
          }
        },
      );
    };

    $scope.viewDetails = function (data) {
      $scope.data.DailyTimeRecordSub = data.DailyTimeRecordSub;
      $scope.currentDetailEmployeeId = data.id;

      $("#view-dtr-modal").modal("show");
    };

    window.addEventListener("approvalImageStatusChanged", function (event) {
      var detail = event.detail || {};
      var travelId = detail.travelId;
      var approvalStatus = detail.approval_status;

      // Update DTR sub rows (modal) if present
      if ($scope.data && $scope.data.DailyTimeRecordSub) {
        var updated = false;
        $scope.data.DailyTimeRecordSub.forEach(function (row) {
          if (row.travel_id && travelId && row.travel_id == travelId) {
            row.travel_approval_status = approvalStatus;
            updated = true;
          }
        });
        if (updated) {
          $scope.$applyAsync();
        }
      }

      // Also update main employee rows so the main DTR table reflects approval status
      if ($scope.data && $scope.data.DailyTimeRecordEmployee) {
        var empUpdated = false;
        $scope.data.DailyTimeRecordEmployee.forEach(function (row) {
          if (row.travel_id && travelId && row.travel_id == travelId) {
            row.travel_approval_status = approvalStatus;
            empUpdated = true;
          }
        });
        if (empUpdated) {
          $scope.$applyAsync();
        }
      }
    });

    $scope.editRecord = function (id, index) {
      $("#employee-dtr-record-edit-single").modal("show");

      DailyTimeRecordSub.get({ id: id }, function (e) {
        $scope.index = index;

        $scope.dtr = e.data;

        // Watch for remarks changes and auto-set attendance to 8 hours
      });
    };

    $scope.saveSingle = function (dtr) {
      // Prepare data in the format the API expects
      var saveData = {
        DailyTimeRecordSub: dtr
      };

      DailyTimeRecordSub.save({ id: dtr.id }, saveData, function (e) {
        if (e.ok && e.data && e.data.DailyTimeRecordSub) {
          $.gritter.add({
            title: "Successful!",
            text: e.msg,
          });

          var existingRow = $scope.data.DailyTimeRecordSub[$scope.index] || {};
          var updatedRow = angular.extend({}, existingRow, e.data.DailyTimeRecordSub);

          $scope.data.DailyTimeRecordSub[$scope.index] = updatedRow;

          DailyTimeRecordSub.get({ id: dtr.id }, function (refresh) {
            if (refresh && refresh.data && refresh.data.DailyTimeRecordSub) {
              $scope.data.DailyTimeRecordSub[$scope.index] = refresh.data.DailyTimeRecordSub;
            }
          });

          $("#employee-dtr-record-edit-single").modal("hide");
        } else {
          $.gritter.add({
            title: "Warning!",
            text: e.msg || 'Error saving record',
          });
          console.error('Save failed:', e);
        }
      }, function(error) {
        $.gritter.add({
          title: "Error!",
          text: 'Failed to save record: ' + (error.status || 'Unknown error'),
        });
        console.error('Save error:', error);
      });
    };


     $scope.clearAndSave = function (dtr) {
      if (!dtr || !dtr.DailyTimeRecordSub) {
        return;
      }

      dtr.DailyTimeRecordSub.am_in_tmp = "";
      dtr.DailyTimeRecordSub.am_out_tmp = "";
      dtr.DailyTimeRecordSub.pm_in_tmp = "";
      dtr.DailyTimeRecordSub.pm_out_tmp = "";
      dtr.DailyTimeRecordSub.ot_in_tmp = "";
      dtr.DailyTimeRecordSub.ot_out_tmp = "";
      dtr.DailyTimeRecordSub.punch_short = "";
      dtr.DailyTimeRecordSub.hours_worked_tmp = "";
      dtr.DailyTimeRecordSub.tardiness_tmp = 0;
      dtr.DailyTimeRecordSub.totalHours = 0;
      dtr.DailyTimeRecordSub.hours_worked = "";
      dtr.DailyTimeRecordSub.tardiness = 0;

      $scope.saveSingle(dtr);
    };

    // remove dtr

    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to delete " + data.DailyTimeRecord.code + "?",
        function (b) {
          if (b) {
            DailyTimeRecord.remove(
              { id: $scope.data.DailyTimeRecord.id },
              function (e) {
                if (e.ok) {
                  $.gritter.add({
                    title: "Successful!",

                    text: e.msg,
                  });

                  window.location = "#/daily-time-records";

                  $scope.load({
                    page: $scope.paginator.page,

                    search: $scope.searchTxt,
                  });
                }
              },
            );
          }
        },
      );
    };

    $scope.sync = function (data) {
      bootbox.confirm(
        "Are you sure you want sync this attendance ?",
        function (c) {
          if (c) {
            DailyTimeRecordSync.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Syncing...",
                  text: e.msg,
                });

                // After sync, do not compute the DTR automatically.
                // User must click "Compute DTR" explicitly to refresh attendance.
                $.gritter.add({
                  title: "Successful!",
                  text: e.msg,
                });

                // Small delay to ensure server finishes processing before reloading sync status
                setTimeout(function() {
                  $scope.$apply(function() {
                    $scope.load();
                  });
                }, 500);
              } else {
                $.gritter.add({
                  title: "Warning!",
                  text: e.msg,
                });

                $scope.load();
              }
            });
          }
        },
      );
    };

    $scope.compute = function (data) {
      bootbox.confirm("Are you sure you want compute this DTR ?", function (c) {
        if (c) {
          DailyTimeRecordCompute.remove({ id: data.id }, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",
                text: e.msg,
              });
            } else {
              $.gritter.add({
                title: "Warning!",
                text: e.msg,
              });
            }

            $scope.load();
          });
        }
      });
    };

    $scope.synclogs = function (dtr) {
      bootbox.confirm(
        "Are you sure you want sync this attendance ?",
        function (c) {
          if (c) {
            DailyTimeRecordSyncLogs.remove({ id: dtr.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Syncing...",
                  text: e.msg,
                });

                // After sync logs, do not compute the DTR automatically.
                // User must click "Compute DTR" explicitly to refresh attendance.
                $.gritter.add({
                  title: "Successful!",
                  text: e.msg,
                });

                // Small delay to ensure server finishes processing before reloading sync status
                setTimeout(function() {
                  $scope.$apply(function() {
                    $scope.load();
                  });
                }, 500);
              } else {
                $.gritter.add({
                  title: "Warning!",
                  text: e.msg,
                });

                $scope.load();
              }
            });
          }
        },
      );
    };



    $scope.import = function (id) {
      printTable(base + "print/import_dtr/" + $scope.id);
    };
    $scope.importlogs = function (id) {
      printTable(base + "print/logs_import/" + $scope.id);
    };

    $scope.print = function (id) {
      printTable(base + "print/print_dtr/" + $scope.id);
    };

    $scope.print_per_dtr = function (data) {
      printTable(
        base +
          "print/print_per_dtr/" +
          $scope.id +
          "?employee_id=" +
          data.employee_id,
      );
    };

    $scope.compute = function (data) {
      bootbox.confirm("Are you sure you want compute this DTR ?", function (c) {
        if (c) {
          DailyTimeRecordCompute.remove({ id: data.id }, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              $scope.load();
            } else {
              $.gritter.add({
                title: "Warning!",

                text: e.msg,
              });

              $scope.load();
            }
          });
        }
      });
    };

    //remove imported

    $scope.removeImported = function (data) {
      bootbox.confirm(
        "Are you sure you want to remove imported DTR of " +
          data.employee_name +
          " ?",
        function (c) {
          if (c) {
            DailyTimeRecordRemoveImport.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                $scope.load();
              } else {
                $.gritter.add({
                  title: "Warning!",

                  text: e.msg,
                });

                $scope.load();
              }
            });
          }
        },
      );
    };
  },
);
