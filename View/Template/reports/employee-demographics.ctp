<?php if (hasAccess('report/module', $currentUser)): ?>

  <style>
    .demo-toolbar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 15px;
    }

    .demo-filters {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
    }

    .demo-filters .form-group {
      margin: 0;
    }

    .employee-demographics-actions {
      display: flex;
      gap: 10px;
    }

    .demo-chart-layout {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      align-items: center;
      gap: 32px;
      padding: 24px 0;
    }

    .demo-pie-chart {
      width: 190px;
      height: 190px;
      flex: 0 0 190px;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }

    .demo-pie-slice {
      stroke: #fff;
      stroke-width: 1;
      stroke-linejoin: round;
      animation: demo-pie-slice-reveal 650ms cubic-bezier(.22, .61, .36, 1) both;
    }

    @keyframes demo-pie-slice-reveal {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
    }

    .demo-pie-slice-male,
    .demo-pie-swatch-male {
      fill: var(--primary, #1B3F94);
      background: var(--primary, #1B3F94);
    }

    .demo-pie-slice-male {
      animation-delay: 0ms;
    }

    .demo-pie-slice-female,
    .demo-pie-swatch-female {
      fill: var(--accent-teal, #2BA8A4);
      background: var(--accent-teal, #2BA8A4);
    }

    .demo-pie-slice-female {
      animation-delay: 90ms;
    }

    .demo-pie-slice-other,
    .demo-pie-swatch-other {
      fill: var(--text-muted, #6B7587);
      background: var(--text-muted, #6B7587);
    }

    .demo-pie-slice-other {
      animation-delay: 180ms;
    }

    .demo-pie-empty {
      fill: var(--pale, #F3F6FC);
      stroke: var(--border, #DDE3EF);
      stroke-width: 1;
    }

    .demo-pie-legend {
      width: 100%;
      max-width: 360px;
    }

    .demo-pie-legend-row {
      display: grid;
      grid-template-columns: 14px minmax(120px, 1fr) auto auto;
      align-items: center;
      gap: 10px;
      padding: 9px 0;
      border-bottom: 1px solid var(--border, #DDE3EF);
    }

    .demo-pie-swatch {
      width: 12px;
      height: 12px;
      border-radius: 2px;
    }

    .demo-pie-percent,
    .demo-pie-total {
      color: var(--text-muted, #6B7587);
      text-align: right;
    }

    .demo-pie-total {
      padding-top: 12px;
      font-weight: bold;
    }

    @media print {
      .demo-toolbar {
        display: none !important;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      .demo-pie-slice {
        animation: none;
      }
    }

    @media (max-width: 480px) {
      .demo-chart-layout {
        gap: 18px;
      }

      .demo-pie-chart {
        width: 160px;
        height: 160px;
        flex-basis: 160px;
      }
    }
  </style>

  <div class="employee-demographics-print">
    <div class="panel panel-primary">
      <div class="panel-heading">
        <i class="fa fa-bar-chart"></i> EMPLOYEE DEMOGRAPHICS
      </div>
      <div class="panel-body">

        <div class="demo-toolbar">
          <div class="demo-filters form-inline">
            <div class="form-group">
              <select class="form-control input-sm" ng-model="filters.status_id"
                ng-options="s.id as s.value for s in status" ng-change="searchy()">
                <option value="">All Status</option>
              </select>
            </div>
            <button type="button" class="btn btn-default btn-sm" ng-click="reload()">
              <i class="fa fa-refresh"></i> RESET
            </button>
          </div>

          <div class="employee-demographics-actions" ng-if="report">
            <button type="button" class="btn btn-success btn-sm" ng-click="export()">
              <i class="fa fa-file-excel-o"></i> EXPORT
            </button>
            <button type="button" class="btn btn-danger btn-sm" ng-click="print()">
              <i class="fa fa-print"></i> PRINT
            </button>
          </div>
        </div>

        <!-- <p class="text-muted" ng-if="report">As of {{ report.generatedAt | date:'MMMM d, yyyy h:mm a' }}</p> -->
        <div class="alert alert-info" ng-if="!report && !error">Loading employee demographics...</div>
        <div class="alert alert-danger" ng-if="error">{{ error }}</div>

        <div ng-if="report">

          <div class="demo-chart-layout">
            <svg class="demo-pie-chart" viewBox="0 0 200 200" role="img"
              aria-label="Employee gender distribution">
              <title>Employee gender distribution</title>
              <circle class="demo-pie-empty" cx="100" cy="100" r="90" ng-if="!report.total"></circle>
              <path class="demo-pie-slice"
                ng-repeat="slice in pieSlices track by slice.renderKey"
                ng-if="slice.value > 0"
                ng-class="'demo-pie-slice-' + slice.key"
                ng-attr-d="{{ slice.path }}"></path>
            </svg>

            <div class="demo-pie-legend" aria-label="Chart legend">
              <div class="demo-pie-legend-row" ng-repeat="slice in pieSlices track by slice.key">
                <span class="demo-pie-swatch" ng-class="'demo-pie-swatch-' + slice.key"></span>
                <span>{{ slice.label }}</span>
                <strong>{{ slice.value | number }}</strong>
                <span class="demo-pie-percent">{{ slice.percent }}%</span>
              </div>
              <div class="demo-pie-total">Total employees: {{ report.total | number }}</div>
            </div>
          </div>

          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>GENDER</th>
                <th class="text-right">EMPLOYEE COUNT</th>
                <th class="text-right">SHARE OF TOTAL</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Male</td>
                <td class="text-right">{{ report.male | number }}</td>
                <td class="text-right">{{ percent(report.male) }}%</td>
              </tr>
              <tr>
                <td>Female</td>
                <td class="text-right">{{ report.female | number }}</td>
                <td class="text-right">{{ percent(report.female) }}%</td>
              </tr>
              <tr>
                <td>Other / Not Recorded</td>
                <td class="text-right">{{ report.other | number }}</td>
                <td class="text-right">{{ percent(report.other) }}%</td>
              </tr>
              <tr>
                <th>TOTAL EMPLOYEES</th>
                <th class="text-right">{{ report.total | number }}</th>
                <th class="text-right">{{ report.total ? '100.00%' : '0.00%' }}</th>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

<?php endif ?>