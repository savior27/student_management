<?php
require_once "includes/header.php";

$msg = "";
// Add Student
if(isset($_POST['add_student'])){
    $name = $_POST['name'];
    if(is_teacher()) {
        $grade = get_assigned_grade();
        $section = get_assigned_section();
    } else {
        $grade = $_POST['grade'];
        $section = $_POST['section'];
    }
    $gender = $_POST['gender'];

    $photo = "";
    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK){
        $photo = time()."_".$_FILES['photo']['name'];
        if(!is_dir("uploads")) mkdir("uploads");
        move_uploaded_file($_FILES['photo']['tmp_name'],"uploads/".$photo);
    }

    $stmt = $conn->prepare("INSERT INTO students(name, grade, section, gender, photo) VALUES(?,?,?,?,?)");
    $stmt->bind_param("sssss", $name, $grade, $section, $gender, $photo);
    if($stmt->execute()){
        $msg = "<p style='color:green'>Student added successfully!</p>";
    } else {
        $msg = "<p style='color:red'>Error adding student.</p>";
    }
}

// Filters
if(is_teacher()) {
    $f_grade = get_assigned_grade();
    $f_section = get_assigned_section();
} else {
    $f_grade = $_GET['f_grade'] ?? '';
    $f_section = $_GET['f_section'] ?? '';
}
$f_search = $_GET['f_search'] ?? '';

$query = "SELECT * FROM students WHERE 1=1";
if($f_grade != "") $query .= " AND grade='$f_grade'";
if($f_section != "") $query .= " AND section='$f_section'";
if($f_search != "") {
    $search_esc = $conn->real_escape_string($f_search);
    $query .= " AND (name LIKE '%$search_esc%' OR id='$search_esc')";
}
$query .= " ORDER BY grade, section, name";

$res = $conn->query($query);
?>

<div class="topbar">
    <h1>Students Management</h1>
</div>

<?= $msg ?>

<div class="grid-cards" style="grid-template-columns: 1fr 2fr;">
    <!-- Add Student Form -->
    <div class="card">
        <h2>Add New Student</h2>
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>
            <div class="form-group">
                <label>Grade</label>
                <?php if(is_teacher()): ?>
                    <input type="text" class="form-control" value="<?= get_assigned_grade() ?>" disabled>
                    <input type="hidden" name="grade" value="<?= get_assigned_grade() ?>">
                <?php else: ?>
                <select name="grade" class="form-control" required>
                    <option value="">Select Grade</option>
                    <option value="9">Grade 9</option>
                    <option value="10">Grade 10</option>
                    <option value="11">Grade 11</option>
                    <option value="12">Grade 12</option>
                </select>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Section</label>
                <?php if(is_teacher()): ?>
                    <input type="text" class="form-control" value="<?= get_assigned_section() ?>" disabled>
                    <input type="hidden" name="section" value="<?= get_assigned_section() ?>">
                <?php else: ?>
                <select name="section" class="form-control" required>
                    <option value="">Select Section</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                    <option value="E">E</option>
                </select>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Photo</label>
                <input type="file" name="photo" class="form-control">
            </div>
            <button type="submit" name="add_student" class="btn btn-primary">Add Student</button>
        </form>
    </div>

    <!-- Student List & Filters -->
    <div class="card">
        <h2>Student List</h2>
        
        <form method="get" class="inline-form mb-20">
            <?php if(is_teacher()): ?>
                <input type="text" class="form-control" value="Grade <?= get_assigned_grade() ?><?= get_assigned_section() ?>" disabled style="width:150px;">
            <?php else: ?>
            <select name="f_grade" class="form-control">
                <option value="">All Grades</option>
                <option value="9" <?= $f_grade=='9'?'selected':'' ?>>Grade 9</option>
                <option value="10" <?= $f_grade=='10'?'selected':'' ?>>Grade 10</option>
                <option value="11" <?= $f_grade=='11'?'selected':'' ?>>Grade 11</option>
                <option value="12" <?= $f_grade=='12'?'selected':'' ?>>Grade 12</option>
            </select>
            <select name="f_section" class="form-control">
                <option value="">All Sections</option>
                <option value="A" <?= $f_section=='A'?'selected':'' ?>>A</option>
                <option value="B" <?= $f_section=='B'?'selected':'' ?>>B</option>
                <option value="C" <?= $f_section=='C'?'selected':'' ?>>C</option>
                <option value="D" <?= $f_section=='D'?'selected':'' ?>>D</option>
                <option value="E" <?= $f_section=='E'?'selected':'' ?>>E</option>
            </select>
            <?php endif; ?>
            <input type="text" name="f_search" placeholder="Search by ID or Name" class="form-control" value="<?= htmlspecialchars($f_search) ?>">
            <button type="submit" class="btn btn-secondary">Filter</button>
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Class</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($res->num_rows > 0): ?>
                        <?php while($row = $res->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td>
                                <?php if($row['photo']): ?>
                                    <img src="uploads/<?= $row['photo'] ?>" style="width:40px;height:40px;border-radius:50%;">
                                <?php else: ?>
                                    <div style="width:40px;height:40px;border-radius:50%;background:#e2e8f0;display:inline-block;"></div>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= $row['gender'] ?></td>
                            <td><?= $row['grade'].$row['section'] ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center;">No students found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once "includes/footer.php"; ?>
