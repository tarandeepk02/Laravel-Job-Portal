<!-- ================= FOOTER ================= -->
<footer class="bg-white border-top py-3 mt-auto">
  <div class="container-fluid px-3 px-lg-4">
    <div class="d-flex flex-wrap justify-content-between gap-2"> <small class="text-muted">Copyright &copy; {{ date('Y') }} Job Portal. All Rights Reserved. </small></div>
  </div>
</footer>
</div>
<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        $('#listTable').DataTable({
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            ordering: false,
            searching: true,
            paging: true,
        });
    });
</script>
</body></html>