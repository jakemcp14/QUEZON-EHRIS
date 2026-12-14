app.controller(
  "PlantillaSalaryScheduleController",
  function ($scope, PlantillaSalarySchedule) {
    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $(".yearpicker").datepicker({
      format: "yyyy",

      autoclose: true,

      minViewMode: "years",
    });

    $scope.searchTxt = Date.parse("today").toString("yyyy");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    console.log($scope.searchTxt);

    // load data
    $scope.load = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["year"] = $scope.searchTxt;

      PlantillaSalarySchedule.query(options, function (e) {
        if (e.ok) {
          $scope.plantillasalaryschedule = e.data;

          $scope.conditionsPrint = e.conditionsPrint;

          //pagination

          $scope.paginator = e.paginator;

          $scope.pages = paginator($scope.paginator, 5);
        }
      });
    };

    $scope.load({
      year: $scope.searchTxt,
    });

    //search

    $scope.searchy = function (year) {
      year = typeof year !== "undefined" ? year : "";

      if (year.length > 0) {
        $scope.load({
          year: year,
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

      $(".input-daterange").datepicker({
        format: "mm/dd/yyyy",
      });

      $("#advance-search-modal").modal("show");
    };

    $scope.searchFilter = function (search) {
      $scope.filter = false;

      $scope.advanceSearch = true;

      $scope.searchTxt = "";

      $scope.dateToday = null;

      $scope.startDate = null;

      $scope.endDate = null;

      if (search.filterBy == "today") {
        $scope.dateToday = Date.parse($scope.today).toString("yyyy-MM-dd");

        $scope.load({
          date: $scope.dateToday,
        });
      } else if (search.filterBy == "date") {
        $scope.dateToday = Date.parse(search.date).toString("yyyy-MM-dd");

        $scope.load({
          date: $scope.dateToday,
        });
      } else if (search.filterBy == "month") {
        date = $(".monthpicker").datepicker("getDate");

        year = date.getFullYear();

        month = date.getMonth() + 1;

        lastDay = new Date(year, month, 0);

        if (month < 10) month = "0" + month;

        $scope.startDate = year + "-" + month + "-01";

        $scope.endDate = year + "-" + month + "-" + lastDay.getDate();

        $scope.load({
          startDate: $scope.startDate,

          endDate: $scope.endDate,
        });
      } else if (search.filterBy == "this-month") {
        date = new Date();

        year = date.getFullYear();

        month = date.getMonth() + 1;

        lastDay = new Date(year, month, 0);

        if (month < 10) month = "0" + month;

        $scope.startDate = year + "-" + month + "-01";

        $scope.endDate = year + "-" + month + "-" + lastDay.getDate();

        $scope.load({
          startDate: $scope.startDate,

          endDate: $scope.endDate,
        });
      } else if (search.filterBy == "custom-range") {
        $scope.startDate = search.startDate;

        $scope.endDate = search.endDate;

        $scope.load({
          startDate: $scope.startDate,

          endDate: $scope.endDate,
        });
      }

      $("#advance-search-modal").modal("hide");
    };

    $scope.print = function () {
      date = "";

      if (
        typeof $scope.conditionsPrint !== "undefined" &&
        $scope.conditionsPrint !== ""
      ) {
        printTable(
          base +
            "print/plantilla_salary_schedule?print=1=" +
            $scope.conditionsPrint
        );
      } else {
        printTable(base + "print/plantilla_salary_schedule");
      }
    };

    $scope.reload = function (options) {
      $scope.search = {};

      $scope.advanceSearch = false;

      $scope.dateToday = null;

      $scope.startDate = null;

      $scope.endDate = null;

      $scope.strSearch = "";

      $scope.load();
    };

    // remove

    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to delete" + data.step + "?",
        function (c) {
          if (c) {
            PlantillaSalarySchedule.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                $scope.load();
              }
            });
          }
        }
      );
    };
  }
);

app.controller(
  "PlantillaSalaryScheduleAddController",
  function ($scope, PlantillaSalarySchedule, Select) {
    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.data = {
      PlantillaSalarySchedule: {},
    };

    Select.get({ code: "offices" }, function (e) {
      $scope.offices = e.data;
    });
    $("#form").validationEngine("attach");

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        $scope.data.PlantillaSalarySchedule.level1 = number_format(
          $scope.data.PlantillaSalarySchedule.level1,
          2,
          ".",
          ""
        );

        $scope.data.PlantillaSalarySchedule.level2 = number_format(
          $scope.data.PlantillaSalarySchedule.level2,
          2,
          ".",
          ""
        );

        $scope.data.PlantillaSalarySchedule.level3 = number_format(
          $scope.data.PlantillaSalarySchedule.level3,
          2,
          ".",
          ""
        );

        $scope.data.PlantillaSalarySchedule.level4 = number_format(
          $scope.data.PlantillaSalarySchedule.level4,
          2,
          ".",
          ""
        );

        $scope.data.PlantillaSalarySchedule.level5 = number_format(
          $scope.data.PlantillaSalarySchedule.level5,
          2,
          ".",
          ""
        );

        $scope.data.PlantillaSalarySchedule.level6 = number_format(
          $scope.data.PlantillaSalarySchedule.level6,
          2,
          ".",
          ""
        );

        $scope.data.PlantillaSalarySchedule.level7 = number_format(
          $scope.data.PlantillaSalarySchedule.level7,
          2,
          ".",
          ""
        );

        $scope.data.PlantillaSalarySchedule.level8 = number_format(
          $scope.data.PlantillaSalarySchedule.level8,
          2,
          ".",
          ""
        );

        PlantillaSalarySchedule.save($scope.data, function (e) {
          if (e.ok) {
            $.gritter.add({
              title: "Successful!",

              text: e.msg,
            });

            window.location = "#/plantilla-salary-schedule";
          } else {
            $.gritter.add({
              title: "Warning!",

              text: e.msg,
            });
          }
        });
      }
    };
  }
);

app.controller(
  "PlantillaSalaryScheduleViewController",
  function (
    $scope,
    $routeParams,
    DeleteSelected,
    PlantillaSalarySchedule,
    Select
  ) {
    $scope.id = $routeParams.id;

    $scope.data = {};

    // load

    $scope.load = function () {
      PlantillaSalarySchedule.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    // remove

    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to remove " + data.step + " ?",
        function (c) {
          if (c) {
            PlantillaSalarySchedule.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                window.location = "#/plantilla-salary-schedule";
              }
            });
          }
        }
      );
    };
  }
);

app.controller(
  "PlantillaSalaryScheduleEditController",
  function ($scope, $routeParams, PlantillaSalarySchedule, Select) {
    $("#form").validationEngine("attach");

    $scope.id = $routeParams.id;

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.data = {
      PlantillaSalarySchedule: {},
    };
    Select.get({ code: "offices" }, function (e) {
      $scope.offices = e.data;
    });

    // load

    $scope.load = function () {
      PlantillaSalarySchedule.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        $scope.data.PlantillaSalarySchedule.level1 = number_format(
          $scope.data.PlantillaSalarySchedule.level1,
          2,
          ".",
          ""
        );

        $scope.data.PlantillaSalarySchedule.level2 = number_format(
          $scope.data.PlantillaSalarySchedule.level2,
          2,
          ".",
          ""
        );

        $scope.data.PlantillaSalarySchedule.level3 = number_format(
          $scope.data.PlantillaSalarySchedule.level3,
          2,
          ".",
          ""
        );

        $scope.data.PlantillaSalarySchedule.level4 = number_format(
          $scope.data.PlantillaSalarySchedule.level4,
          2,
          ".",
          ""
        );

        $scope.data.PlantillaSalarySchedule.level5 = number_format(
          $scope.data.PlantillaSalarySchedule.level5,
          2,
          ".",
          ""
        );

        $scope.data.PlantillaSalarySchedule.level6 = number_format(
          $scope.data.PlantillaSalarySchedule.level6,
          2,
          ".",
          ""
        );

        $scope.data.PlantillaSalarySchedule.level7 = number_format(
          $scope.data.PlantillaSalarySchedule.level7,
          2,
          ".",
          ""
        );

        $scope.data.PlantillaSalarySchedule.level8 = number_format(
          $scope.data.PlantillaSalarySchedule.level8,
          2,
          ".",
          ""
        );

        PlantillaSalarySchedule.save($scope.data, function (e) {
          if (e.ok) {
            $.gritter.add({
              title: "Successful!",

              text: e.msg,
            });

            window.location = "#/plantilla-salary-schedule";
          } else {
            $.gritter.add({
              title: "Warning!",

              text: e.msg,
            });
          }
        });
      }
    };
  }
);
