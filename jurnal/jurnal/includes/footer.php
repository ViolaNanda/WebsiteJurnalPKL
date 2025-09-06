<footer class="bg-dark text-white text-center py-1 mt-3">
  <div class="container">
    <p class="mb-0">&copy; <?= date('Y') ?> Jurnal Digital. All rights reserved.</p>
    <small>Developed by <a href="#" class="text-warning text-decoration-none">Kelompok AMV</a></small>
  </div>
</footer>

<script src="../assets/js/jquery-3.7.1.min.js"></script>
<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="../assets/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="../assets/js/dataTables.bootstrap5.min.js"></script>
<script type="text/javascript" src="../assets/js/icon_all.min.js"></script>
<script>
    $(document).ready(function() {
      $('#myTable').DataTable();
    });
</script>
