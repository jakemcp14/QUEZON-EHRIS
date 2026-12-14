<?php
$genderTotals = array(
  'Male' => 0,
  'Female' => 0,
  'Other / Not Recorded' => 0
);
foreach ($genders as $gender) {
  $genderName = isset($gender['Employee']['gender'])
    ? strtolower(trim((string) $gender['Employee']['gender']))
    : '';
  $genderLabel = $genderName === 'male'
    ? 'Male'
    : ($genderName === 'female' ? 'Female' : 'Other / Not Recorded');
  $genderTotals[$genderLabel] += isset($gender[0]['total']) ? (int) $gender[0]['total'] : 0;
}

$genderPieTotal = array_sum($genderTotals);
$genderPieSlices = array();
$genderPieStartAngle = -90;
$genderPieCategories = array(
  array('key' => 'male', 'label' => 'Male', 'value' => $genderTotals['Male']),
  array('key' => 'female', 'label' => 'Female', 'value' => $genderTotals['Female']),
  array('key' => 'other', 'label' => 'Other / Not Recorded', 'value' => $genderTotals['Other / Not Recorded'])
);

foreach ($genderPieCategories as $genderCategory) {
  $sliceValue = (int) $genderCategory['value'];
  $sliceEndAngle = $genderPieTotal > 0
    ? $genderPieStartAngle + ($sliceValue / $genderPieTotal) * 360
    : $genderPieStartAngle;
  $slicePath = '';

  if ($sliceValue > 0 && $genderPieTotal > 0) {
    $sliceSpan = $sliceEndAngle - $genderPieStartAngle;

    if ($sliceSpan >= 359.999) {
      $slicePath = 'M 100 100 L 100 10 A 90 90 0 1 1 100 190 A 90 90 0 1 1 100 10 Z';
    } else {
      $startRadians = deg2rad($genderPieStartAngle);
      $endRadians = deg2rad($sliceEndAngle);
      $startX = 100 + 90 * cos($startRadians);
      $startY = 100 + 90 * sin($startRadians);
      $endX = 100 + 90 * cos($endRadians);
      $endY = 100 + 90 * sin($endRadians);
      $largeArc = $sliceSpan > 180 ? 1 : 0;
      $slicePath = 'M 100 100 L ' .
        number_format($startX, 4, '.', '') . ' ' .
        number_format($startY, 4, '.', '') .
        ' A 90 90 0 ' . $largeArc . ' 1 ' .
        number_format($endX, 4, '.', '') . ' ' .
        number_format($endY, 4, '.', '') . ' Z';
    }
  }

  $genderPieSlices[] = array(
    'key' => $genderCategory['key'],
    'label' => $genderCategory['label'],
    'value' => $sliceValue,
    'percent' => $genderPieTotal > 0
      ? number_format(($sliceValue / $genderPieTotal) * 100, 2, '.', '')
      : '0.00',
    'path' => $slicePath
  );
  $genderPieStartAngle = $sliceEndAngle;
}

?>

<style>
  .dashboard-overview-header {
    align-items: flex-end;
    display: flex;
    flex-wrap: wrap;
    gap: 12px 24px;
    justify-content: space-between;
    margin: 0 0 16px;
  }

  .dashboard-overview-title {
    color: var(--text, #1B2333);
    font-size: 22px;
    font-weight: 700;
    margin: 0;
  }

  .dashboard-overview-description {
    color: var(--text-muted, #6B7587);
    font-size: 13px;
    margin: 5px 0 0;
  }

  .dashboard-overview-date {
    background: var(--pale, #F3F6FC);
    border: 1px solid var(--border, #DDE3EF);
    border-radius: 999px;
    color: var(--text-muted, #6B7587);
    font-size: 12px;
    padding: 7px 12px;
  }

  .dashboard-kpi-grid {
    display: grid;
    gap: 14px;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    margin-bottom: 16px;
  }

  .dashboard-kpi-card {
    align-items: center;
    background: var(--surface, #FFFFFF);
    border: 1px solid var(--border, #DDE3EF);
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(18, 41, 107, .05);
    display: flex;
    gap: 12px;
    min-width: 0;
    padding: 16px;
    transition: box-shadow .18s ease, transform .18s ease;
  }

  .dashboard-kpi-card:hover {
    box-shadow: 0 8px 20px rgba(18, 41, 107, .09);
    transform: translateY(-2px);
  }

  .dashboard-kpi-icon {
    align-items: center;
    border-radius: 10px;
    display: inline-flex;
    flex: 0 0 42px;
    height: 42px;
    justify-content: center;
    width: 42px;
  }

  .dashboard-kpi-icon-primary {
    background: var(--tint, #E8EDF8);
    color: var(--primary, #1B3F94);
  }

  .dashboard-kpi-icon-teal {
    background: var(--tint, #E8EDF8);
    color: var(--accent-teal, #2BA8A4);
  }

  .dashboard-kpi-icon-sky {
    background: var(--pale, #F3F6FC);
    color: var(--accent-sky, #2E7FC4);
  }

  .dashboard-kpi-label {
    color: var(--text-muted, #6B7587);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .04em;
    line-height: 1.35;
    text-transform: uppercase;
  }

  .dashboard-kpi-value {
    color: var(--primary-dark, #12296B);
    font-size: 24px;
    font-weight: 800;
    line-height: 1.2;
    margin-top: 3px;
  }

  .dashboard-analytics-panel.panel {
    background: var(--surface, #FFFFFF);
    border: 1px solid var(--border, #DDE3EF);
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(18, 41, 107, .05);
    overflow: hidden;
  }

  .dashboard-analytics-panel.panel-primary {
    border-color: var(--border, #DDE3EF);
  }

  .dashboard-analytics-panel.panel-primary > .panel-heading {
    background: var(--pale, #F3F6FC);
    border-color: var(--border, #DDE3EF);
    color: var(--text, #1B2333);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .035em;
    padding: 13px 16px;
  }

  .dashboard-analytics-panel > .panel-body {
    padding: 14px;
  }

  @media (max-width: 991px) {
    .dashboard-kpi-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 575px) {
    .dashboard-kpi-grid {
      grid-template-columns: 1fr;
    }

    .dashboard-overview-title {
      font-size: 19px;
    }
  }

  .dashboard-gender-chart {
    align-items: center;
    display: flex;
    flex-wrap: wrap;
    gap: 32px;
    justify-content: center;
    padding: 20px 16px;
  }

  .dashboard-gender-pie {
    flex: 0 0 190px;
    height: 190px;
    print-color-adjust: exact;
    width: 190px;
    -webkit-print-color-adjust: exact;
  }

  .dashboard-gender-slice {
    animation: dashboard-gender-slice-reveal 650ms cubic-bezier(.22, .61, .36, 1) both;
    stroke: #fff;
    stroke-linejoin: round;
    stroke-width: 1;
  }

  @keyframes dashboard-gender-slice-reveal {
    from {
      opacity: 0;
    }

    to {
      opacity: 1;
    }
  }

  .dashboard-gender-slice-male,
  .dashboard-gender-swatch-male {
    background: var(--primary, #1B3F94);
    fill: var(--primary, #1B3F94);
  }

  .dashboard-gender-slice-male {
    animation-delay: 0ms;
  }

  .dashboard-gender-slice-female,
  .dashboard-gender-swatch-female {
    background: var(--accent-teal, #2BA8A4);
    fill: var(--accent-teal, #2BA8A4);
  }

  .dashboard-gender-slice-female {
    animation-delay: 90ms;
  }

  .dashboard-gender-slice-other,
  .dashboard-gender-swatch-other {
    background: var(--text-muted, #6B7587);
    fill: var(--text-muted, #6B7587);
  }

  .dashboard-gender-slice-other {
    animation-delay: 180ms;
  }

  .dashboard-gender-legend {
    max-width: 300px;
    width: 100%;
  }

  .dashboard-gender-legend-row {
    align-items: center;
    border-bottom: 1px solid var(--border, #DDE3EF);
    display: grid;
    gap: 10px;
    grid-template-columns: 14px minmax(120px, 1fr) auto auto;
    padding: 9px 0;
  }

  .dashboard-gender-swatch {
    border-radius: 2px;
    height: 12px;
    width: 12px;
  }

  .dashboard-gender-percent,
  .dashboard-gender-total {
    color: var(--text-muted, #6B7587);
    text-align: right;
  }

  .dashboard-gender-total {
    font-weight: bold;
    padding-top: 12px;
  }

  @media (prefers-reduced-motion: reduce) {
    .dashboard-gender-slice {
      animation: none;
    }
  }

  @media (max-width: 480px) {
    .dashboard-gender-chart {
      gap: 18px;
    }

    .dashboard-gender-pie {
      flex-basis: 160px;
      height: 160px;
      width: 160px;
    }

  }

  .dashboard-birthday-list {
    max-height: 320px;
    overflow-y: auto;
  }

  #birthday-celebrants-panel .dashboard-birthday-list {
    max-height: none;
    min-height: 0;
  }

  .dashboard-age-distribution {
    display: flex;
    flex: 1;
    flex-direction: column;
    min-height: 0;
    padding: 8px 0;
  }

  .dashboard-age-chart {
    align-items: stretch;
    display: grid;
    flex: 1;
    gap: 5px;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    min-height: 240px;
    padding: 8px 0;
  }

  .dashboard-age-column {
    align-items: center;
    display: flex;
    flex-direction: column;
    gap: 6px;
    justify-content: flex-end;
    min-width: 0;
  }

  .dashboard-age-value {
    color: var(--text, #1B2333);
    display: flex;
    flex-direction: column;
    font-size: 10px;
    font-weight: 700;
    line-height: 1.2;
    min-height: 24px;
    text-align: center;
  }

  .dashboard-age-percent {
    color: var(--text-muted, #6B7587);
    font-size: 8px;
    font-weight: 400;
  }

  .dashboard-age-track {
    align-items: flex-end;
    background: var(--pale, #F3F6FC);
    border-radius: 4px 4px 0 0;
    display: flex;
    flex: 1;
    justify-content: center;
    min-height: 100px;
    overflow: hidden;
    width: 100%;
  }

  .dashboard-age-fill {
    background: var(--primary, #1B3F94);
    border-radius: 4px 4px 0 0;
    min-height: 0;
    width: 72%;
  }

  .dashboard-age-label {
    color: var(--text, #1B2333);
    font-size: 9px;
    font-weight: 600;
    line-height: 1.15;
    min-height: 22px;
    overflow-wrap: anywhere;
    text-align: center;
  }

  .dashboard-age-total {
    border-top: 1px solid var(--border, #DDE3EF);
    color: var(--text, #1B2333);
    font-size: 12px;
    font-weight: 700;
    padding: 8px 0;
    text-align: right;
  }

  .age-distribution-actions {
    display: flex;
    gap: 10px;
    padding: 10px 15px;
  }

  .age-distribution-actions .btn {
    min-width: 84px;
  }

  .dashboard-age-panel-body {
    display: flex;
    flex-direction: column;
  }

  @media (max-width: 480px) {
    .dashboard-age-distribution {
      padding-left: 8px;
      padding-right: 8px;
    }

    .dashboard-age-chart {
      gap: 3px;
    }

    .dashboard-age-label {
      font-size: 8px;
    }
  }

  .dashboard-birthday-item {
    align-items: center;
    border-bottom: 1px solid var(--border, #DDE3EF);
    display: flex;
    gap: 12px;
    padding: 10px 0;
  }

  .dashboard-birthday-item:last-child {
    border-bottom: 0;
  }

  .dashboard-birthday-avatar {
    border-radius: 50%;
    height: 44px;
    object-fit: cover;
    width: 44px;
  }

  .dashboard-contract-icon {
    align-items: center;
    background: var(--tint, #E8EDF8);
    border-radius: 50%;
    color: var(--primary, #1B3F94);
    display: inline-flex;
    flex: 0 0 44px;
    height: 44px;
    justify-content: center;
    width: 44px;
  }

  .dashboard-birthday-name {
    color: var(--text, #1B2333);
    font-weight: 700;
  }

  .dashboard-birthday-date {
    color: var(--text-muted, #6B7587);
    font-size: 12px;
  }

  .birthday-export-actions {
    display: flex;
    gap: 10px;
    padding: 10px 15px;
  }

  .birthday-export-actions .btn {
    min-width: 84px;
  }

  .dashboard-contract-days {
    border-radius: 999px;
    display: inline-block;
    font-size: 11px;
    font-weight: 700;
    margin-top: 5px;
    padding: 4px 8px;
  }

  .dashboard-contract-days.is-upcoming {
    background: var(--tint, #E8EDF8);
    color: var(--primary-dark, #12296B);
  }

  .dashboard-contract-days.is-expiring {
    background: #FFF4D6;
    color: #734A00;
  }

  .dashboard-contract-days.is-expired {
    background: #FDECEA;
    color: var(--danger, #D92D20);
  }

  .dashboard-chart-title {
    margin: 0 0 8px;
    color: var(--text);
    font-size: 13px;
    font-weight: 700;
    text-align: center;
  }

  .dashboard-distribution-chart {
    background: var(--surface, #FFFFFF);
    border: 1px solid var(--border, #DDE3EF);
    border-radius: 8px;
    display: flex;
    flex-direction: column;
    height: 100%;
    padding: 10px;
  }

  .dashboard-headcount-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    min-height: 230px;
  }

  .dashboard-headcount-item {
    color: var(--text, #1B2333);
  }

  .dashboard-headcount-label {
    align-items: baseline;
    display: flex;
    gap: 10px;
    justify-content: space-between;
    margin-bottom: 5px;
  }

  .dashboard-headcount-label strong {
    color: var(--primary-dark, #12296B);
    white-space: nowrap;
  }

  .dashboard-headcount-track {
    background: var(--pale, #F3F6FC);
    border-radius: 999px;
    height: 8px;
    overflow: hidden;
  }

  .dashboard-headcount-fill {
    background: var(--primary, #1B3F94);
    border-radius: inherit;
    height: 100%;
    min-width: 2px;
  }

  .dashboard-headcount-percent {
    color: var(--text-muted, #6B7587);
    display: block;
    font-size: 11px;
    margin-top: 3px;
    text-align: right;
  }

  .dashboard-headcount-total {
    border-top: 1px solid var(--border, #DDE3EF);
    color: var(--text, #1B2333);
    font-weight: 700;
    margin-top: auto;
    padding-top: 10px;
    text-align: right;
  }

  /* Minimal requests card */
  .requests-card {
    background: #fff;
    border-radius: 8px;
    border: 1px solid #e6efe6;
    padding: 14px;
    margin-bottom: 14px;
  }

  .requests-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }

  .requests-card-left {
    display: flex;
    gap: 12px;
    align-items: center;
  }

  .requests-card-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    background: #fff3e0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: #d97706;
  }

  .requests-card-title {
    font-size: 16px;
    font-weight: 700;
    margin: 0;
    color: #1f6f3a;
  }

  .requests-card-desc {
    margin: 4px 0 0;
    color: #6b6b6b;
    font-size: 13px;
  }

  .big-badge {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: #f6a623;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: 800;
  }

  .badge-label {
    text-align: center;
    font-size: 12px;
    color: #6b6b6b;
    margin-top: 6px;
  }

  .open-queue {
    color: #2b7a2b;
    font-weight: 700;
    text-decoration: none;
    font-size: 14px;
  }

  .requests-table td {
    vertical-align: middle;
  }

  .requests-type-icon {
    width: 36px;
    height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    margin-right: 10px;
  }

  .badge-pill {
    border-radius: 999px;
    padding: 6px 12px;
    color: #fff;
    font-weight: 700;
  }

  .clickable-row {
    cursor: pointer;
  }

  .clickable-row:hover {
    background: #f8f8f8;
  }

  /* Notification hub (Milagros bell-style bubble + panel) */
  .notif-hub {
    position: fixed;
    bottom: 18px;
    right: -28px;
    z-index: 1400;
    font-family: 'Segoe UI', Roboto, Arial, sans-serif;
  }

  .notif-bubble {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 20px 40px rgba(2, 6, 23, 0.16);
    border: 1px solid rgba(0, 0, 0, 0.06);
    position: relative;
    transition: transform .18s ease, box-shadow .18s ease;
  }

  .notif-bubble:hover {
    transform: translateY(-4px);
    box-shadow: 0 26px 60px rgba(2, 6, 23, 0.2);
  }

  .notif-bell {
    width: 36px;
    height: 36px;
    display: block;
  }

  .notif-badge {
    position: absolute;
    right: -6px;
    top: -6px;
    width: 26px;
    height: 26px;
    min-width: 26px;
    min-height: 26px;
    border-radius: 50%;
    background: #ef4444;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 18px rgba(239, 68, 68, 0.18);
    color: #fff;
    font-size: 12px;
    font-weight: 800;
    text-align: center;
    padding: 2px;
  }

  .notif-badge svg {
    width: 14px;
    height: 6px;
  }

  .notif-panel {
    position: absolute;
    right: 72px;
    bottom: 82px;
    width: 380px;
    max-height: 420px;
    overflow: auto;
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 28px 60px rgba(2, 6, 23, 0.28);
    padding: 10px;
    display: none;
  }

  .notif-panel.show {
    display: block;
  }

  .notif-item {
    display: flex;
    gap: 12px;
    align-items: center;
    padding: 10px;
    border-bottom: 1px solid #f4f6f8;
    cursor: pointer;
  }

  .notif-item:last-child {
    border-bottom: none;
  }

  .notif-item .n-count {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #1f6f3a;
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
  }

  .notif-item .n-text {
    font-size: 13px;
    color: #111827;
  }

  .notif-empty {
    padding: 16px;
    color: #6b7280;
    text-align: center;
  }

  .notif-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px;
  }

  .notif-clear {
    font-size: 12px;
    color: #6b7280;
    cursor: pointer;
  }

  /* decorative ring */
  .notif-bubble::before {
    content: '';
    position: absolute;
    left: -10px;
    top: -10px;
    width: 92px;
    height: 92px;
    border-radius: 50%;
    border: 2px solid rgba(0, 0, 0, 0.03);
    pointer-events: none;
  }

  @media (max-width:768px) {
    .big-badge {
      width: 56px;
      height: 56px;
      font-size: 18px;
    }
  }
</style>

<div class="dashboard-overview-header">
  <div>
    <h2 class="dashboard-overview-title">Workforce Overview</h2>
    <p class="dashboard-overview-description">Employee headcount, workforce distribution, and pending requests.</p>
  </div>
  <div class="dashboard-overview-date">
    <i class="fa fa-clock-o" aria-hidden="true"></i>
    Updated <?php echo h(date('M d, Y h:i A')); ?>
  </div>
</div>

<div class="dashboard-kpi-grid">
  <div class="dashboard-kpi-card">
    <span class="dashboard-kpi-icon dashboard-kpi-icon-primary"><i class="fa fa-users" aria-hidden="true"></i></span>
    <div>
      <div class="dashboard-kpi-label">Total Employees</div>
      <div class="dashboard-kpi-value"><?php echo number_format($totalEmployees); ?></div>
    </div>
  </div>
  <div class="dashboard-kpi-card">
    <span class="dashboard-kpi-icon dashboard-kpi-icon-teal"><i class="fa fa-clock-o" aria-hidden="true"></i></span>
    <div>
      <div class="dashboard-kpi-label">Pending Requests</div>
      <div class="dashboard-kpi-value"><?php echo number_format($totalPendingRequests); ?></div>
    </div>
  </div>
  <div class="dashboard-kpi-card">
    <span class="dashboard-kpi-icon dashboard-kpi-icon-sky"><i class="fa fa-male" aria-hidden="true"></i></span>
    <div>
      <div class="dashboard-kpi-label">Male Employees</div>
      <div class="dashboard-kpi-value"><?php echo number_format($total_male); ?></div>
    </div>
  </div>
  <div class="dashboard-kpi-card">
    <span class="dashboard-kpi-icon dashboard-kpi-icon-teal"><i class="fa fa-female" aria-hidden="true"></i></span>
    <div>
      <div class="dashboard-kpi-label">Female Employees</div>
      <div class="dashboard-kpi-value"><?php echo number_format($total_female); ?></div>
    </div>
  </div>
</div>

<div class="row" style="display: flex; flex-wrap: wrap;">
  <div class="col-md-4" style="display: flex;">
    <div
      class="panel panel-primary dashboard-analytics-panel"
      id="birthday-celebrants-panel"
      style="display:flex;flex-direction:column;width:100%;">
      <div class="panel-heading">
        <i class="fa fa-birthday-cake"></i> BIRTHDAY CELEBRANTS <?php echo h(date('F Y')); ?>
      </div>
      <div class="panel-body dashboard-birthday-list" style="flex:1;">
        <?php if (!empty($bday_list)): ?>
          <?php foreach ($bday_list as $birthday): ?>
            <div class="dashboard-birthday-item">
              <img class="dashboard-birthday-avatar"
                src="<?php echo h($birthday['image']); ?>"
                alt="">
              <div>
                <div class="dashboard-birthday-name"><?php echo h($birthday['name']); ?></div>
                <div class="dashboard-birthday-date">
                  <i class="fa fa-calendar"></i>
                  <?php echo h($birthday['date_of_birth']); ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-center text-muted">No employee birthdays this month.</p>
        <?php endif; ?>
      </div>
      <div class="panel-footer birthday-export-actions">
        <button type="button" class="btn btn-primary btn-sm exports">
          <i class="fa fa-file-excel-o"></i> EXPORT
        </button>
        <button type="button" class="btn btn-default btn-sm print">
          <i class="fa fa-print"></i> PRINT
        </button>
      </div>
    </div>
  </div>

  <div class="col-md-4" style="display: flex;">
    <div class="panel panel-primary dashboard-analytics-panel" style="display: flex; flex-direction: column; width: 100%;">
      <div class="panel-heading"><i class="fa fa-bar-chart"></i> AGE DISTRIBUTION</div>
      <div class="panel-body dashboard-age-panel-body" style="flex: 1; overflow: auto;">
        <div class="dashboard-age-distribution">
          <?php if ($ageDistributionTotal > 0): ?>
            <div class="dashboard-age-chart" role="img" aria-label="Employee age distribution histogram">
              <?php foreach ($ageDistribution as $ageGroup): ?>
                <?php
                $barHeight = $ageDistributionMaxCount > 0
                  ? ($ageGroup['employee_count'] / $ageDistributionMaxCount) * 100
                  : 0;
                ?>
                <div class="dashboard-age-column">
                  <span class="dashboard-age-value">
                    <?php echo number_format($ageGroup['employee_count']); ?>
                    <span class="dashboard-age-percent"><?php echo h($ageGroup['percent']); ?>%</span>
                  </span>
                  <div class="dashboard-age-track" aria-hidden="true">
                    <div
                      class="dashboard-age-fill"
                      style="height: <?php echo number_format($barHeight, 2, '.', ''); ?>%;"
                    ></div>
                  </div>
                  <span class="dashboard-age-label"><?php echo h($ageGroup['age_bracket']); ?></span>
                </div>
              <?php endforeach; ?>
            </div>
            <div class="dashboard-age-total">
              Total: <?php echo number_format($ageDistributionTotal); ?>
            </div>
          <?php else: ?>
            <p class="text-center text-muted">No employee age data available.</p>
          <?php endif; ?>
        </div>
      </div>
      <div class="panel-footer age-distribution-actions">
        <button type="button" class="btn btn-primary btn-sm exports">
          <i class="fa fa-file-excel-o"></i> EXPORT
        </button>
        <button type="button" class="btn btn-default btn-sm print">
          <i class="fa fa-print"></i> PRINT
        </button>
      </div>
    </div>
  </div>

  <div class="col-md-4" style="display: flex;">
    <div class="panel panel-primary dashboard-analytics-panel" style="display: flex; flex-direction: column; width: 100%;">
      <div class="panel-heading">
        <i class="fa fa-dot-circle-o"></i> PENDING REQUESTS
      </div>
      <div class="panel-body" style="flex: 1; overflow: auto;">
        <div class="requests-wrapper" style="position:relative">
          <?php $showNotifHub = isset($currentUser) && hasAccess('dashboard notification/index', $currentUser); ?>
          <?php if ($showNotifHub): ?>

          <?php endif; ?>

          <div class="col-md-12">
            <table class="table requests-table" style="font-size:12px;">
              <thead>
                <tr>
                  <th>TYPE OF REQUEST</th>
                  <th class="text-center" style="width:150px">COUNT</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($pendingRequests as $request): ?>
                  <?php
                  // determine color, icon, and shortcut URL per request type
                  switch (strtolower($request['type'])) {
                    case 'loyalty requests':
                      $bg = '#1B3F94';
                      $icon = 'fa-user';
                      $requestUrl = '#/admin-loyalty-request';
                      break;
                    case 'official travel requests':
                      $bg = '#2BA8A4';
                      $icon = 'fa-plane';
                      $requestUrl = '#/admin-official-travel-request';
                      break;
                    case 'loan requests':
                      $bg = '#2E7FC4';
                      $icon = 'fa-money';
                      $requestUrl = '#/admin-loan-request';
                      break;
                    case 'compensatory time offs':
                      $bg = '#F2B01E';
                      $icon = 'fa-clock-o';
                      $requestUrl = '#/admin-compensatory-time-off';
                      break;
                    case 'pass slips':
                      $bg = '#9FB2E0';
                      $icon = 'fa-ticket';
                      $requestUrl = '#/admin-pass-slip';
                      break;
                    case 'leave applications':
                      $bg = '#4A6BBF';
                      $icon = 'fa-calendar';
                      $requestUrl = '#/admin-leave-application';
                      break;
                    case 'dtr manual entry requests':
                      $bg = '#2E7FC4';
                      $icon = 'fa-edit';
                      $requestUrl = '#/admin-dtr-manual-entry-requests';
                      break;
                    case 'leave cancellation requests':
                      $bg = '#B3262B';
                      $icon = 'fa-times-circle';
                      $requestUrl = '#/admin-leave-cancellation-requests';
                      break;
                    case 'employment certificates':
                      $bg = '#12296B';
                      $icon = 'fa-certificate';
                      $requestUrl = '#/admin-employment-certificate';
                      break;
                    case 'employment clearances':
                      $bg = '#4A6BBF';
                      $icon = 'fa-shield';
                      $requestUrl = '#/admin-employment-clearance';
                      break;
                    default:
                      $bg = '#6B7587';
                      $icon = 'fa-info-circle';
                      $requestUrl = '#';
                      break;
                  }
                  ?>
                  <tr class="clickable-row" data-href="<?php echo $requestUrl; ?>" <?php echo strtolower($request['type']) === 'leave applications' ? ' id="leave-applications-row"' : '' ?>>
                    <td class="uppercase"><span class="requests-type-icon" style="background:<?php echo $bg; ?>; color:#fff;"><i class="fa <?php echo $icon; ?>"></i></span><?php echo $request['type']; ?></td>
                    <td class="text-center">
                      <?php if ($request['count'] > 0): ?>
                        <span class="badge-pill" style="background:<?php echo $bg; ?>;">
                          <?php echo $request['count']; ?>
                        </span>
                      <?php else: ?>
                        <span class="text-muted"><?php echo $request['count']; ?></span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>

              </tbody>
              <tfoot>
                <tr style="background-color: #f5f5f5; font-weight: bold;">
                  <td class="text-right">TOTAL PENDING:</td>
                  <td class="text-center"><span id="pending-total-footer"><?php echo $totalPendingRequests; ?></span></td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="row" style="display:flex;flex-wrap:wrap;">
  <div class="col-md-4" style="display:flex;">
    <div class="panel panel-primary dashboard-analytics-panel" style="display:flex;flex-direction:column;width:100%;">
      <div class="panel-heading"><i class="fa fa-users"></i> HEADCOUNT BY EMPLOYMENT CATEGORY</div>
      <div class="panel-body dashboard-headcount-list">
        <?php if (!empty($headcountByCategory['datas'])): ?>
          <?php foreach ($headcountByCategory['datas'] as $item): ?>
            <?php
            $barWidth = $headcountByCategory['maxCount'] > 0
              ? ($item['headcount'] / $headcountByCategory['maxCount']) * 100
              : 0;
            ?>
            <div class="dashboard-headcount-item">
              <div class="dashboard-headcount-label">
                <span><?php echo h($item['label']); ?></span>
                <strong><?php echo number_format($item['headcount']); ?></strong>
              </div>
              <div class="dashboard-headcount-track" aria-hidden="true">
                <div class="dashboard-headcount-fill" style="width: <?php echo number_format($barWidth, 2, '.', ''); ?>%;"></div>
              </div>
              <span class="dashboard-headcount-percent"><?php echo h($item['percent']); ?>%</span>
            </div>
          <?php endforeach; ?>
          <div class="dashboard-headcount-total">Total employees: <?php echo number_format($totalEmployees); ?></div>
        <?php else: ?>
          <p class="text-center text-muted">No employee category data available.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-md-4" style="display:flex;">
    <div class="panel panel-primary dashboard-analytics-panel" style="display:flex;flex-direction:column;width:100%;">
      <div class="panel-heading"><i class="fa fa-signal"></i> HEADCOUNT BY SALARY GRADE / LEVEL</div>
      <div class="panel-body dashboard-headcount-list">
        <?php if (!empty($headcountBySalaryGrade['datas'])): ?>
          <?php foreach ($headcountBySalaryGrade['datas'] as $item): ?>
            <?php
            $barWidth = $headcountBySalaryGrade['maxCount'] > 0
              ? ($item['headcount'] / $headcountBySalaryGrade['maxCount']) * 100
              : 0;
            ?>
            <div class="dashboard-headcount-item">
              <div class="dashboard-headcount-label">
                <span><?php echo h($item['label'] === 'Not recorded' ? $item['label'] : 'Level ' . $item['label']); ?></span>
                <strong><?php echo number_format($item['headcount']); ?></strong>
              </div>
              <div class="dashboard-headcount-track" aria-hidden="true">
                <div class="dashboard-headcount-fill" style="width: <?php echo number_format($barWidth, 2, '.', ''); ?>%;"></div>
              </div>
              <span class="dashboard-headcount-percent"><?php echo h($item['percent']); ?>%</span>
            </div>
          <?php endforeach; ?>
          <div class="dashboard-headcount-total">Total employees: <?php echo number_format($totalEmployees); ?></div>
        <?php else: ?>
          <p class="text-center text-muted">No salary grade data available.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-md-4" style="display:flex;">
    <div class="panel panel-primary dashboard-analytics-panel" style="display:flex;flex-direction:column;width:100%;">
      <div class="panel-heading"><i class="fa fa-money"></i> HEADCOUNT BY MONTHLY SALARY (PHP)</div>
      <div class="panel-body dashboard-headcount-list">
        <?php if (!empty($headcountBySalaryRange['datas'])): ?>
          <?php foreach ($headcountBySalaryRange['datas'] as $item): ?>
            <?php
            $barWidth = $headcountBySalaryRange['maxCount'] > 0
              ? ($item['headcount'] / $headcountBySalaryRange['maxCount']) * 100
              : 0;
            ?>
            <div class="dashboard-headcount-item">
              <div class="dashboard-headcount-label">
                <span><?php echo h($item['label']); ?></span>
                <strong><?php echo number_format($item['headcount']); ?></strong>
              </div>
              <div class="dashboard-headcount-track" aria-hidden="true">
                <div class="dashboard-headcount-fill" style="width: <?php echo number_format($barWidth, 2, '.', ''); ?>%;"></div>
              </div>
              <span class="dashboard-headcount-percent"><?php echo h($item['percent']); ?>%</span>
            </div>
          <?php endforeach; ?>
          <div class="dashboard-headcount-total">Total employees: <?php echo number_format($totalEmployees); ?></div>
        <?php else: ?>
          <p class="text-center text-muted">No salary data available.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<div class="row" style="display:flex;flex-wrap:wrap;">
  <div class="col-md-4" style="display:flex;">
    <div class="panel panel-primary" style="display:flex;flex-direction:column;width:100%;">
      <div class="panel-heading">
        <i class="fa fa-file-text-o"></i> JOB ORDER MONITORING
      </div>
      <div class="panel-body dashboard-birthday-list" style="flex:1;">
        <?php if (!empty($jobOrderMonitoring)): ?>
          <?php foreach ($jobOrderMonitoring as $contract): ?>
            <?php
            $countdownClass = $contract['days_remaining'] === null
              ? 'is-upcoming'
              : ($contract['days_remaining'] < 0
                ? 'is-expired'
                : ($contract['days_remaining'] <= 30 ? 'is-expiring' : 'is-upcoming'));
            ?>
            <div class="dashboard-birthday-item">
              <span class="dashboard-contract-icon" aria-hidden="true">
                <i class="fa fa-file-text-o"></i>
              </span>
              <div>
                <div class="dashboard-birthday-name"><?php echo h($contract['employee_name']); ?></div>
                <div class="dashboard-birthday-date">
                  <?php echo h($contract['position_name']); ?>
                  <?php if (!empty($contract['office_name'])): ?>
                    &middot; <?php echo h($contract['office_name']); ?>
                  <?php endif; ?>
                </div>
                <div class="dashboard-birthday-date">
                  <i class="fa fa-calendar"></i>
                  <?php if (!empty($contract['date_to'])): ?>
                    Contract ends <?php echo h($contract['date_to']); ?>
                  <?php else: ?>
                    Contract end date not recorded
                  <?php endif; ?>
                </div>
                <span class="dashboard-contract-days <?php echo $countdownClass; ?>">
                  <?php echo h($contract['days_label']); ?>
                </span>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-center text-muted">No Job Order employees were found.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-md-4" style="display:flex;">
    <div class="panel panel-primary dashboard-analytics-panel" style="display: flex; flex-direction: column; width: 100%;">
      <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EMPLOYEE DISTRIBUTION</div>
      <div class="panel-body" style="flex: 1; overflow: auto;">
        <div class="dashboard-distribution-chart">
          <h4 class="dashboard-chart-title">Gender</h4>
          <?php if ($genderPieTotal > 0): ?>
            <div class="dashboard-gender-chart" aria-label="Gender distribution by employee count">
              <svg class="dashboard-gender-pie" viewBox="0 0 200 200" role="img"
                aria-label="Employee gender distribution">
                <title>Employee gender distribution</title>
                <?php foreach ($genderPieSlices as $slice): ?>
                  <?php if ($slice['value'] > 0): ?>
                    <path
                      class="dashboard-gender-slice dashboard-gender-slice-<?php echo h($slice['key']); ?>"
                      d="<?php echo h($slice['path']); ?>"
                    ></path>
                  <?php endif; ?>
                <?php endforeach; ?>
              </svg>

              <div class="dashboard-gender-legend" aria-label="Chart legend">
                <?php foreach ($genderPieSlices as $slice): ?>
                  <div class="dashboard-gender-legend-row">
                    <span class="dashboard-gender-swatch dashboard-gender-swatch-<?php echo h($slice['key']); ?>"></span>
                    <span><?php echo h($slice['label']); ?></span>
                    <strong><?php echo number_format($slice['value']); ?></strong>
                    <span class="dashboard-gender-percent"><?php echo $slice['percent']; ?>%</span>
                  </div>
                <?php endforeach; ?>
                <div class="dashboard-gender-total">
                  Total employees: <?php echo number_format($genderPieTotal); ?>
                </div>
              </div>
            </div>
          <?php else: ?>
            <p class="text-muted text-center">No gender data available.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-4" style="display:flex;">
    <div class="panel panel-primary dashboard-analytics-panel" style="display:flex;flex-direction:column;width:100%;">
      <div class="panel-heading"><i class="fa fa-trophy"></i> LOYALTY AWARD</div>
      <div class="panel-body" style="flex:1;overflow:auto;">
        <div style="max-height:30vh;overflow:auto;">
          <table class="table table-bordered table-striped" style="font-size:12px">
            <thead>
              <tr>
                <th>NAME</th>
                <th class="text-center">DATE HIRED</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($loyaltyAward as $key => $data): ?>
                <tr>
                  <td class="uppercase" style="background: color:#FFF"><?php echo $data['employees']['lastName'] . ', ' . $data['employees']['firstName'] ?></td>
                  <td class="text-center" style="width:150px"><?php echo date('m/d/Y', strtotime($data['employees']['dateHired'])) ?></td>
                </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  (function() {
    $('.birthday-export-actions .exports').click(function() {
      printTable(base + 'print/birthdate_celebrant');
    });

    $('.birthday-export-actions .print').click(function() {
      printTable(base + 'print/birthdate_celebrant_print');
    });

    $('.age-distribution-actions .exports').click(function() {
      printTable(base + 'print/age_distribution');
    });

    $('.age-distribution-actions .print').click(function() {
      printTable(base + 'print/age_distribution_print');
    });
  })();
</script>
<script>
  (function() {
    var pendingCountUrl = '';
    if (typeof api !== 'undefined' && api) {
      pendingCountUrl = api + 'dashboard/pending_counts.json';
    } else {
      pendingCountUrl = '/api/dashboard/pending_counts.json';
      // console.log("API: ", pendingCountUrl);
    }
    var showNotifHub = <?php echo $showNotifHub ? 'true' : 'false'; ?>;

    function updatePendingCounts(data) {
      if (!data) {
        return;
      }

      var totalBadge = document.getElementById('pending-total-badge');
      var totalFooter = document.getElementById('pending-total-footer');
      var largeCount = document.getElementById('pending-leave-count');
      var leaveCount = document.getElementById('leave-app-count');
      var leaveDesc = document.querySelector('.requests-card-desc');

      if (totalBadge) {
        totalBadge.textContent = data.totalPendingRequests;
      }
      if (totalFooter) {
        totalFooter.textContent = data.totalPendingRequests;
      }
      if (largeCount) {
        largeCount.textContent = data.pendingLeaveApplications;
      }
      if (leaveCount) {
        leaveCount.textContent = data.pendingLeaveApplications;
      }
      if (leaveDesc) {
        if (data.pendingLeaveApplications > 0) {
          leaveDesc.textContent = data.pendingLeaveApplications + ' application' + (data.pendingLeaveApplications > 1 ? 's' : '') + ' are waiting for your review and approval.';
        } else {
          leaveDesc.textContent = 'No pending leave applications.';
        }
      }
    }

    function fetchPendingCounts() {
      if (!pendingCountUrl) {
        return;
      }

      var xhr = new XMLHttpRequest();
      xhr.open('GET', pendingCountUrl, true);
      xhr.setRequestHeader('Accept', 'application/json');
      xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
          try {
            var response = JSON.parse(xhr.responseText);
            if (response && typeof response.response !== 'undefined') {
              response = response.response;
            }
            if (response && typeof response.pendingLeaveApplications !== 'undefined') {
              updatePendingCounts(response);
              if (showNotifHub) {
                refreshNotifications();
              }
            }
          } catch (e) {
            console.error('Pending counts parse error', e);
          }
        }
      };
      xhr.send();
    }

    // Disabled: API endpoint not available - data already rendered from PHP
    // fetchPendingCounts();
    // setInterval(fetchPendingCounts, 5000);

    document.addEventListener('click', function(event) {
      var row = event.target.closest('.clickable-row');
      if (row && row.dataset && row.dataset.href) {
        window.location.href = row.dataset.href;
      }
    });

    // Notification store + UI (persisted in localStorage)
    var NOTIF_STORAGE_KEY = 'dashboard_notifications_v1';
    var notifications = [];

    function loadNotifications() {
      try {
        var raw = localStorage.getItem(NOTIF_STORAGE_KEY);
        notifications = raw ? JSON.parse(raw) : [];
      } catch (e) {
        notifications = [];
      }
    }

    function saveNotifications() {
      try {
        localStorage.setItem(NOTIF_STORAGE_KEY, JSON.stringify(notifications));
      } catch (e) {}
    }

    function pulseBadge(el) {
      if (!el) return;
      el.style.transform = 'scale(1.18)';
      el.style.transition = 'transform 160ms ease';
      setTimeout(function() {
        el.style.transform = 'scale(1)';
      }, 180);
    }

    function renderNotifHub() {
      var countElm = document.getElementById('notif-count');
      var listElm = document.getElementById('notif-list');
      var card = document.getElementById('notification-card');
      var cardSummary = document.getElementById('notif-summary');
      var cardTime = document.getElementById('notif-time');

      if (!countElm || !listElm) return;

      // Update notification card display
      if (card) {
        if (notifications.length === 0) {
          card.style.display = 'none';
        } else {
          card.style.display = 'block';
          if (cardSummary) {
            cardSummary.textContent = '+' + notifications.length + ' notification' + (notifications.length > 1 ? 's' : '');
          }
          if (cardTime) {
            var now = new Date();
            var hours = String(now.getHours()).padStart(2, '0');
            var mins = String(now.getMinutes()).padStart(2, '0');
            cardTime.textContent = hours + ':' + mins;
          }
        }
      }

      // show/hide badge; badge uses numeric count for clarity
      if (notifications.length === 0) {
        countElm.style.display = 'none';
        countElm.setAttribute('aria-label', '0 notifications');
        countElm.textContent = '';
      } else {
        countElm.style.display = 'inline-flex';
        countElm.setAttribute('aria-label', notifications.length + ' notifications');
        countElm.textContent = notifications.length;
      }
      listElm.innerHTML = '';
      if (notifications.length === 0) {
        listElm.innerHTML = '<div class="notif-empty">No notifications</div>';
        return;
      }
      notifications.forEach(function(n, idx) {
        var item = document.createElement('div');
        item.className = 'notif-item';
        item.innerHTML = '<div class="n-count">' + (n.count || '') + '</div>' +
          '<div class="n-text"><div style="font-weight:700">' + n.title + '</div><div style="font-size:12px;color:#666">' + (n.body || '') + '</div></div>';
        item.addEventListener('click', function() {
          // navigate and remove this notification
          if (n.href) window.location.href = n.href;
          notifications.splice(idx, 1);
          saveNotifications();
          renderNotifHub();
        });
        listElm.appendChild(item);
      });
    }

    function addNotification(key, title, body, count, href) {
      // avoid duplicate same-type/same-count notifications
      var exists = notifications.some(function(n) {
        return n.key === key && n.count === count;
      });
      if (exists) return;
      var obj = {
        key: key,
        title: title,
        body: body,
        count: count,
        href: href,
        ts: Date.now()
      };
      notifications.unshift(obj);
      // keep a reasonable limit
      if (notifications.length > 50) notifications.length = 50;
      saveNotifications();
      renderNotifHub();
      // pulse badge to indicate new item
      var badge = document.getElementById('notif-count');
      pulseBadge(badge);
    }

    function clearAllNotifications() {
      notifications = [];
      saveNotifications();
      renderNotifHub();
    }

    // wire hub interactions
    if (showNotifHub) {
      loadNotifications();
      renderNotifHub();
      var bubble = document.getElementById('notif-bubble');
      var panel = document.getElementById('notif-panel');
      var clearBtn = document.getElementById('notif-clear');
      if (bubble && panel) {
        bubble.addEventListener('click', function(e) {
          panel.classList.toggle('show');
        });
        // close panel when clicking outside
        document.addEventListener('click', function(ev) {
          if (!panel.contains(ev.target) && !bubble.contains(ev.target)) {
            panel.classList.remove('show');
          }
        });
      }
      if (clearBtn) clearBtn.addEventListener('click', clearAllNotifications);
    }

    function refreshNotifications() {
      var rows = document.querySelectorAll('.requests-table tbody tr');
      if (!rows.length) return;
      rows.forEach(function(row) {
        var tcell = row.querySelector('td');
        var ccell = row.querySelectorAll('td')[1];
        if (!tcell || !ccell) return;
        var rawType = tcell.textContent.trim();
        var typeText = rawType.toLowerCase();
        var numMatch = ccell.textContent.match(/(\d+)/);
        var count = numMatch ? parseInt(numMatch[1], 10) : 0;
        var href = row.dataset && row.dataset.href ? row.dataset.href : null;

        if (count <= 0) return;

        var slug = typeText.replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
        addNotification('pending-' + slug, 'Pending ' + rawType, count + ' pending request' + (count > 1 ? 's' : '') + ' need review', count, href);

        if (typeText.indexOf('leave application') !== -1) {
          addNotification('endorsement-leave', 'Leave Endorsement', count + ' leave endorsement' + (count > 1 ? 's' : '') + ' waiting for action', count, href);
        } else if (typeText.indexOf('official travel request') !== -1) {
          addNotification('endorsement-travel', 'Travel Endorsement', count + ' travel endorsement' + (count > 1 ? 's' : '') + ' waiting for action', count, href);
        }
      });
    }
  })();
</script>

</div>
</div>

<!-- <div class="modal fade" id="notice-modal" tabindex="-1" role="dialog" aria-labelledby="notice-modal-label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header" style="display: flex; width: 100%;">
        <h5 class="modal-title" style="font-size: 30px; font-weight: bold;" id="notice-modal-label">NOTICE OF STEP INCREMENT</h5>
      </div>
      <div class="modal-body" style="max-height: 500px; min-height:500px; overflow-y: auto;">
        <?php if (!empty($notice)) { ?>
          <?php foreach ($notice as $key => $data) { ?>
            <div class="s-member">
              <div class="media align-items-center">
                <img style="width: 75px;height: 75px;" src="<?php echo $data['image']; ?>" class="d-block ui-w-30 rounded-circle" alt="">
                <div class="media-body ml-5">
                  <p><?php echo $data['name']; ?></p><span><?php echo $data['date']; ?></span>
                </div>
              </div>
            </div>
          <?php } ?>
        <?php } ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div> -->

<div class="modal fade" id="notice-modal" tabindex="-1" role="dialog" aria-labelledby="notice-modal-label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">

      <div class="modal-header" style="display: flex; width: 100%;">
        <h5 class="modal-title" style="font-size: 30px; font-weight: bold;" id="notice-modal-label">
          NOTICE OF STEP INCREMENT
        </h5>
      </div>

      <div class="modal-body" style="max-height: 500px; min-height:500px; overflow-y: auto;">

        <?php if (!empty($get_nosi)) { ?>
          <?php foreach ($get_nosi as $row) { ?>
            <?php $emp = $row['Employee']; ?>

            <div class="s-member mb-3" style="margin:10px;padding:10px; border:1px solid #ddd; border-radius:5px;">
              <div class="media align-items-center" style="margin:10px">
                <img
                  src="<?php echo !empty($emp['image']) ? $emp['image'] : '/img/blank-pfp.jpg'; ?>"
                  class="d-block rounded-circle mr-3"
                  style="width:75px;height:75px;"
                  alt="Employee Image">

                <div class="media-body">
                  <p class="mb-0 font-weight-bold">
                    <?php echo h($emp['proper_name']); ?>
                  </p>
                  <small>
                    Date Hired:
                    <?php echo date('F d, Y', strtotime($emp['dateHired'])); ?>
                  </small>
                </div>
              </div>

            </div>

          <?php } ?>
        <?php } else { ?>
          <p class="text-center text-muted">No eligible employees found.</p>
        <?php } ?>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>

<!-- 
<?php if (empty($notice)) { ?>
  <script>
    $(document).ready(function() {
      $('#notice-modal').modal('show');
    });
  </script>
<?php } ?> -->

<!-- <script>

  am4core.ready(function() {

  // Themes begin
  am4core.useTheme(am4themes_animated);
  // Themes end

  var chart = am4core.create("chartdiv", am4charts.PieChart3D);

  chart.hiddenState.properties.opacity = 0; // this creates initial fade-in

  chart.legend = new am4charts.Legend();

  chart.data = [

    <?php foreach ($employees as $key => $data): ?>

      {

        count: <?php echo $data['count'] ?>,
        name: '<?php echo $data['name'] ?>'
        
      },
    <?php endforeach ?>

  ];

  var series = chart.series.push(new am4charts.PieSeries3D());

  series.dataFields.value = "count";

  series.dataFields.category = "name";

  // series.colors.list = [
  //   am4core.color("#2E7D32"),
  //   am4core.color("#558B2F"),
  //   am4core.color("#AFB42B"),
  //   am4core.color("#FDD835"),
  //   am4core.color("#FFE082"),
  //   am4core.color("#FFE0B2"),
  // ];

  }); // end am4core.ready()
  </script> -->

<div class="row">
  <div class="col-md-12">
    <div class="requests-card" id="notification-card" style="display:none; background: #e8f5e9; border: 1px solid #c8e6c9;">
      <div style="padding: 16px;">
        <div style="font-size: 12px; color: #666; margin-bottom: 8px;" id="notif-time">8:40 AM</div>
        <div style="font-size: 16px; font-weight: 600; color: #1f6f3a; margin-bottom: 12px;" id="notif-status">New Notifications</div>
        <div style="font-size: 14px; color: #555; font-weight: 500;" id="notif-summary">+0 notifications</div>
      </div>
    </div>
  </div>
</div>