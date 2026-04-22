<div class="container-fluid footer-container mt-1">
  <div class="card shadow-lg border-0">
    <div class="card-header bg-primary text-white text-center">
      <h4 class="mb-0">Locator Slip Online</h4>
    </div>
    <div class="card-body">
      <h5 class="card-title text-center">Your Convenience at Hand</h5>
      <p class="card-text text-center">"Unlock your ultimate peace of mind—submit your locator slip online and let your leave be just a click away!"</p>
      <div class="d-flex justify-content-center">
        <a href="index.php" class="btn btn-outline-primary btn-lg">Go to Home</a>
      </div>
    </div>
    <div class="card-footer text-center text-muted">
      <small>&copy; 2024 | All Rights Reserved</small>
    </div>
  </div>
</div>

<!-- jquery cdn -->
<!-- <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script> -->
<!-- bootstrap js -->
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> -->
<!-- jquery cdn quantityBtn -->
<!-- <script defer src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> -->
<!-- <script src="js/script.js"></script> -->

<script>
    // Toggle the sidebar
    $("#menu-toggle").click(function(e) {
        e.preventDefault();
        $("#wrapper").toggleClass("toggled");
    });

    // Collapse functionality for sidebar with icon toggle
    $('#slipSubmenu').on('hidden.bs.collapse', function () {
        $('#slipIcon').removeClass('fa-chevron-up').addClass('fa-chevron-down');
        $(this).parent().find('.list-group-item').attr('aria-expanded', 'false');
    });
    $('#slipSubmenu').on('shown.bs.collapse', function () {
        $('#slipIcon').removeClass('fa-chevron-down').addClass('fa-chevron-up');
        $(this).parent().find('.list-group-item').attr('aria-expanded', 'true');
    });

    $('#accountSubmenu').on('hidden.bs.collapse', function () {
        $('#accountIcon').removeClass('fa-chevron-up').addClass('fa-chevron-down');
        $(this).parent().find('.list-group-item').attr('aria-expanded', 'false');
    });
    $('#accountSubmenu').on('shown.bs.collapse', function () {
        $('#accountIcon').removeClass('fa-chevron-down').addClass('fa-chevron-up');
        $(this).parent().find('.list-group-item').attr('aria-expanded', 'true');
    });
</script>
