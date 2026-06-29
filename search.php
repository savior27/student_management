<?php
require_once "includes/header.php";
?>

<div class="topbar">
    <h1>Search Student Result</h1>
</div>

<div class="card" style="max-width: 500px; margin: 0 auto;">
    <form action="result.php" method="get">
        <div class="form-group">
            <label>Grade</label>
            <select name="grade" class="form-control" required>
                <option value="">Select Grade</option>
                <option value="9">Grade 9</option>
                <option value="10">Grade 10</option>
                <option value="11">Grade 11</option>
                <option value="12">Grade 12</option>
            </select>
        </div>
        <div class="form-group">
            <label>Student Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter Student Name" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Search Result</button>
    </form>
</div>

<?php require_once "includes/footer.php"; ?>