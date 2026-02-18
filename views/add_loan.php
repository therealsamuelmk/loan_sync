<div class="container-fluid">

    <div class="container" style="max-width: 700px;">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-primary mb-0">
                <i class="fas fa-plus me-2"></i> Add New Loan
            </h4>
            <button class="btn btn-outline-secondary loans-btn" data-page="loans">
                <i class="fas fa-arrow-left me-1"></i> Back to Loans
            </button>
        </div>

        <!-- Form Card -->
        <div class="card shadow-sm">
            <div class="card-body">

                <form id="addLoanForm" enctype="multipart/form-data">

                    <!-- CUSTOMER SEARCH -->
                    <div class="mb-3 position-relative">
                        <label class="form-label">Customer (Search by NRC)</label>
                        <input type="text"
                               id="customerSearch"
                               class="form-control"
                               placeholder="Type NRC number..."
                               autocomplete="off"
                               required>

                        <input type="hidden" name="customer_id" id="customerId">

                        <div id="customerSuggestions"
                             class="list-group position-absolute w-100 shadow-sm"
                             style="z-index:1000; display:none;"></div>
                    </div>

                    <!-- LOAN PLAN -->
                    <div class="mb-3">
                        <label class="form-label">Loan Plan</label>
                        <select name="loan_plan_id"
                                id="loanPlanSelect"
                                class="form-select"
                                required>
                            <option value="" disabled selected>Select plan</option>
                        </select>
                    </div>

                    <!-- AMOUNT -->
                    <div class="mb-3">
                        <label class="form-label">Amount</label>
                        <input type="number"
                               id="loanAmount"
                               name="amount"
                               class="form-control"
                               step="0.01"
                               required>
                    </div>

                    <!-- COLLATERAL -->
                    <div class="mb-3">
                        <label class="form-label">Collateral Description</label>
                        <input type="text" name="collateral_description" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Collateral Photo</label>
                        <input type="file"
                               name="photo_url"
                               class="form-control"
                               accept="image/*"
                               required>
                    </div>

                    <!-- AUTO RETURN AMOUNT -->
                    <div class="mb-3">
                        <label class="form-label">Return Amount (Auto)</label>
                        <input type="number"
                               id="returnAmount"
                               name="return_amount"
                               class="form-control"
                               step="0.01"
                               readonly
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Return Date (Auto)</label>
                        <input type="date"
                            id="returnDate"
                            name="return_date"
                            class="form-control"
                            readonly
                            required>
                    </div>


                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light" onclick="loadPage('loans')">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            Save Loan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
