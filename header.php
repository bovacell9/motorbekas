<?php
// header.php - site header/navigation
?>
<!doctype html>
<div class="site-header">
  <div class="container" style="display:flex;align-items:center;justify-content:space-between">
    <a class="brand" href="inputdata.php">
      <span class="brand-icon" aria-hidden="true">
        <!-- simple motorcycle icon (inline SVG) enlarged -->
        <svg width="56" height="40" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" aria-hidden="true">
          <path d="M3 13h2l1-3h6l2 3h2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" />
          <circle cx="6" cy="17" r="3" stroke="currentColor" stroke-width="1.4" fill="none" />
          <circle cx="18" cy="17" r="3" stroke="currentColor" stroke-width="1.4" fill="none" />
          <path d="M14 6l2 2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" />
        </svg>
      </span>
      <span class="brand-text">MotorBekas.id</span>
      <span class="brand-sub">Bekas, Berkualitas, Surat Lengkap, Bergaransi</span>
    </a>
    <nav class="site-nav">
        <?php
        $current = basename($_SERVER['PHP_SELF']);
        if (!function_exists('nav_link')) {
          function nav_link($href, $label, $current){
            // Match active nav by filename prefix so variants like
            // inputdata_clean.php or inputdata_v2.php still activate the
            // main `inputdata` nav item.
            $current_base = pathinfo($current, PATHINFO_FILENAME);
            $href_base = pathinfo($href, PATHINFO_FILENAME);
            $is_active = false;
            if ($current_base === $href_base) {
              $is_active = true;
            } else {
              // If one name is a prefix of the other, treat it as the same page
              if (strpos($current_base, $href_base) === 0 || strpos($href_base, $current_base) === 0) {
                $is_active = true;
              }
            }
            $cls = $is_active ? 'active' : '';
            echo '<a href="'.$href.'"'.($cls? ' class="'.$cls.'"':'').'>'.$label.'</a>';
          }
        }
        nav_link('inputdata.php','Data Motor',$current);
        nav_link('transaksi.php','Transaksi',$current);
        nav_link('laporan.php','Laporan',$current);
        ?>
    </nav>
    <div class="nav-actions">
      <?php
      // Show logout only when a user session exists. Adjust session key if your auth uses a different name.
      if (session_status() === PHP_SESSION_NONE) { session_start(); }
      if (!empty($_SESSION['user'])) {
        echo '<a href="logout.php" class="btn-logout">Logout</a>';
      }
      ?>
    </div>
  </div>
</div>
<script>
// Make nav link appear active immediately on click to avoid a brief "blink"
document.addEventListener('DOMContentLoaded', function(){
  var links = document.querySelectorAll('.site-nav a');
  links.forEach(function(a){
    a.addEventListener('click', function(){
      links.forEach(function(x){ x.classList.remove('active'); });
      this.classList.add('active');
    });
  });
});
// Subtle parallax for background using CSS variables set on :root
(function(){
  var targetX = 0, targetY = 0, currentX = 0, currentY = 0, rafId = null;
  function onMove(e){
    var w = window.innerWidth, h = window.innerHeight;
    var x = (e.clientX - w/2) / (w/2); // -1..1
    var y = (e.clientY - h/2) / (h/2);
    // smaller multiplier for subtle effect
    targetX = x * 18; // px
    targetY = y * 10; // px
    if (!rafId) rafId = requestAnimationFrame(update);
  }
  function update(){
    currentX += (targetX - currentX) * 0.12;
    currentY += (targetY - currentY) * 0.12;
    document.documentElement.style.setProperty('--bg-offset-x', currentX + 'px');
    document.documentElement.style.setProperty('--bg-offset-y', currentY + 'px');
    rafId = requestAnimationFrame(update);
  }
  document.addEventListener('mousemove', onMove);
  document.addEventListener('mouseleave', function(){ targetX = 0; targetY = 0; if (!rafId) rafId = requestAnimationFrame(update); });
  // reset on resize
  window.addEventListener('resize', function(){ document.documentElement.style.setProperty('--bg-offset-x','0px'); document.documentElement.style.setProperty('--bg-offset-y','0px'); });
})();
</script>
