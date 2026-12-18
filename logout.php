<?php
// logout.php - logs the user out (Ziad)

require_once __DIR__ . '/includes/functions.php';

end_session();
flash('success', 'You have logged out');
// back to the home page
redirect('index.php');
