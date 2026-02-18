<?php

require_once '../config/Database.php';
require_once '../models/UserModel.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<div class='alert alert-danger m-4'>You are not logged in.</div>";
    exit;
}

$db = (new Database())->connect();
$userModel = new UserModel($db);

// Adjust to your actual method name:
$user = $userModel->getUserById($_SESSION['user_id']);

if (!$user) {
    echo "<div class='alert alert-danger m-4'>User not found.</div>";
    exit;
}

// Small helper
function esc($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>

<div class="container-fluid px-0 py-3">

    <div class="container" style="max-width: 980px;">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-primary mb-0">
                <i class="fas fa-user-circle me-2"></i> Profile
            </h4>

            <button class="btn btn-outline-secondary nav-btn" data-page="dashboard">
                <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
            </button>
        </div>

        <div class="row g-4">

            <!-- Profile Card -->
            <div class="col-lg-5">
                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:54px;height:54px;background:rgba(26,115,232,.12);color:#1a73e8;">
                                <i class="fas fa-user fa-lg"></i>
                            </div>
                            <div>
                                <div class="fw-semibold" style="font-size:1.05rem;">
                                    <?= esc($user['first_name'] ?? '') ?> <?= esc($user['last_name'] ?? '') ?>
                                </div>
                                <div class="text-muted small">
                                    <?= esc(ucfirst($user['role'] ?? 'agent')) ?>
                                </div>
                            </div>
                        </div>

                        <hr class="my-3">

                        <div class="mb-3">
                            <div class="text-muted small">User ID</div>
                            <div class="fw-semibold"><?= esc($user['id'] ?? '') ?></div>
                        </div>

                        <div class="mb-3">
                            <div class="text-muted small">Phone Number</div>
                            <div class="fw-semibold"><?= esc($user['phone_number'] ?? '') ?></div>
                        </div>
                    </div>
                </div>

                <div class="small text-muted mt-2">
                    Tip: Use a strong password (8+ chars, mix letters & numbers).
                </div>
            </div>

            <!-- Change Password -->
            <div class="col-lg-7">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-0 pb-0">
                        <h6 class="mb-0">
                            <i class="fas fa-key me-2 text-primary"></i> Change Password
                        </h6>
                        <div class="text-muted small mt-1">
                            Update your password to keep your account secure.
                        </div>
                    </div>

                    <div class="card-body pt-3">

                        
                        <div id="passwordAlert" class="d-none"></div>

                        <form id="changePasswordForm" autocomplete="off">

                            <div class="row g-3">

                                <div class="col-12">
                                    <div class="form-outline">
                                        <label class="form-label" for="currentPassword">Current Password</label>
                                        <input type="password" id="currentPassword" class="form-control border" required />
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-outline">
                                        <label class="form-label" for="newPassword">New Password</label>
                                        <input type="password" id="newPassword" class="form-control border" required />
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-outline">
                                        <label class="form-label" for="confirmPassword">Confirm New Password</label>
                                        <input type="password" id="confirmPassword" class="form-control border" required />
                                        
                                    </div>
                                </div>

                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-light nav-btn" data-page="dashboard">
                                    Cancel
                                </button>
                                <button type="submit" class="btn btn-primary" id="changePasswordBtn">
                                    Update Password
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

                <!-- Minimal security note -->
                <div class="mt-2 small text-muted">
                    Passwords are stored securely (hashed). Never share your password with anyone.
                </div>
            </div>

        </div>

    </div>
</div>
