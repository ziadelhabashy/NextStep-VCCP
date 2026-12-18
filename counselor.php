<?php
// counselor.php - one counselor's profile and free slots (Khaled)

require_once __DIR__ . '/includes/functions.php';

$viewer = current_user();
$counselorId = (int) ($_GET['id'] ?? 0);

// the id in the link must be a number
if ($counselorId <= 0) {
    $backLink = ($viewer && $viewer['role'] === 'student') ? 'counselors.php' : 'explore-counselors.php';
    error_page(404, 'Counselor not found', 'This counselor does not exist.', $backLink, 'Back to counselors');
}

// Load active counselor only (pending/inactive counselors give 404)
$stmt = $pdo->prepare(
    "SELECT u.id, u.full_name, cp.title, cp.bio, cp.specialties,
            cp.experience_years, cp.qualifications, cp.avg_rating, cp.review_count
       FROM users u
       INNER JOIN counselor_profiles cp ON cp.user_id = u.id
      WHERE u.id = ? AND u.role = 'counselor' AND u.status = 'active'
      LIMIT 1"
);
$stmt->execute([$counselorId]);
$counselor = $stmt->fetch();

// no active counselor with this id
if (!$counselor) {
    $backLink = ($viewer && $viewer['role'] === 'student') ? 'counselors.php' : 'explore-counselors.php';
    error_page(404, 'Counselor not found', 'This counselor is not available.', $backLink, 'Back to counselors');
}

// Latest 10 reviews (student shown as First Name + Last Initial)
$revStmt = $pdo->prepare(
    "SELECT r.rating, r.comment, r.created_at, u.full_name AS student_name
       FROM reviews r
       INNER JOIN bookings b ON b.id = r.booking_id
       INNER JOIN users u ON u.id = b.student_id
      WHERE b.counselor_id = ?
      ORDER BY r.created_at DESC, r.id DESC
      LIMIT 10"
);
// the counselor's reviews
$revStmt->execute([$counselorId]);
$reviews = $revStmt->fetchAll();

// Future slots (both free and booked for the day so students can see availability)
$slotStmt = $pdo->prepare(
    "SELECT id, start_time, is_booked
       FROM availability_slots
      WHERE counselor_id = ? AND start_time > NOW()
      ORDER BY start_time ASC"
);
// the counselor's free slots in the future
$slotStmt->execute([$counselorId]);
$rawSlots = $slotStmt->fetchAll();

// Group slots by date ('D j M', e.g., 'Mon 7 Dec')
$slotsByDay = [];
$hasFreeSlots = false;
// group the free slots by day
foreach ($rawSlots as $s) {
    $dayLabel = format_datetime((string) $s['start_time'], 'D j M');
    $slotsByDay[$dayLabel][] = $s;
    if ((int) $s['is_booked'] === 0) {
        $hasFreeSlots = true;
    }
}

$specs = array_filter(array_map('trim', explode(',', (string) ($counselor['specialties'] ?? ''))));
$backUrl = ($viewer && $viewer['role'] === 'student') ? 'counselors.php' : 'explore-counselors.php';

// shows "Laila A." instead of the full name of the reviewer
function reviewer_short_name(string $fullName): string
{
    $parts = preg_split('/\s+/u', trim($fullName)) ?: ['Student'];
    if (count($parts) === 1) {
        return $parts[0];
    }
    $first = $parts[0];
    $lastInitial = mb_substr((string) end($parts), 0, 1, 'UTF-8');
    return $first . ' ' . mb_strtoupper($lastInitial, 'UTF-8') . '.';
}

$pageTitle = (string) $counselor['full_name'];
require __DIR__ . '/includes/header.php';
?>
  <div class="wrap">
    <p><a href="<?= e($backUrl) ?>">Back to counselors</a></p>
    <div class="grid-2">
      <div>
        <section class="panel" style="display:flex;gap:20px;align-items:center;flex-wrap:wrap">
          <div class="avatar lg"><?= e(initials((string) $counselor['full_name'])) ?></div>
          <div>
            <h1 style="font-size:2rem;margin:0"><?= e($counselor['full_name']) ?></h1>
            <p class="muted" style="margin:4px 0">
              <?= e($counselor['title'] ?: 'Career counselor') ?> · <?= e((int) $counselor['experience_years']) ?> years of experience
            </p>
            <div>
              <span class="stars"><?= e(stars((float) $counselor['avg_rating'])) ?></span>
              <?= e(number_format((float) $counselor['avg_rating'], 1)) ?> (<?= e((int) $counselor['review_count']) ?> reviews)
            </div>
            <?php if ($specs): ?>
              <div class="chips">
                <?php foreach ($specs as $sp): ?>
                  <span class="chip"><?= e($sp) ?></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </section>

        <section class="panel">
          <h2>About</h2>
          <p><?= nl2br(e($counselor['bio'] ?: 'No bio provided yet.')) ?></p>
          <?php if (!empty($counselor['qualifications'])): ?>
            <p class="muted small"><?= e($counselor['qualifications']) ?></p>
          <?php endif; ?>
        </section>

        <section class="panel">
          <h2>Reviews</h2>
          <?php if (!$reviews): ?>
            <p class="muted">No reviews yet.</p>
          <?php else: ?>
            <ul class="rows">
              <?php foreach ($reviews as $rv): ?>
                <li>
                  <div>
                    <span class="stars"><?= e(stars((float) $rv['rating'])) ?></span>
                    <strong><?= e(reviewer_short_name((string) $rv['student_name'])) ?></strong>
                    <span class="muted small">· <?= e(format_datetime((string) $rv['created_at'], 'j M Y')) ?></span>
                    <?php if (!empty($rv['comment'])): ?>
                      <p class="small" style="margin:4px 0 0"><?= nl2br(e($rv['comment'])) ?></p>
                    <?php endif; ?>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </section>
      </div>

      <aside>
        <?php if ($viewer === null): ?>
          <section class="panel" style="position:sticky;top:88px">
            <h2>Book a session</h2>
            <p class="muted">Log in or create a free student account to book a 45-minute online session with <?= e($counselor['full_name']) ?>.</p>
            <div style="display:flex;flex-direction:column;gap:10px;margin-top:16px">
              <a href="login.php" class="btn btn-primary btn-block">Log in to book</a>
              <a href="register.php" class="btn btn-outline btn-block">Create a free account</a>
            </div>
          </section>
        <?php elseif ($viewer['role'] === 'student'): ?>
          <form class="panel" method="post" action="book.php" id="booking-form" style="position:sticky;top:88px">
            <?= csrf_field() ?>
            <input type="hidden" name="counselor_id" value="<?= e($counselorId) ?>">
            <input type="hidden" name="slot_id" id="selected-slot-id" value="">
            <h2>Book a session</h2>

            <?php if (!$hasFreeSlots): ?>
              <p class="muted">No available slots at the moment. Please check back later.</p>
            <?php else: ?>
              <div id="slot-picker">
                <?php foreach ($slotsByDay as $day => $daySlots): ?>
                  <div class="slot-day">
                    <h3><?= e($day) ?></h3>
                    <div class="slots">
                      <?php foreach ($daySlots as $sl): ?>
                        <?php $timeStr = format_datetime((string) $sl['start_time'], 'g:i A'); ?>
                        <?php if ((int) $sl['is_booked'] === 1): ?>
                          <button type="button" class="slot" disabled title="Already booked"><?= e($timeStr) ?></button>
                        <?php else: ?>
                          <button type="button" class="slot" data-slot-id="<?= e((int) $sl['id']) ?>" data-slot-label="<?= e($day . ', ' . $timeStr) ?>"><?= e($timeStr) ?></button>
                        <?php endif; ?>
                      <?php endforeach; ?>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>

              <div class="field">
                <label for="topic">What would you like to discuss?</label>
                <textarea id="topic" name="topic" rows="3" maxlength="255" placeholder="e.g. Choosing between data science and software engineering"></textarea>
              </div>
              <p class="small">Selected time: <strong id="chosen-slot">None</strong></p>
              <button type="submit" class="btn btn-primary btn-block" id="book-btn" disabled>Request booking</button>
              <p class="muted small" style="margin-top:10px">Sessions are 45 minutes, held online. You can cancel up to 24 hours before.</p>
            <?php endif; ?>
          </form>
          <script>
            document.addEventListener('DOMContentLoaded', function () {
              const hiddenInput = document.getElementById('selected-slot-id');
              const chosenLabel = document.getElementById('chosen-slot');
              const submitBtn = document.getElementById('book-btn');
              document.querySelectorAll('#slot-picker .slot:not([disabled])').forEach(function (btn) {
                btn.addEventListener('click', function () {
                  document.querySelectorAll('#slot-picker .slot.selected').forEach(b => b.classList.remove('selected'));
                  btn.classList.add('selected');
                  if (hiddenInput) hiddenInput.value = btn.dataset.slotId;
                  if (chosenLabel) chosenLabel.textContent = btn.dataset.slotLabel;
                  if (submitBtn) submitBtn.disabled = false;
                });
              });
            });
          </script>
        <?php endif; ?>
      </aside>
    </div>
  </div>
<?php require __DIR__ . '/includes/footer.php'; ?>