<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require '../includes/functions.php';
require '../includes/db.php';
admin_required();

$page_title = 'Contact Messages';
$active = 'contacts';

$messages = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();

include('../includes/admin-header.php');
?>

<!-- View Message Modal -->
<div class="modal fade" id="messageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-envelope-open me-2"></i>Message Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="messageBody">
                <!-- Populated by JS -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Messages Table -->
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white py-3">
        <h5 class="mb-0"><i class="bi bi-envelope me-2"></i>Contact Messages (<?php echo count($messages); ?>)</h5>
    </div>
    <div class="table-responsive">
        <table class="table mb-0" id="messagesTable">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message Preview</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($messages)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No messages yet</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($messages as $msg): ?>
                        <tr>
                            <td><strong><?php echo $msg['id']; ?></strong></td>
                            <td><?php echo sanitize($msg['name']); ?></td>
                            <td><?php echo sanitize($msg['email']); ?></td>
                            <td><?php echo sanitize($msg['subject']); ?></td>
                            <td class="text-muted"><?php echo substr(sanitize($msg['message']), 0, 50); ?>...</td>
                            <td><?php echo date('M d, Y H:i', strtotime($msg['created_at'])); ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary view-msg"
                                    data-bs-toggle="modal"
                                    data-bs-target="#messageModal"
                                    data-name="<?php echo sanitize($msg['name']); ?>"
                                    data-email="<?php echo sanitize($msg['email']); ?>"
                                    data-subject="<?php echo sanitize($msg['subject']); ?>"
                                    data-message="<?php echo sanitize($msg['message']); ?>">
                                    <i class="bi bi-eye"></i> View
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function () {
    // DataTables fix - initialize with unique ID
    if ($.fn.DataTable.isDataTable('#messagesTable')) {
        $('#messagesTable').DataTable().destroy();
    }
    $('#messagesTable').DataTable({
        paging: true,
        searching: true,
        info: true,
        ordering: true,
        pageLength: 10,
        columnDefs: [
            { orderable: false, targets: 6 } // Disable ordering on Action column
        ],
        language: {
            search: "Search Messages:"
        }
    });

    // View message in modal
    document.querySelectorAll('.view-msg').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const name    = this.getAttribute('data-name');
            const email   = this.getAttribute('data-email');
            const subject = this.getAttribute('data-subject');
            const message = this.getAttribute('data-message');

            document.getElementById('messageBody').innerHTML = `
                <table class="table table-bordered">
                    <tr>
                        <th style="width:120px">From</th>
                        <td>${name}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><a href="mailto:${email}">${email}</a></td>
                    </tr>
                    <tr>
                        <th>Subject</th>
                        <td>${subject}</td>
                    </tr>
                    <tr>
                        <th>Message</th>
                        <td>${message.replace(/\n/g, '<br>')}</td>
                    </tr>
                </table>
            `;
        });
    });
});
</script>

<?php include('../includes/admin-footer.php'); ?>