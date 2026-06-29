<?php
require_once "includes/header.php";
require_admin(); // Ensure only admins can access

$msg = "";
if(isset($_POST['add_user'])){
    $username = $_POST['username'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    
    $assigned_grade = $_POST['assigned_grade'] ?? null;
    $assigned_section = $_POST['assigned_section'] ?? null;
    if($role === 'admin') {
        $assigned_grade = null;
        $assigned_section = null;
    }

    $stmt = $conn->prepare("INSERT INTO users(username, password, role, name, assigned_grade, assigned_section) VALUES(?,?,?,?,?,?)");
    $stmt->bind_param("ssssss", $username, $password, $role, $name, $assigned_grade, $assigned_section);
    if($stmt->execute()){
        $msg = "<p style='color:green'>User added successfully!</p>";
    } else {
        $msg = "<p style='color:red'>Error adding user. Username might already exist.</p>";
    }
}

if(isset($_GET['delete'])){
    $del_id = (int)$_GET['delete'];
    if($del_id != $_SESSION['user_id']) { // prevent deleting oneself
        $conn->query("DELETE FROM users WHERE id=$del_id");
        $msg = "<p style='color:green'>User deleted.</p>";
    } else {
        $msg = "<p style='color:red'>Cannot delete yourself.</p>";
    }
}

$users = $conn->query("SELECT * FROM users ORDER BY role, name");
?>

<div class="topbar">
    <h1>Users & Roles Management</h1>
</div>

<?= $msg ?>

<div class="grid-cards" style="grid-template-columns: 1fr 2fr;">
    <div class="card">
        <h2>Add New User</h2>
        <form method="post">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Username (Login ID)</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" id="roleSelect" required onchange="toggleTeacherFields()">
                    <option value="admin">Administrator</option>
                    <option value="teacher">Teacher (Class Rep)</option>
                </select>
            </div>
            
            <div id="teacherFields" style="display:none; padding: 15px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 20px; background: rgba(0,0,0,0.1);">
                <p style="margin-top:0; font-size: 0.9rem; color: var(--text-muted);">Assign Class (For Teachers Only)</p>
                <div class="form-group">
                    <label>Grade</label>
                    <select name="assigned_grade" class="form-control" id="assigned_grade">
                        <option value="">Select Grade</option>
                        <option value="9">Grade 9</option>
                        <option value="10">Grade 10</option>
                        <option value="11">Grade 11</option>
                        <option value="12">Grade 12</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Section</label>
                    <select name="assigned_section" class="form-control" id="assigned_section">
                        <option value="">Select Section</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>
                        <option value="E">E</option>
                    </select>
                </div>
            </div>

            <button type="submit" name="add_user" class="btn btn-primary">Add User</button>
        </form>
    </div>

    <div class="card">
        <h2>System Users</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Assigned Class</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($u = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['name'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($u['username']) ?></td>
                        <td>
                            <?php if($u['role'] == 'admin'): ?>
                                <span style="background: var(--primary-color); color: #fff; padding: 2px 8px; border-radius: 12px; font-size: 0.8rem;">Admin</span>
                            <?php else: ?>
                                <span style="background: var(--secondary-color); color: #fff; padding: 2px 8px; border-radius: 12px; font-size: 0.8rem;">Teacher</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= $u['role'] == 'teacher' ? ($u['assigned_grade'].$u['assigned_section']) : 'All (Admin)' ?>
                        </td>
                        <td>
                            <?php if($u['id'] != $_SESSION['user_id']): ?>
                                <a href="users.php?delete=<?= $u['id'] ?>" onclick="return confirm('Delete this user?')" style="color: #ef4444;"><i class="fa-solid fa-trash"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function toggleTeacherFields() {
    var role = document.getElementById('roleSelect').value;
    var fields = document.getElementById('teacherFields');
    var grade = document.getElementById('assigned_grade');
    var section = document.getElementById('assigned_section');
    
    if(role === 'teacher') {
        fields.style.display = 'block';
        grade.required = true;
        section.required = true;
    } else {
        fields.style.display = 'none';
        grade.required = false;
        section.required = false;
    }
}
</script>

<?php require_once "includes/footer.php"; ?>
