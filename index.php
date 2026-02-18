<?php
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header("Location: ./auth/index.php");
        exit();
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <?php include './includes/head.php'; ?>
    </head>
    <body>
        <div class="d-flex vh-100">

            <!-- Sidebar -->
            <?php include 'includes/sidebar.php'; ?>

            <!-- Right Content Area -->
            <div class="flex-grow-1 d-flex flex-column">

                <!-- Topbar -->
                <?php include 'includes/topbar.php'; ?>

                <!-- Main Content -->
                <main id="main-content" class="flex-grow-1 p-4 overflow-auto">
                    <!-- Dynamic content -->
                </main>

                <!-- Footer -->
                <?php include 'includes/footer.php'; ?>

            </div>

        </div>
        
        <?php include './includes/scripts.php'; ?>
    </body>
</html>