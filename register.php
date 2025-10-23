<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Register</h3>
                    </div>
                    <div class="card-body">
                        <form id="register-form">
                            <div class="mb-3">
                                <input type="text" class="form-control" name="username" placeholder="Username" required>
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" name="firstname" placeholder="First Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" name="lastname" placeholder="Last Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="password" class="form-control" name="password" placeholder="Password" required>
                            </div>
                            <div class="mb-3">
                                <input type="password" class="form-control" name="confirm_password" placeholder="Confirm Password" required>
                            </div>
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="wantAdmin" onchange="toggleAdminCode()">
                                    <label class="form-check-label" for="wantAdmin">
                                        Register as Administrator
                                    </label>
                                </div>
                            </div>
                            <div class="mb-3" id="adminCodeDiv" style="display: none;">
                                <input type="password" class="form-control" name="admin_code" placeholder="Enter Admin Code" id="adminCode">
                                <small class="form-text text-muted">Contact system administrator for admin code</small>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Register</button>
                            </div>
                        </form>
                        <div class="text-center mt-3">
                            <a href="login.php">Already have an account? Login here</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const registerForm = document.getElementById('register-form');

        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            await registerUser();
        });

        function toggleAdminCode() {
            const adminCodeDiv = document.getElementById('adminCodeDiv');
            const adminCode = document.getElementById('adminCode');
            
            if (document.getElementById('wantAdmin').checked) {
                adminCodeDiv.style.display = 'block';
                adminCode.required = true;
            } else {
                adminCodeDiv.style.display = 'none';
                adminCode.required = false;
                adminCode.value = '';
            }
        }

        async function registerUser() {
            const formData = new FormData(registerForm);
            formData.append('action', 'register');
            
            // Check if admin registration is requested
            const wantAdmin = document.getElementById('wantAdmin').checked;
            const adminCode = formData.get('admin_code');
            
            if (wantAdmin && !adminCode) {
                Swal.fire('Warning', 'Please enter admin code to register as administrator', 'warning');
                return;
            }
            
            // Client-side validation
            const username = formData.get('username').trim();
            const firstname = formData.get('firstname').trim();
            const lastname = formData.get('lastname').trim();
            const password = formData.get('password');
            const confirmPassword = formData.get('confirm_password');

            // Check for empty fields
            if (!username || !firstname || !lastname || !password || !confirmPassword) {
                Swal.fire('Warning', 'Please fill in all required fields', 'warning');
                return;
            }

            // Check password length
            if (password.length < 8) {
                Swal.fire('Warning', 'Password must be at least 8 characters long', 'warning');
                return;
            }

            // Check password match
            if (password !== confirmPassword) {
                Swal.fire('Warning', 'Passwords do not match', 'warning');
                return;
            }
            
            const response = await fetch('api.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            
            if (result.success) {
                await Swal.fire('Success', result.message, 'success');
                location.href = 'login.php';
            } else {
                await Swal.fire('Error', result.message, 'error');
            }
        }
    </script>
</body>
</html>