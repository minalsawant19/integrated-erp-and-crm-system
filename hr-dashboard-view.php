<?php
$hrPeriodCaption = $hrSelectedMonth ? $hrPeriodLabel : 'All time';
$hrCards = [
    ['Associate Companies', $hrAssociates, '🏢', 'cyan', 'All time', 'view-associate.php'],
    ['Current Requirements', $hrRequirements, '📋', 'green',
        $hrPositions === null ? 'Positions unavailable' : $hrNumber($hrPositions) . ' positions · ' . $hrPeriodCaption,
        'view-requirement.php'],
    ['Registered Candidates', $hrRegistered, '👥', 'orange', 'Currently registered', 'view-student.php'],
    ['Scheduled Interviews', $hrScheduled, '📅', 'purple', $hrPeriodCaption . ' · latest round',
        'view-interview-schedule-student.php']
];
$hrPipeline = [
    ['PCA Candidates', $hrPca, 'Agreed · ' . $hrPeriodCaption, 'pca', 'view-agreement-student.php'],
    ['Non-PCA Candidates', $hrNonPca, 'All time', 'non-pca', 'not-interested-candidate.php'],
    ['Placed Candidates', $hrPlaced, 'Interview date · ' . $hrPeriodCaption, 'placed', 'view-placed-candidate.php'],
    ['Rejected Candidates', $hrRejected, 'Interview date · ' . $hrPeriodCaption, 'rejected', 'view-rejected-candidates.php']
];
$hrMonthNames = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
$hrSeriesLabels = ['Requirements opened', 'Interview rounds', 'Placed candidates'];
$hrDateLabel = static function ($date) {
    if (!$date || $date === '0000-00-00') return '—';
    $timestamp = strtotime($date);
    return $timestamp === false ? '—' : date('d M Y', $timestamp);
};
?>
<link rel="stylesheet" href="css/hr-dashboard.css">
<main class="shul-dashboard hr-dashboard">
    <div class="shul-dashboard-header-row">
        <div>
            <h1 class="shul-dashboard-title">Dashboard</h1>
            <div class="shul-dashboard-subtitle">HR · Consultancy overview</div>
        </div>
        <div class="shul-month-picker hr-month-picker" data-year="<?= $hrChartYear ?>" data-month="<?= $hrEscape($hrSelectedMonth) ?>">
            <button class="shul-month-trigger" id="hr-month-trigger" type="button" aria-expanded="false" aria-controls="hr-month-panel">
                <span aria-hidden="true">📅</span> <?= $hrEscape($hrSelectedMonth ? $hrPeriodLabel : 'Select Month') ?> <span aria-hidden="true">▼</span>
            </button>
            <div class="shul-month-dropdown" id="hr-month-panel" hidden>
                <div class="shul-month-header">
                    <button type="button" id="hr-year-prev" aria-label="Previous year">‹</button>
                    <strong id="hr-year-label"><?= $hrChartYear ?></strong>
                    <button type="button" id="hr-year-next" aria-label="Next year">›</button>
                </div>
                <div class="shul-month-grid" id="hr-month-grid"></div>
                <div class="shul-month-footer">
                    <span>Activity date filter</span>
                    <?php if ($hrSelectedMonth): ?><a href="homepage.php">Clear</a><?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="shul-kpi-grid hr-kpi-grid" aria-label="Consultancy summary">
        <?php foreach ($hrCards as $hrIndex => $hrCard): ?>
            <a class="shul-kpi-card hr-kpi" href="<?= $hrEscape($hrCard[5]) ?>" style="--order:<?= $hrIndex ?>">
                <span class="shul-kpi-bar <?= $hrCard[3] ?>"></span>
                <div class="shul-kpi-top">
                    <div>
                        <div class="shul-kpi-value" <?php if ($hrCard[1] !== null): ?>data-hr-count="<?= $hrCard[1] ?>"<?php endif; ?>><?= $hrNumber($hrCard[1]) ?></div>
                        <div class="shul-kpi-label"><?= $hrEscape($hrCard[0]) ?></div>
                    </div>
                    <span class="shul-kpi-icon <?= $hrCard[3] ?>-bg" aria-hidden="true"><?= $hrCard[2] ?></span>
                </div>
                <div class="hr-kpi-foot"><span><?= $hrEscape($hrCard[4]) ?></span><span aria-hidden="true">→</span></div>
            </a>
        <?php endforeach; ?>
    </div>

    <section class="hr-panel hr-pipeline" aria-labelledby="hr-pipeline-title">
        <div class="hr-panel-heading">
            <div><h2 id="hr-pipeline-title">Candidate Pipeline</h2><p>Agreement and interview outcomes</p></div>
            <span class="chart-year-badge">HR overview</span>
        </div>
        <div class="hr-pipeline-grid">
            <?php foreach ($hrPipeline as $hrItem): ?>
                <a href="<?= $hrEscape($hrItem[4]) ?>" class="hr-pipeline-item <?= $hrEscape($hrItem[3]) ?>">
                    <span class="hr-pipeline-dot" aria-hidden="true"></span>
                    <span class="hr-pipeline-copy"><strong><?= $hrEscape($hrItem[0]) ?></strong><small><?= $hrEscape($hrItem[2]) ?></small></span>
                    <b <?php if ($hrItem[1] !== null): ?>data-hr-count="<?= $hrItem[1] ?>"<?php endif; ?>><?= $hrNumber($hrItem[1]) ?></b>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="hr-middle-grid">
        <section class="hr-panel hr-chart" aria-labelledby="hr-chart-title">
            <div class="hr-panel-heading">
                <div><h2 id="hr-chart-title">📊 Monthly Consultancy Activity</h2><p>Interviews and placements use interview dates</p></div>
                <span class="chart-year-badge"><?= $hrChartYear ?></span>
            </div>
            <?php if ($hrChartAvailable): ?>
                <div class="hr-legend">
                    <?php foreach ($hrSeriesLabels as $hrIndex => $hrLabel): ?>
                        <span><i class="hr-series-<?= $hrIndex ?>"></i><?= $hrEscape($hrLabel) ?></span>
                    <?php endforeach; ?>
                </div>
                <div class="hr-chart-scroll">
                    <svg class="hr-chart-svg" viewBox="0 0 740 250" role="img" aria-label="Monthly requirements, interview rounds and placed candidates in <?= $hrChartYear ?>">
                        <?php for ($hrTick = 0; $hrTick <= 4; $hrTick++):
                            $hrY = 208 - $hrTick * 47; ?>
                            <line x1="40" x2="728" y1="<?= $hrY ?>" y2="<?= $hrY ?>" class="hr-grid-line"/>
                            <text x="32" y="<?= $hrY + 4 ?>" text-anchor="end" class="hr-axis-label"><?= (int)($hrChartMax * $hrTick / 4) ?></text>
                        <?php endfor; ?>
                        <?php foreach ($hrMonthNames as $hrMonthIndex => $hrName):
                            $hrCenter = 40 + ($hrMonthIndex + .5) * (688 / 12); ?>
                            <?php foreach ($hrSeries as $hrSeriesIndex => $hrValues):
                                $hrValue = $hrValues[$hrMonthIndex];
                                $hrHeight = $hrValue / $hrChartMax * 188;
                                $hrX = $hrCenter - 16 + $hrSeriesIndex * 11; ?>
                                <?php if ($hrValue > 0): ?>
                                    <rect class="hr-chart-bar hr-series-<?= $hrSeriesIndex ?>" x="<?= $hrX ?>" y="<?= 208 - $hrHeight ?>"
                                          width="9" height="<?= $hrHeight ?>" rx="3" style="--order:<?= $hrMonthIndex ?>">
                                        <title><?= $hrEscape($hrName . ' · ' . $hrSeriesLabels[$hrSeriesIndex] . ': ' . $hrValue) ?></title>
                                    </rect>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <text x="<?= $hrCenter ?>" y="229" text-anchor="middle" class="hr-axis-label"><?= $hrName ?></text>
                        <?php endforeach; ?>
                    </svg>
                </div>
                <details class="hr-chart-data">
                    <summary>View chart data</summary>
                    <div class="hr-table-scroll"><table>
                        <thead><tr><th>Month</th><?php foreach ($hrSeriesLabels as $hrLabel): ?><th><?= $hrEscape($hrLabel) ?></th><?php endforeach; ?></tr></thead>
                        <tbody><?php foreach ($hrMonthNames as $hrIndex => $hrName): ?><tr><th><?= $hrName ?></th>
                            <?php foreach ($hrSeries as $hrValues): ?><td><?= $hrNumber($hrValues[$hrIndex]) ?></td><?php endforeach; ?>
                        </tr><?php endforeach; ?></tbody>
                    </table></div>
                </details>
            <?php else: ?>
                <p class="hr-empty">Activity data is temporarily unavailable.</p>
            <?php endif; ?>
        </section>

        <section class="hr-panel hr-attention" aria-labelledby="hr-attention-title">
            <div class="hr-panel-heading"><div><h2 id="hr-attention-title">Quick Summary</h2><p>Payments and HR activity</p></div></div>
            <a class="hr-summary-item due" href="view-candidate-payment.php">
                <span class="hr-summary-icon" aria-hidden="true">💳</span>
                <span><strong>Due Payments</strong><small><?= $hrDueCount === null ? 'Unavailable' : $hrNumber($hrDueCount) . ' due records' ?></small></span>
                <b><?= $hrDueBalance === null ? '—' : '₹' . number_format($hrDueBalance, 2) ?></b>
            </a>
            <a class="hr-summary-item closed" href="trash2.php">
                <span class="hr-summary-icon" aria-hidden="true">🗂️</span>
                <span><strong>Closed Requirements</strong><small>All time</small></span>
                <b><?= $hrNumber($hrClosed) ?></b>
            </a>
            <a class="hr-summary-item attendance" href="view-all-emp-attendance.php">
                <span class="hr-summary-icon" aria-hidden="true">✅</span>
                <span><strong>Attendance Today</strong><small><?= $hrMarked === null ? 'Unavailable' : $hrNumber($hrMarked) . ' marked' ?></small></span>
                <b><?= $hrNumber($hrPresent) ?> <small>present</small></b>
            </a>
        </section>
    </div>

    <div class="hr-list-grid">
        <section class="hr-panel hr-list">
            <div class="hr-panel-heading">
                <div><h2>Recent Requirements</h2><p><?= $hrEscape($hrPeriodCaption) ?> · latest opened</p></div>
                <a class="hr-view-link" href="view-requirement.php">View all →</a>
            </div>
            <?php if ($hrRecentRequirements === null): ?><p class="hr-empty">Requirements are temporarily unavailable.</p>
            <?php elseif (!$hrRecentRequirements): ?><p class="hr-empty">No requirements found for this period.</p>
            <?php else: ?>
                <div class="hr-table-scroll"><table>
                    <thead><tr><th>Company / Role</th><th>Positions</th><th>Opened</th></tr></thead>
                    <tbody><?php foreach ($hrRecentRequirements as $hrRow): ?><tr>
                        <td><strong><?= $hrEscape($hrRow['company_name']) ?></strong><small><?= $hrEscape($hrRow['job_profile']) ?></small></td>
                        <td><?= $hrNumber($hrRow['no_of_positions'] === null ? null : (int)$hrRow['no_of_positions']) ?></td>
                        <td><?= $hrEscape($hrDateLabel($hrRow['open_date'])) ?></td>
                    </tr><?php endforeach; ?></tbody>
                </table></div>
            <?php endif; ?>
        </section>
        <section class="hr-panel hr-list">
            <div class="hr-panel-heading">
                <div><h2>Upcoming Interviews</h2><p>Next scheduled interviews from today</p></div>
                <a class="hr-view-link" href="view-interview-schedule-student.php">View all →</a>
            </div>
            <?php if ($hrUpcoming === null): ?><p class="hr-empty">Interviews are temporarily unavailable.</p>
            <?php elseif (!$hrUpcoming): ?><p class="hr-empty">No upcoming interviews scheduled.</p>
            <?php else: ?>
                <div class="hr-table-scroll"><table>
                    <thead><tr><th>Candidate / Role</th><th>Date</th><th>Time</th></tr></thead>
                    <tbody><?php foreach ($hrUpcoming as $hrRow): ?><tr>
                        <td><strong><?= $hrEscape($hrRow['name']) ?></strong><small><?= $hrEscape($hrRow['position']) ?> · <?= $hrEscape($hrRow['company_name']) ?></small></td>
                        <td><?= $hrEscape($hrDateLabel($hrRow['interview_date'])) ?></td>
                        <td><?= $hrEscape($hrRow['interview_time'] ? date('h:i A', strtotime($hrRow['interview_time'])) : '—') ?></td>
                    </tr><?php endforeach; ?></tbody>
                </table></div>
            <?php endif; ?>
        </section>
    </div>
    <p class="hr-filter-note">Month filtering applies to dated activity. Company and registration totals, non-PCA records, payments, closed requirements and today’s attendance show their stated periods.</p>
</main>
<script defer src="js/hr-dashboard.js"></script>