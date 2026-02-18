<div class="container-fluid px-0 py-3">

    <div class="container">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-primary mb-0">
                <i class="fas fa-hand-holding-usd me-2"></i> Collections
            </h4>
        </div>

        <!-- Table Card -->
        <div class="card shadow-sm">
            <div class="card-body table-responsive">

                <!-- Search -->
                <input type="text" id="collectionSearch" class="form-control mb-3"
                       placeholder="Search collections...">

                <table class="table table-hover align-middle" id="collectionsTable">
                    <thead class="table-primary">
                        <tr>
                            <th>#</th>
                            <th>Loan ID</th>
                            <th>Customer</th>
                            <th>Agent</th>
                            <th>Amount Paid</th>
                            <th>Mode</th>
                            <th>Feedback</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- data Row -->
                        <tr>
                            <td>1</td>
                            <td>LN1</td>
                            <td>John Banda</td>
                            <td>AGT1</td>
                            <td>2,000.00</td>
                            <td>
                                <span class="badge bg-info">Partial</span>
                            </td>
                            <td>Customer paid half</td>
                            <td>2026-01-03</td>
                        </tr>
                        <!-- End Sample -->
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {

    // Search Filter
    $("#collectionSearch").on("keyup", function () {
        const value = $(this).val().toLowerCase();
        $("#collectionsTable tbody tr").filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

});
</script>
