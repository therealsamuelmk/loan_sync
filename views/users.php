<?php
require_once '../models/UserModel.php';
require_once '../config/Database.php';

$db = (new Database())->connect();
$userModel = new UserModel($db);
$users = $userModel->getAllUsers();
?>

<div class="container-fluid p-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="text-primary mb-0">
            <i class="fas fa-users me-2"></i> Users
        </h4>

        <button class="btn btn-primary nav-btn" data-page="add_user">
            <i class="fas fa-user-plus me-1"></i> Add New User
        </button>
    </div>

    <!-- Search -->
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="form-outline">
                <input type="text" id="userSearch" class="form-control" />
                <label class="form-label">Search users...</label>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="usersTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= htmlspecialchars($user['id']) ?></td>
                            <td><?= htmlspecialchars($user['first_name']) ?></td>
                            <td><?= htmlspecialchars($user['last_name']) ?></td>
                            <td><?= htmlspecialchars($user['phone_number']) ?></td>
                            <td>
                                <span class="badge bg-info"><?= htmlspecialchars($user['role']) ?></span>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-danger delete-user-btn"
                                        data-id="<?= $user['id'] ?>">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>