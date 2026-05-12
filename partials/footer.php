  </main> 

  <footer class="bg-light border-top py-2 mt-auto">
    <div class="container-fluid">
      <span class="text-muted small">
        My website @ 2026
      </span>
    </div>
  </footer>

  <!-- POLL -->
   <?php if($withWidget): ?>
    <?php require __DIR__."/poll_widget.php";?>
   <?php endif; ?>
</body>
</html>