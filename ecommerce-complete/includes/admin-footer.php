</div> <!-- end main-content -->
</div> <!-- end body flex -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('.datatable').DataTable({
        responsive: true,
        pageLength: 25
    });

    // Sidebar active link
    const current = window.location.pathname.split('/').pop();
    document.querySelectorAll('.sidebar a').forEach(function(a) {
        if (a.getAttribute('href') && a.getAttribute('href').includes(current)) {
            a.classList.add('active');
        }
    });
});
</script>
</body>
</html>