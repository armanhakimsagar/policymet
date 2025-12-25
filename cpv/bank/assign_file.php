<?php 
include 'header.php'; 
include 'db.php'; 
?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/datetime/1.4.1/css/dataTables.dateTime.min.css">

<div class="container mt-5">
    <a href="dashboard.php" class="btn btn-secondary mb-3">← Back to Dashboard</a>
    <h4 class="mb-4 text-center text-primary">Assign Files to Employees</h4>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-md-3">
            <label for="min">From Date</label>
            <input type="text" id="min" class="form-control form-control-sm" placeholder="YYYY-MM-DD" autocomplete="off">
        </div>
        <div class="col-md-3">
            <label for="max">To Date</label>
            <input type="text" id="max" class="form-control form-control-sm" placeholder="YYYY-MM-DD" autocomplete="off">
        </div>
        <div class="col-md-3">
            <label for="assignedFilter">Assignment Status</label>
            <select id="assignedFilter" class="form-select form-select-sm">
                <option value="">-- All --</option>
                <option value="Assigned">Assigned</option>
                <option value="Not Assigned">Not Assigned</option>
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table id="assignTable" class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>File</th>
                    <th>Assign</th>
                    <th>Action</th>
                    <th>Assigned At</th>
                    <th>Assigned Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "
                    SELECT fu.id AS file_id, fu.name, fu.phone, fu.file_path, af.employee_id, af.assigned_at
                    FROM file_uploads fu
                    LEFT JOIN assigned_files af ON fu.id = af.file_id
                ";
                $result = mysqli_query($conn, $query);

                while ($row = mysqli_fetch_assoc($result)) {
                    $file_id = $row['file_id'];
                    $employee_id = $row['employee_id'] ?? '';
                    $assigned_at = $row['assigned_at'] ?? null;

                    $status = $assigned_at ? "Assigned" : "Not Assigned";
                    $rowClass = $assigned_at ? '' : 'table-danger';
                    $displayDate = $assigned_at ? date('d M Y h:i A', strtotime($assigned_at)) : '-';

                    echo "<tr class='$rowClass'>";
                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                    echo "<td><a href='" . htmlspecialchars($row['file_path']) . "' target='_blank'>View</a></td>";

                    echo "<form method='POST' action='assign_file_process.php'>";
                    echo "<input type='hidden' name='file_id' value='$file_id'>";

                    echo "<td>
                            <select name='employee_id' class='form-select form-select-sm' required>
                                <option value=''>-- Select --</option>";
                                $emp = mysqli_query($conn, "SELECT id, name FROM employees WHERE status='Active'");
                                while ($e = mysqli_fetch_assoc($emp)) {
                                    $selected = ($e['id'] == $employee_id) ? 'selected' : '';
                                    echo "<option value='{$e['id']}' $selected>" . htmlspecialchars($e['name']) . "</option>";
                                }
                    echo     "</select>
                          </td>";

                    echo "<td><button type='submit' name='assign' class='btn btn-sm btn-primary'>Update</button></td>";
                    echo "<td>$displayDate</td>";
                    echo "<td>$status</td>";
                    echo "</form>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/datetime/1.4.1/js/dataTables.dateTime.min.js"></script>

<script>
    $(document).ready(function () {
    // Initialize date inputs
    minDate = new DateTime($('#min'), { format: 'YYYY-MM-DD' });
    maxDate = new DateTime($('#max'), { format: 'YYYY-MM-DD' });

    const table = $('#assignTable').DataTable({
        columnDefs: [
            { targets: 6, visible: false } // hide Assigned Status for search only
        ]
    });

    $.fn.dataTable.ext.search.push(function (settings, data) {
        const min = $('#min').val();
        const max = $('#max').val();
        const assignedAt = data[5]; // Assigned At column (formatted)
        const assignedStatus = data[6]; // Assigned Status column

        // Date filter
        if (!min && !max) {
            // no date filtering
        } else {
            if (assignedAt === '-' || !assignedAt) return false;

            // Parse date string to YYYY-MM-DD
            const parts = assignedAt.split(' ');
            const monthNames = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
            const monthNum = monthNames.indexOf(parts[1]) + 1;
            const day = parts[0].padStart(2, '0');
            const year = parts[2];
            const dateStr = `${year}-${monthNum.toString().padStart(2,'0')}-${day}`;

            if (min && dateStr < min) return false;
            if (max && dateStr > max) return false;
        }

        // Assignment status filter
        const statusFilter = $('#assignedFilter').val();
        if (statusFilter) {
            if (assignedStatus !== statusFilter) return false;
        }

        return true;
    });

    // Redraw on filter changes
    $('#min, #max, #assignedFilter').on('change', function () {
        table.draw();
    });
});

</script>

<?php include 'includes/footer.php'; ?>
