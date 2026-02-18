<nav class="navbar navbar-expand bg-white shadow-sm px-4">
    <div class="ms-auto d-flex align-items-center gap-3">
        <span class="fw-semibold text-primary profile-btn" data-page="profile">
            <i class="fas fa-user-circle me-1"></i> <?php echo htmlspecialchars($_SESSION['phone'] ?? 'Guest'); ?>
        </span>

        <a href="./controllers/logout.php" class="btn btn-sm btn-outline-danger">
            Logout
        </a>
    </div>
</nav>
