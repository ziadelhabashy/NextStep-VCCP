<?php
/*
 * File:    includes/footer.php
 * Owner:   Marwan Farag
 * Covers:  NFR-11 (one footer for every page)
 *
 * The end of every page: closes <main>, prints the site footer with the
 * Facebook, Instagram and TikTok links, then loads main.js.
 * Optional setting before the require:
 *   $showSiteFooter = false;   // no footer bar (log in and sign-up pages)
 */
$showSiteFooter = $showSiteFooter ?? true;
?>
</main>
<?php if ($showSiteFooter): ?>
<footer class="site-footer">
  <div class="wrap">
    <span>NextStep · Virtual Career Counseling Platform</span>
    <div class="social">
      <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" title="Facebook">
        <svg viewBox="0 0 24 24"><path d="M15 3h-1.5A3.5 3.5 0 0 0 10 6.5V21"/><path d="M7 11.5h8"/></svg>
        <span class="sr-only">Facebook</span>
      </a>
      <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" title="Instagram">
        <svg viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="3.8"/><circle cx="17.2" cy="6.8" r="0.7"/></svg>
        <span class="sr-only">Instagram</span>
      </a>
      <a href="https://www.tiktok.com/" target="_blank" rel="noopener noreferrer" title="TikTok">
        <svg viewBox="0 0 24 24"><path d="M14 3v11.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 3c.4 2.6 2.2 4.3 5 4.5"/></svg>
        <span class="sr-only">TikTok</span>
      </a>
    </div>
  </div>
</footer>
<?php endif; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
