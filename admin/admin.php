<?php
declare(strict_types=1);
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/helpers.php';

$pdo = database();
$today = (new DateTimeImmutable('today'))->format('Y-m-d');
$yesterday = (new DateTimeImmutable('yesterday'))->format('Y-m-d');
$count = static function (PDO $pdo, string $sql, array $params = []): int {
  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  return (int) $stmt->fetchColumn();
};
$todayVisitors = $count($pdo, 'SELECT COUNT(*) FROM visitor_logs WHERE visit_date = ?', [$today]);
$studyVisits = $count($pdo, "SELECT COUNT(*) FROM visitor_logs WHERE visit_date = ? AND purpose = 'Study'", [$today]);
$borrowVisits = $count($pdo, "SELECT COUNT(*) FROM visitor_logs WHERE visit_date = ? AND purpose = 'Borrow Book'", [$today]);
$yesterdayVisitors = $count($pdo, 'SELECT COUNT(*) FROM visitor_logs WHERE visit_date = ?', [$yesterday]);
$change = $yesterdayVisitors > 0 ? (($todayVisitors - $yesterdayVisitors) / $yesterdayVisitors) * 100 : 0;
$changeLabel = sprintf('%s%.0f%% from yesterday', $change >= 0 ? '+' : '', $change);
$logsStmt = $pdo->prepare('SELECT student_name, program, year_level, purpose, visit_date, visit_time FROM visitor_logs ORDER BY created_at DESC');
$logsStmt->execute();
$logs = $logsStmt->fetchAll();
$activity = array_fill(8, 6, 0);
$activityStmt = $pdo->prepare('SELECT HOUR(visit_time) AS visit_hour, COUNT(*) AS total FROM visitor_logs WHERE visit_date = ? GROUP BY HOUR(visit_time)');
$activityStmt->execute([$today]);
foreach ($activityStmt->fetchAll() as $row) {
  if ((int) $row['visit_hour'] >= 8 && (int) $row['visit_hour'] <= 13) {
    $activity[(int) $row['visit_hour'] - 8] = (int) $row['total'];
  }
}
$maxActivity = max($activity) ?: 1;
$programStmt = $pdo->prepare('SELECT program, COUNT(*) AS total FROM visitor_logs WHERE visit_date = ? GROUP BY program ORDER BY total DESC');
$programStmt->execute([$today]);
$programStats = $programStmt->fetchAll();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Staff Portal — Library Logbook</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
  </head>
  <body>
    <div id="loginView" class="login-view" hidden>
      <a class="login-brand" href="../index.php">
        <img src="../assets/images/ssu-removebg-preview.png" alt="School logo">
        <span>SSU Library</span>
      </a>
      <div class="login-card">
        <p class="eyebrow">Staff access only</p>
        <h1>Welcome back</h1>
        <p>Log in to view the Library Room Logbook.</p>
        <form id="loginForm" method="post" action="authenticate.php">
          <label>Username or email<input required type="text" placeholder="Enter your username">
          </label>
          <label>Password<input required type="password" placeholder="Enter your password">
          </label>
          <button class="primary">Login <i class="fa-solid fa-arrow-right">
            </i>
          </button>
        </form>
        <a href="../index.php">← Back to student logbook</a>
      </div>
    </div>
    <div id="dashboard">
      <aside>
        <a class="side-brand">
          <img src="../assets/images/ssu-removebg-preview.png" alt="School logo">
          <span>SSU Library<small>Staff portal</small>
          </span>
        </a>
        <nav>
          <button class="active" data-view="overview">
            <i class="fa-solid fa-grid-2">
            </i>Dashboard</button>
          <button data-view="logs">
            <i class="fa-solid fa-clipboard-list">
            </i>Visitor logs</button>
          <button data-view="reports">
            <i class="fa-solid fa-chart-column">
            </i>Reports</button>
        </nav>
        <div class="side-bottom">
          <button data-view="profile">
            <i class="fa-regular fa-user">
            </i>My profile</button>
          <a href="logout.php">
            <i class="fa-solid fa-right-from-bracket">
            </i>Logout</a>
        </div>
      </aside>
      <main>
        <header>
          <div>
            <p class="eyebrow">Library room logbook</p>
            <h1 id="pageTitle">Good morning, <?= e($authenticatedStaff['name']) ?></h1>
          </div>
          <div class="today">
            <i class="fa-regular fa-calendar">
            </i> <?= e(date('F j, Y')) ?></div>
        </header>
        <section id="overview" class="view active">
          <div class="stat-grid">
            <article>
              <span class="stat-icon blue">
                <i class="fa-solid fa-users">
                </i>
              </span>
              <p>Today's visitors</p>
              <strong id="reportTotal"><?= $todayVisitors ?></strong>
              <small><i class="fa-solid fa-arrow-trend-up"></i> <?= e($changeLabel) ?></small>
            </article>
            <article>
              <span class="stat-icon green">
                <i class="fa-solid fa-user-check">
                </i>
              </span>
              <p>Currently logged visitors</p>
              <strong><?= $todayVisitors ?></strong>
              <small>Today's recorded visitors</small>
            </article>
            <article>
              <span class="stat-icon purple">
                <i class="fa-solid fa-book-open">
                </i>
              </span>
              <p>Today's study visits</p>
              <strong id="reportStudy"><?= $studyVisits ?></strong>
              <small>Today's study visits</small>
            </article>
            <article>
              <span class="stat-icon orange">
                <i class="fa-solid fa-book-bookmark">
                </i>
              </span>
              <p>Borrow book visits</p>
              <strong id="reportBorrow"><?= $borrowVisits ?></strong>
              <small>Today's borrow book visits</small>
            </article>
          </div>
          <section class="panel">
            <div class="panel-head">
              <div>
                <h2>Today's visitor activity</h2>
                <p>Library room visitors by hour</p>
              </div>
              <button class="text-btn" data-view="logs">View all logs <i class="fa-solid fa-arrow-right">
                </i>
              </button>
            </div>
            <div class="chart">
              <?php foreach ($activity as $total): ?>
                <div style="height:<?= (int) (($total / $maxActivity) * 100) ?>%"><b><?= $total ?></b></div>
              <?php endforeach; ?>
            </div>
            <div class="chart-labels">
              <span>8 AM</span>
              <span>9 AM</span>
              <span>10 AM</span>
              <span>11 AM</span>
              <span>12 PM</span>
              <span>1 PM</span>
            </div>
          </section>
        </section>
        <section id="logs" class="view">
          <div class="panel">
            <div class="panel-head">
              <div>
                <h2>Visitor logs</h2>
                <p>Newest visitor records appear first.</p>
              </div>
              <button id="exportLogs" class="secondary">
                <i class="fa-solid fa-download">
                </i> Export CSV</button>
            </div>
            <div class="filters">
              <label>
                <i class="fa-solid fa-magnifying-glass">
                </i>
                <input id="searchLogs" placeholder="Search visitor name">
              </label>
              <select id="programFilter">
                <option value="">All programs</option>
                <option>BS Information Technology</option>
                <option>BS Education</option>
                <option>BS Computer Science</option>
                <option>BS Psychology</option>
                <option>Other</option>
              </select>
              <select id="purposeFilter">
                <option value="">All purposes</option>
                <option>Study</option>
                <option>Borrow Book</option>
              </select>
              <select id="dateFilter">
                <option value="">All dates</option>
                <option value="<?= e(date('Y-m-d')) ?>"><?= e(date('F j, Y')) ?></option>
                <option value="<?= e(date('Y-m-d', strtotime('-1 day'))) ?>"><?= e(date('F j, Y', strtotime('-1 day'))) ?></option>
              </select>
            </div>
            <div class="table-wrap">
              <table>
                <thead>
                  <tr>
                    <th>Student name</th>
                    <th>Program / Course</th>
                    <th>Year Level</th>
                    <th>Purpose</th>
                    <th>Date</th>
                    <th>Time</th>
                  </tr>
                </thead>
                <tbody id="logBody">
                  <?php foreach ($logs as $log):
                    $studentName = $log['student_name'];
                    $program = $log['program'];
                    $yearLevel = $log['year_level'];
                    $purpose = $log['purpose'];
                    $visitDate = date('F j, Y', strtotime($log['visit_date']));
                    $visitTime = date('g:i A', strtotime($log['visit_time']));
                  ?>
                  <tr data-search="<?= e(strtolower(implode(' ', [$studentName, $program, $yearLevel, $purpose, $visitDate, $visitTime]))) ?>" data-program="<?= e($program) ?>" data-purpose="<?= e($purpose) ?>" data-date="<?= e($visitDate) ?>">
                    <td>
                      <b>
                        <?= e($studentName) ?>
                      </b>
                    </td>
                    <td>
                      <?= e($program) ?>
                    </td>
                    <td>
                      <?= e($yearLevel) ?>
                    </td>
                    <td>
                      <span class="badge <?= $purpose=='Study'?'study':'borrow' ?>">
                        <?= e($purpose) ?>
                      </span>
                    </td>
                    <td>
                      <?= e($visitDate) ?>
                    </td>
                    <td>
                      <?= e($visitTime) ?>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <p id="noRows" hidden>No visitor logs match the selected filters.</p>
            <div class="table-foot">
              <span id="rowCount">Showing 7 of 7 logs</span>
              <div>
                <button disabled>Previous</button>
                <button class="active">1</button>
                <button disabled>Next</button>
              </div>
            </div>
          </div>
        </section>
        <section id="reports" class="view">
          <div class="report-top">
            <div>
              <h2>Visitor reports</h2>
              <p>Review library room attendance by time period.</p>
            </div>
            <select id="reportPeriod">
              <option>Today</option>
              <option>This Week</option>
              <option>This Month</option>
              <option>Custom Date</option>
            </select>
          </div>
          <div class="stat-grid compact">
            <article>
              <p>Total visitors</p>
              <strong><?= $todayVisitors ?></strong>
            </article>
            <article>
              <p>Study visits</p>
              <strong><?= $studyVisits ?></strong>
            </article>
            <article>
              <p>Borrow book visits</p>
              <strong><?= $borrowVisits ?></strong>
            </article>
          </div>
          <div class="panel program-list">
            <div class="panel-head">
              <div>
                <h2>Visitors by program</h2>
                <p>Today's current count</p>
              </div>
            </div>
            <div id="programStats">
              <?php foreach ($programStats as $programStat): ?>
                <span><?= e($programStat['program']) ?> <b><?= (int) $programStat['total'] ?></b></span>
              <?php endforeach; ?>
            </div>
          </div>
        </section>
        <section id="profile" class="view">
          <div class="panel profile">
            <span class="avatar"><?= e(strtoupper(substr($authenticatedStaff['name'], 0, 1))) ?></span>
            <h2><?= e($authenticatedStaff['name']) ?></h2>
            <p><?= e($authenticatedStaff['email']) ?></p>
            <hr>
            <p>
              <b>Role</b>
              <br><?= e(ucfirst($authenticatedStaff['role'])) ?></p>
            <p>
              <b>Account status</b>
              <br>
              <span class="badge study">Active</span>
            </p>
          </div>
        </section>
      </main>
    </div>
    <script src="../assets/js/admin.js">
    </script>
  </body>
</html>