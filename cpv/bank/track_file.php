<?php 
include 'header.php'; 
include 'db.php'; 
?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">

<div class="container mt-5">
    <a href="dashboard.php" class="btn btn-secondary mb-3">← Back to Dashboard</a>
    <h4 class="mb-4 text-center text-primary">Track Uploaded Files</h4>

    <div class="row mb-4">
        <div class="col-md-3">
            <input type="text" id="phoneSearch" class="form-control" placeholder="Search by Phone">
        </div>
        <div class="col-md-3">
            <input type="text" id="dateRange" class="form-control" placeholder="Select Date Range">
        </div>
        <div class="col-md-3">
            <select id="assignFilter" class="form-select">
                <option value="">Filter by Assignment Status</option>
                <option value="Assigned">Assigned</option>
                <option value="Not Assigned">Not Assigned</option>
            </select>
        </div>
        <div class="col-md-3">
            <select id="statusFilter" class="form-select">
                <option value="">Filter by Upload Status</option>
                <option value="done">Done</option>
                <option value="pending">Pending</option>
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table id="trackTable" class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Upload Status</th>
                    <th>Assignment</th>
                    <th>Assigned To</th>
                    <th>Date</th>
                    <th>Download</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "
                    SELECT fu.*, af.employee_id, af.assigned_at, e.name AS employee_name, e.phone AS employee_phone
                    FROM file_uploads fu
                    LEFT JOIN assigned_files af ON fu.id = af.file_id
                    LEFT JOIN employees e ON af.employee_id = e.id
                ";
                $result = mysqli_query($conn, $query);

                while ($row = mysqli_fetch_assoc($result)) {
                    $all_files_present = $row['customer_photo'] && $row['customer_holding_picture'] && $row['customer_driving_license'] &&
                                         $row['customer_nid'] && $row['uploaded_file'] && $row['office_signboard'] && $row['customer_lat_long'];

                    // Auto-update status in database if needed
                    $upload_status = $all_files_present ? 'done' : 'pending';
                    if ($row['status'] !== $upload_status) {
                        $id = $row['id'];
                        mysqli_query($conn, "UPDATE file_uploads SET status = '$upload_status' WHERE id = $id");
                    }

                    $assignment_status = $row['employee_id'] ? 'Assigned' : 'Not Assigned';
                    $assignedTo = $row['employee_id'] ? "{$row['employee_name']} ({$row['employee_phone']})" : '-';
                    $created_at = date('d M Y h:i A', strtotime($row['created_at']));

                    echo "<tr>";
                    echo "<td>{$row['name']}</td>";
                    echo "<td>{$row['phone']}</td>";
                    echo "<td><span class='badge bg-" . ($upload_status == 'done' ? 'success' : 'warning') . "' data-upload-status='{$upload_status}'>{$upload_status}</span></td>";
                    echo "<td><span class='badge bg-" . ($assignment_status == 'Assigned' ? 'success' : 'danger') . "' data-status='{$assignment_status}'>{$assignment_status}</span></td>";
                    echo "<td>{$assignedTo}</td>";
                    echo "<td>{$created_at}</td>";
                    echo "<td><a class='btn btn-sm btn-primary' href='download_all.php?id={$row['id']}'>Download</a></td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<script>
    $(document).ready(function () {
        const table = $('#trackTable').DataTable({
            order: [[2, 'asc']] // sort by Upload Status (done first)
        });

        $('#phoneSearch').on('keyup', function () {
            table.column(1).search(this.value).draw();
        });

        // Assignment filter
        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
            const selectedStatus = $('#assignFilter').val();
            const statusText = $(table.row(dataIndex).node()).find('td:eq(3) span').data('status');

            return !selectedStatus || selectedStatus === statusText;
        });

        $('#assignFilter').on('change', function () {
            table.draw();
        });

        // Upload Status Filter
        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
            const selected = $('#statusFilter').val();
            const current = $(table.row(dataIndex).node()).find('td:eq(2) span').data('upload-status');
            return !selected || selected === current;
        });

        $('#statusFilter').on('change', function () {
            table.draw();
        });

        // Date Range Filter
        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
            const min = $('#dateRange').data('start');
            const max = $('#dateRange').data('end');
            const createdAt = $(table.row(dataIndex).node()).find('td:eq(5)').text();
            const fileDate = moment(createdAt, 'DD MMM YYYY hh:mm A');

            if (!min || !max) return true;
            return fileDate.isBetween(min, max, null, '[]');
        });

        $('#dateRange').daterangepicker({
            autoUpdateInput: false,
            locale: { cancelLabel: 'Clear' }
        });

        $('#dateRange').on('apply.daterangepicker', function (ev, picker) {
            $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
            $(this).data('start', picker.startDate);
            $(this).data('end', picker.endDate);
            table.draw();
        });

        $('#dateRange').on('cancel.daterangepicker', function () {
            $(this).val('');
            $(this).removeData('start').removeData('end');
            table.draw();
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
