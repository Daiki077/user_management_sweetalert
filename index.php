<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - User Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <!-- Welcome Card -->
        <div class="card mb-4">
            <div class="card-body text-center">
                <h1 class="card-title">Welcome back!</h1>
                <h2 class="h4 mb-3">Hello there, <?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?>!</h2>
                <p class="card-text">
                    <span class="badge <?php echo $_SESSION['is_admin'] ? 'bg-danger' : 'bg-success'; ?> fs-6">
                        <?php echo $_SESSION['is_admin'] ? 'Administrator' : 'Regular User'; ?>
                    </span>
                </p>
                <p class="lead">You are logged in as: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
            </div>
        </div>

        <!-- Action Cards -->
        <div class="row">
            <?php if ($_SESSION['is_admin']): ?>
            <!-- Admin Only Actions -->
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Manage Users</h5>
                        <p class="card-text">View and manage all registered users in the system.</p>
                        <a href="all_user.php" class="btn btn-primary">View All Users</a>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- User Profile Card -->
            <div class="col-md-<?php echo $_SESSION['is_admin'] ? '6' : '12'; ?> mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">My Profile</h5>
                        <p class="card-text">View your personal information.</p>
                        <button class="btn btn-info" onclick="showProfile()">View Profile</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Logout Section -->
        <div class="text-center mt-4">
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </div>

    <!-- Profile Modal -->
    <div class="modal fade" id="profileModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">User Profile</h5>
                    <button type="button" class="btn-close" onclick="closeProfileModal()"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-4"><strong>Username:</strong></div>
                        <div class="col-sm-8"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-4"><strong>First Name:</strong></div>
                        <div class="col-sm-8"><?php echo htmlspecialchars($_SESSION['firstname']); ?></div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-4"><strong>Last Name:</strong></div>
                        <div class="col-sm-8"><?php echo htmlspecialchars($_SESSION['lastname']); ?></div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-4"><strong>Role:</strong></div>
                        <div class="col-sm-8">
                            <span class="badge <?php echo $_SESSION['is_admin'] ? 'bg-danger' : 'bg-success'; ?>">
                                <?php echo $_SESSION['is_admin'] ? 'Administrator' : 'Regular User'; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeProfileModal()">Close</button>
                </div>
            </div>
        </div>
    </div>

    
    <script>
        // Welcome message when page loads
        document.addEventListener('DOMContentLoaded', () => {
            const userName = '<?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?>';
            const userRole = '<?php echo $_SESSION['is_admin'] ? 'Administrator' : 'Regular User'; ?>';
            
            Swal.fire({
                icon: 'success',
                title: 'Welcome Back!',
                text: `Hello ${userName}! You are logged in as ${userRole}.`,
                confirmButtonColor: '#6c757d',
                timer: 3000,
                timerProgressBar: true
            });
        });

        function showProfile() {
            document.getElementById('profileModal').style.display = 'block';
            document.getElementById('profileModal').classList.add('show');
        }

        function closeProfileModal() {
            document.getElementById('profileModal').style.display = 'none';
            document.getElementById('profileModal').classList.remove('show');
        }

 
        function validateForm(formId) {
            const form = document.getElementById(formId);
            if (!form) return true;
            
            const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
            let isEmpty = false;
            let emptyFields = [];
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isEmpty = true;
                    emptyFields.push(input.placeholder || input.name || 'field');
                    input.style.borderColor = '#dc3545';
                } else {
                    input.style.borderColor = '';
                }
            });
            
            if (isEmpty) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Information',
                    text: `Please fill in: ${emptyFields.join(', ')}`,
                    confirmButtonColor: '#6c757d'
                });
                return false;
            }
            
            return true;
        }
    </script>
</body>
</html>