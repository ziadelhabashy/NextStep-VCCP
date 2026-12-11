<?php
/*
 * File:    logout.php
 * Owner:   Ziad El-Habashy
 * Covers:  FR-02 (task Z5)
 * Ends the session (clears it, deletes the cookie, destroys it on the
 * server), then goes to the home page with "You have logged out".
 */
require_once __DIR__ . '/includes/functions.php';

end_session();
flash('success', 'You have logged out');
redirect('index.php');
