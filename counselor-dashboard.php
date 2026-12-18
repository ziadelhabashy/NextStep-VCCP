<?php
// counselor-dashboard.php - counselor dashboard: slots, requests, sessions, profile (Khaled)

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/bookings.php';
require_once __DIR__ . '/includes/assessment.php';

$counselor   = require_role('counselor');
$counselorId = (int) $counselor['id'];
$tz          = new DateTimeZone('Africa/Cairo');
$now         = new DateTime('now', $tz);

// Handle direct POST actions (Add Slot, Remove Slot, Save Profile) so it works without extra files
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();
    $formAction = (string) ($_POST['form_action'] ?? '');

    // add a new free slot
    if ($formAction === 'add_slot') {
        $date    = trim((string) ($_POST['slot_date'] ?? ''));
        $rawTime = trim((string) ($_POST['slot_time'] ?? ''));
        $time    = strlen($rawTime) >= 5 ? substr($rawTime, 0, 5) : $rawTime;

        // the slot must be in the future
        $dt = DateTime::createFromFormat('Y-m-d H:i', $date . ' ' . $time, $tz);
        if (!$dt || $dt <= $now) {
            flash('error', 'Choose a date and time in the future.');
            redirect('counselor-dashboard.php?tab=availability#manage');
        }

        // save the slot (the same time twice is refused by the database)
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO availability_slots (counselor_id, start_time, is_booked) VALUES (?, ?, 0)'
            );
            $stmt->execute([$counselorId, $dt->format('Y-m-d H:i:s')]);
            flash('success', 'Slot added.');
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1062) {
                flash('error', 'You already have a slot at this time');
            } else {
                error_log('Add slot failed: ' . $e->getMessage());
                flash('error', 'Could not add slot. Please try again.');
            }
        }
        redirect('counselor-dashboard.php?tab=availability#manage');
    }

    // remove a free slot (only if nobody booked it)
    if ($formAction === 'remove_slot') {
        $slotId = (int) ($_POST['slot_id'] ?? 0);
        $stmt = $pdo->prepare(
            'DELETE FROM availability_slots WHERE id = ? AND counselor_id = ? AND is_booked = 0'
        );
        $stmt->execute([$slotId, $counselorId]);

        if ($stmt->rowCount() === 1) {
            flash('success', 'Slot removed.');
        } else {
            flash('error', 'A booked slot can not be removed');
        }
        redirect('counselor-dashboard.php?tab=availability#manage');
    }

    // save the profile form
    if ($formAction === 'save_profile') {
        $title          = trim((string) ($_POST['title'] ?? ''));
        $bio            = trim((string) ($_POST['bio'] ?? ''));
        $rawSpecialties = (string) ($_POST['specialties'] ?? '');
        $yearsRaw       = trim((string) ($_POST['experience_years'] ?? '0'));
        $qualifications = trim((string) ($_POST['qualifications'] ?? ''));
        $backUrl        = 'counselor-dashboard.php?tab=profile#manage';

        // check the length of each field
        if (mb_strlen($title, 'UTF-8') > 120) {
            flash('error', 'Title must be 120 characters or fewer.');
            redirect($backUrl);
        }
        if (mb_strlen($bio, 'UTF-8') > 1500) {
            flash('error', 'Bio must be 1500 characters or fewer.');
            redirect($backUrl);
        }
        if (mb_strlen($qualifications, 'UTF-8') > 255) {
            flash('error', 'Qualifications must be 255 characters or fewer.');
            redirect($backUrl);
        }
        if (!preg_match('/^\d+$/', $yearsRaw) || (int) $yearsRaw < 0 || (int) $yearsRaw > 60) {
            flash('error', 'Years of experience must be a whole number between 0 and 60.');
            redirect($backUrl);
        }

        $cleanSpecs = [];
        $seenLower  = [];
        // clean the specialties list: trim, no duplicates, at most 6
        foreach (explode(',', $rawSpecialties) as $part) {
            $item = trim($part);
            if ($item === '') {
                continue;
            }
            if (mb_strlen($item, 'UTF-8') > 30) {
                flash('error', 'Each specialty must be 30 characters or fewer.');
                redirect($backUrl);
            }
            $lower = mb_strtolower($item, 'UTF-8');
            if (!isset($seenLower[$lower])) {
                $seenLower[$lower] = true;
                $cleanSpecs[]      = $item;
            }
        }
        if (count($cleanSpecs) > 6) {
            flash('error', 'You can add at most 6 specialties.');
            redirect($backUrl);
        }

        $specialtiesStr = implode(',', $cleanSpecs);
        // save the profile
        $stmt = $pdo->prepare(
            'INSERT INTO counselor_profiles (user_id, title, bio, specialties, experience_years, qualifications)
             VALUES (?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
               title = VALUES(title),
               bio = VALUES(bio),
               specialties = VALUES(specialties),
               experience_years = VALUES(experience_years),
               qualifications = VALUES(qualifications)'
        );
        $stmt->execute([
            $counselorId,
            $title !== '' ? $title : null,
            $bio !== '' ? $bio : null,
            $specialtiesStr !== '' ? $specialtiesStr : null,
            (int) $yearsRaw,
            $qualifications !== '' ? $qualifications : null,
        ]);

        flash('success', 'Profile saved');
        redirect($backUrl);
    }
}

// Load counselor profile
$profStmt = $pdo->prepare(
    'SELECT title, bio, specialties, experience_years, qualifications, avg_rating, review_count
       FROM counselor_profiles
      WHERE user_id = ?
      LIMIT 1'
);
$profStmt->execute([$counselorId]);
$profile = $profStmt->fetch() ?: [
    'title'            => '',
    'bio'              => '',
    'specialties'      => '',
    'experience_years' => 0,
    'qualifications'   => '',
    'avg_rating'       => 0.0,
    'review_count'     => 0,
];

// Fetch all bookings
$allBookings    = bookings_for_user($counselor, 'all');
$sevenDaysLater = (clone $now)->modify('+7 days');

$pendingRequests  = [];
$upcomingSessions = [];
$needsNotes       = [];
$pastSessions     = [];
$next7Count       = 0;

// put each booking in the right list: requests, upcoming, needs notes or past
foreach ($allBookings as $b) {
    $status = (string) $b['status'];
    $start  = new DateTime((string) $b['start_time'], $tz);

    if ($status === 'pending') {
        $pendingRequests[] = $b;
    } elseif ($status === 'confirmed') {
        if ($start >$now) {
            $upcomingSessions[] = $b;
            if ($start <= $sevenDaysLater) {$next7Count++;
            }
        } else {
            $needsNotes[] = $b;
        }
    } else {
        $pastSessions[] = $b;
    }
}

// Sort each list by start time, earliest first
function sort_by_start($a, $b)
{
    return strcmp($a['start_time'], $b['start_time']);
}
usort($pendingRequests, 'sort_by_start');
usort($upcomingSessions, 'sort_by_start');
usort($needsNotes, 'sort_by_start');

// Load each student's latest assessment result and whether they have a CV
$studentData   = [];
$allStudentIds = [];
foreach ($allBookings as $b) {
    $allStudentIds[] = (int) $b['student_id'];
}
$allStudentIds = array_unique($allStudentIds);
if ($allStudentIds) {
    $cvStmt = $pdo->prepare('SELECT cv_path FROM student_profiles WHERE user_id = ? LIMIT 1');
    foreach ($allStudentIds as $sid) {
        $cvStmt->execute([$sid]);
        $cvPath = $cvStmt->fetchColumn();
        $studentData[$sid] = [
            'assessment' => latest_result_for_counselor($counselorId, $sid),
            'has_cv'     => !empty($cvPath),
        ];
    }
}

// Counselor's future availability slots
// the counselor's free slots in the future
$slotStmt = $pdo->prepare(
    'SELECT id, start_time, is_booked
       FROM availability_slots
      WHERE counselor_id = ? AND start_time > ?
      ORDER BY start_time ASC'
);
$slotStmt->execute([$counselorId, $now->format('Y-m-d H:i:s')]);
$mySlots = $slotStmt->fetchAll();

// short text with a student's assessment result for the requests list
function format_student_assessment(?array $res): string
{
    if (!$res) {
        return 'No assessment result yet';
    }
    return sprintf(
        'Code %s (R:%d I:%d A:%d S:%d E:%d C:%d / %d)',
        $res['top_codes'], $res['score_r'],
        $res['score_i'], $res['score_a'],
        $res['score_s'], $res['score_e'],
        $res['score_c'], $res['max_score']
    );
}

$activeTab = in_array($_GET['tab'] ?? '', ['availability', 'profile'], true) ?$_GET['tab'] : 'availability';
$todayMin  = $now->format('Y-m-d');

$pageTitle = 'Counselor dashboard';
require __DIR__ . '/includes/header.php';
?>
  <div class="wrap">
    <div class="page-head">
      <div>
        <p class="muted" style="margin:0">Counselor</p>
        <h1><?= e($counselor['full_name']) ?></h1>
      </div>
      <a href="counselor.php?id=<?= e($counselorId) ?>" class="btn btn-outline btn-sm">View public profile</a>
    </div>

    <div class="grid-3" style="margin-bottom:24px">
      <div class="panel stat mustard"><strong><?= e(count($pendingRequests)) ?></strong>Requests waiting</div>
      <div class="panel stat"><strong><?= e($next7Count) ?></strong>Sessions in the next 7 days</div>
      <div class="panel stat ink"><strong><?= e(number_format((float) $profile['avg_rating'], 1)) ?></strong>Average rating (<?= e((int)$profile['review_count']) ?>)</div>
    </div>

    <div class="grid-2">
      <div>
        <!-- Booking Requests -->
        <section class="panel">
          <h2>Booking requests</h2>
          <?php if (!$pendingRequests): ?>
            <p class="muted small">No pending booking requests.</p>
          <?php else: ?>
            <ul class="rows">
              <?php foreach ($pendingRequests as $req): ?>
                <?php
                $sid = (int) $req['student_id'];$assessText = format_student_assessment($studentData[$sid]['assessment'] ?? null);
                ?>
                <li>
                  <div>
                    <strong><?= e($req['other_name']) ?></strong> <span class="status status-pending">Pending</span>
                    <div class="meta">
                      <?= e(format_datetime((string) $req['start_time'])) ?>
                      <?php if (!empty($req['topic'])): ?> · "<?= e($req['topic']) ?>"<?php endif; ?>
                    </div>
                    <div class="meta"><?= e($assessText) ?>
                      <?php if (!empty($studentData[$sid]['has_cv'])): ?>
                        · <a href="cv.php?student=<?= e($sid) ?>">Download CV</a>
                      <?php endif; ?>
                    </div>
                  </div>
                  <div class="row-actions">
                    <form method="post" action="booking-action.php" style="display:inline-flex;gap:6px;align-items:center;flex-wrap:wrap">
                      <?= csrf_field() ?>
                      <input type="hidden" name="booking_id" value="<?= e((int) $req['id']) ?>">
                      <input type="hidden" name="action" value="accept">
                      <input type="url" aria-label="Meeting link" name="meeting_link" required maxlength="255"
                             pattern="https://.+" placeholder="Paste meeting link (https://...)"
                             title="A https:// link to your Google Meet, Zoom or Teams meeting" style="min-width:240px">
                      <button type="submit" class="btn btn-primary btn-sm">Accept</button>
                    </form>
                    <form method="post" action="booking-action.php" style="display:inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="booking_id" value="<?= e((int) $req['id']) ?>">
                      <input type="hidden" name="action" value="decline">
                      <button type="submit" class="btn btn-danger btn-sm">Decline</button>
                    </form>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </section>

        <!-- Upcoming Sessions -->
        <section class="panel">
          <h2>Upcoming sessions</h2>
          <?php if (!$upcomingSessions): ?>
            <p class="muted small">No upcoming confirmed sessions.</p>
          <?php else: ?>
            <ul class="rows">
              <?php foreach ($upcomingSessions as $up): ?>
                <?php
                $sid = (int) $up['student_id'];$assessText = format_student_assessment($studentData[$sid]['assessment'] ?? null);
                ?>
                <li>
                  <div>
                    <strong><?= e($up['other_name']) ?></strong> <span class="status status-confirmed">Confirmed</span>
                    <div class="meta">
                      <?= e(format_datetime((string) $up['start_time'])) ?>
                      <?php if (!empty($up['topic'])): ?> · <?= e($up['topic']) ?><?php endif; ?>
                    </div>
                    <div class="meta"><?= e($assessText) ?>
                      <?php if (!empty($studentData[$sid]['has_cv'])): ?>
                        · <a href="cv.php?student=<?= e($sid) ?>">Download CV</a>
                      <?php endif; ?>
                    </div>
                    <form method="post" action="booking-action.php" class="meta" style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;margin-top:6px">
                      <?= csrf_field() ?>
                      <input type="hidden" name="booking_id" value="<?= e((int) $up['id']) ?>">
                      <input type="hidden" name="action" value="set_link">
                      <label for="uplink-<?= e((int) $up['id']) ?>">Meeting link:</label>
                      <input type="url" id="uplink-<?= e((int) $up['id']) ?>" name="meeting_link" required maxlength="255"
                             pattern="https://.+" value="<?= e((string) ($up['meeting_link'] ?? '')) ?>"
                             placeholder="Paste meeting link (https://...)" style="min-width:240px">
                      <button type="submit" class="btn btn-outline btn-sm">Save link</button>
                    </form>
                  </div>
                  <div class="row-actions">
                    <?php if (can_join($up)): ?>
                      <a href="join.php?id=<?= e((int) $up['id']) ?>" class="btn btn-primary btn-sm">Join</a>
                    <?php else: ?>
                      <button type="button" class="btn btn-primary btn-sm" disabled title="Opens 10 minutes before">Join</button>
                    <?php endif; ?>
                    <?php if (can_cancel($up)): ?>
                      <form method="post" action="booking-cancel.php" style="display:inline" onsubmit="return confirm('Cancel this session?')">
                        <?= csrf_field() ?>
                        <input type="hidden" name="booking_id" value="<?= e((int) $up['id']) ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                      </form>
                    <?php endif; ?>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </section>

        <!-- Write Session Notes -->
        <section class="panel">
          <h2>Write session notes</h2>
          <?php if (!$needsNotes): ?>
            <p class="muted small">No started sessions waiting for notes.</p>
          <?php else: ?>
            <form method="post" action="notes-save.php">
              <?= csrf_field() ?>
              <div class="field">
                <label for="session">Session (started)</label>
                <select id="session" name="booking_id" required>
                  <?php foreach ($needsNotes as $nn): ?>
                    <option value="<?= e((int) $nn['id']) ?>">
                      <?= e($nn['other_name']) ?> · <?= e(format_datetime((string) $nn['start_time'])) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="field">
                <label for="notes">Private notes (only you can see these)</label>
                <textarea id="notes" name="notes" rows="3" maxlength="5000"></textarea>
              </div>
              <div class="field">
                <label for="recs">Recommendations for the student</label>
                <textarea id="recs" name="recommendations" rows="3" maxlength="5000" required></textarea>
              </div>
              <button type="submit" class="btn btn-primary btn-sm">Save notes and complete session</button>
            </form>
          <?php endif; ?>
        </section>

        <!-- Past Sessions -->
        <section class="panel">
          <h2>Past sessions</h2>
          <?php if (!$pastSessions): ?>
            <p class="muted small">No past sessions yet.</p>
          <?php else: ?>
            <ul class="rows">
              <?php foreach (array_slice($pastSessions, 0, 10) as $ps): ?>
                <li style="display:block">
                  <div>
                    <strong><?= e($ps['other_name']) ?></strong>
                    <span class="status status-<?= e($ps['status']) ?>"><?= e(ucfirst((string) $ps['status'])) ?></span>
                    <div class="meta">
                      <?= e(format_datetime((string) $ps['start_time'])) ?>
                      <?php if (!empty($ps['topic'])): ?> · <?= e($ps['topic']) ?><?php endif; ?>
                    </div>
                  </div>
                  <?php if (!empty($ps['recommendations'])): ?>
                    <p class="small" style="margin:6px 0 0"><strong>Recommendations sent:</strong> <?= nl2br(e($ps['recommendations'])) ?></p>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </section>
      </div>

      <aside>
        <section class="panel" id="manage" data-tabs>
          <div class="tabs">
            <button type="button"<?= $activeTab === 'availability' ? ' class="active"' : '' ?> data-tab="tab-availability">Availability</button>
            <button type="button"<?= $activeTab === 'profile' ? ' class="active"' : '' ?> data-tab="tab-profile">Your profile</button>
          </div>

          <!-- Tab 1: Availability Slots -->
          <div class="tab-panel" id="tab-availability"<?= $activeTab === 'availability' ? '' : ' hidden' ?>>
            <form method="post" action="counselor-dashboard.php">
              <?= csrf_field() ?>
              <input type="hidden" name="form_action" value="add_slot">
              <div class="field">
                <label for="new-slot-date">Date</label>
                <input type="date" id="new-slot-date" name="slot_date" min="<?= e($todayMin) ?>" required>
              </div>
              <div class="field">
                <label for="new-slot-time">Start time</label>
                <input type="time" id="new-slot-time" name="slot_time" required>
              </div>
              <button type="submit" class="btn btn-outline btn-sm">Add slot</button>
            </form>

            <?php if (!$mySlots): ?>
              <p class="muted small" style="margin-top:14px">No future slots added yet.</p>
            <?php else: ?>
              <ul class="rows" style="margin-top:14px">
                <?php foreach ($mySlots as $sl): ?>
                  <li>
                    <span><?= e(format_datetime((string) $sl['start_time'])) ?></span>
                    <?php if ((int) $sl['is_booked'] === 1): ?>
                      <span class="status status-confirmed">Booked</span>
                    <?php else: ?>
                      <form method="post" action="counselor-dashboard.php" style="display:inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="form_action" value="remove_slot">
                        <input type="hidden" name="slot_id" value="<?= e((int) $sl['id']) ?>">
                        <button type="submit" class="btn btn-ghost btn-sm">Remove</button>
                      </form>
                    <?php endif; ?>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div>

          <!-- Tab 2: Counselor Profile Editor -->
          <div class="tab-panel" id="tab-profile"<?= $activeTab === 'profile' ? '' : ' hidden' ?>>
            <form method="post" action="counselor-dashboard.php">
              <?= csrf_field() ?>
              <input type="hidden" name="form_action" value="save_profile">
              <div class="field">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" maxlength="120" value="<?= e($profile['title'] ?? '') ?>">
              </div>
              <div class="field">
                <label for="bio">Bio</label>
                <textarea id="bio" name="bio" rows="5" maxlength="1500"><?= e($profile['bio'] ?? '') ?></textarea>
              </div>
              <div class="field">
                <label for="specialties">Specialties (comma separated, at most 6)</label>
                <input type="text" id="specialties" name="specialties" value="<?= e($profile['specialties'] ?? '') ?>">
              </div>
              <div class="field">
                <label for="experience_years">Years of experience</label>
                <input type="number" id="experience_years" name="experience_years" min="0" max="60" value="<?= e((int) ($profile['experience_years'] ?? 0)) ?>">
              </div>
              <div class="field">
                <label for="qualifications">Qualifications</label>
                <input type="text" id="qualifications" name="qualifications" maxlength="255" value="<?= e($profile['qualifications'] ?? '') ?>">
              </div>
              <button type="submit" class="btn btn-primary btn-sm">Save profile</button>
            </form>
          </div>
        </section>
      </aside>
    </div>
  </div>
<?php require __DIR__ . '/includes/footer.php'; ?>
