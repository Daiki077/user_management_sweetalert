<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>All Users</h2>
            <div>
                <input type="text" class="form-control d-inline-block w-auto" id="searchInput" placeholder="Search users...">
                <button class="btn btn-primary" onclick="openModal()">Add User</button>
                <a href="index.php" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <div id="allUserTable">
            <div class="text-center">
                <div class="spinner-border" role="status"></div>
                <p>Loading...</p>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New User</h5>
                    <button type="button" class="btn-close" onclick="closeModal()"></button>
                </div>
                <form id="addUserForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <input type="text" class="form-control" name="username" placeholder="Username" >
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" name="firstname" placeholder="First Name" >
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" name="lastname" placeholder="Last Name" >
                        </div>
                        <div class="mb-3">
                            <input type="password" class="form-control" name="password" placeholder="Password" >
                        </div>
                        <div class="mb-3">
                            <input type="password" class="form-control" name="confirm_password" placeholder="Confirm Password" >
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_admin">
                                <label class="form-check-label">Admin User</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let allUsers = [];
        
        document.addEventListener('DOMContentLoaded', () => {
            getAllUser();
            document.getElementById('searchInput').addEventListener('input', filterUsers);
            document.getElementById('addUserForm').addEventListener('submit', addUser);
        });

        function openModal() {
            document.getElementById('addUserModal').style.display = 'block';
            document.getElementById('addUserModal').classList.add('show');
        }

        function closeModal() {
            document.getElementById('addUserModal').style.display = 'none';
            document.getElementById('addUserModal').classList.remove('show');
        }

        function filterUsers() {
            const search = document.getElementById('searchInput').value.toLowerCase();
            const filtered = allUsers.filter(user => 
                user.username.toLowerCase().includes(search) ||
                user.firstname.toLowerCase().includes(search) ||
                user.lastname.toLowerCase().includes(search)
            );
            displayUsers(filtered);
        }

        function displayUsers(users) {
            const table = document.getElementById('allUserTable');
            if (users.length === 0) {
                table.innerHTML = '<p class="text-center">No users found</p>';
                return;
            }
            
            table.innerHTML = `
                <table class="table table-striped">
                    <thead>
                        <tr><th>Username</th><th>First Name</th><th>Last Name</th><th>Role</th><th>Date Added</th></tr>
                    </thead>
                    <tbody>
                        ${users.map(user => `
                            <tr>
                                <td>${user.username}</td>
                                <td>${user.firstname}</td>
                                <td>${user.lastname}</td>
                                <td><span class="badge ${user.is_admin ? 'bg-danger' : 'bg-success'}">${user.is_admin ? 'Admin' : 'User'}</span></td>
                                <td>${new Date(user.date_added).toLocaleDateString()}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            `;
        }

        async function getAllUser() {
            const formData = new FormData();
            formData.append('action', 'get_users');
            const response = await fetch('api.php', { method: 'POST', body: formData });
            const result = await response.json();
            
            if (result.success) {
                allUsers = result.users;
                displayUsers(allUsers);
            } else {
                Swal.fire('Error', 'Failed to load users', 'error');
            }
        }

        async function addUser(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            formData.append('action', 'register');
            
            const username = formData.get('username').trim();
            const firstname = formData.get('firstname').trim();
            const lastname = formData.get('lastname').trim();
            const password = formData.get('password');
            const confirmPassword = formData.get('confirm_password');

            if (!username || !firstname || !lastname || !password || !confirmPassword) {
                await Swal.fire('Warning', 'Please fill in all fields', 'warning');
                return;
            }
            if (password.length < 8) {
                await Swal.fire('Warning', 'Password must be at least 8 characters', 'warning');
                return;
            }
            if (password !== confirmPassword) {
                await Swal.fire('Warning', 'Passwords do not match', 'warning');
                return;
            }
            
            const response = await fetch('api.php', { method: 'POST', body: formData });
            const result = await response.json();
            
            if (result.success) {
                await Swal.fire('Success', 'User added successfully', 'success');
                closeModal();
                e.target.reset();
                getAllUser();
            } else {
                await Swal.fire('Error', result.message, 'error');
            }
}
        
    </script>
</body>
</html>