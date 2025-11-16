<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Student Marks</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #e0f7fa, #f1f8e9); color: #333; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; min-height: 100vh; padding: 40px 0; }
    h2 { margin-bottom: 25px; color: #00695c; text-transform: uppercase; letter-spacing: 1.5px; }
    form { background: #fff; padding: 30px 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15); max-width: 400px; width: 100%; margin-bottom: 40px; }
    form h3 { color: #00796b; border-bottom: 2px solid #80cbc4; padding-bottom: 8px; margin-bottom: 20px; }
    label { font-weight: 600; color: #333; display: block; margin-bottom: 6px; }
    input[type="text"], input[type="number"], select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; margin-bottom: 15px; font-size: 14px; transition: all 0.3s ease; }
    input[type="text"]:focus, input[type="number"]:focus, select:focus { border-color: #26a69a; outline: none; box-shadow: 0 0 5px rgba(38, 166, 154, 0.3); }
    input[type="submit"] { display: block; width: 100%; background: #26a69a; color: white; padding: 12px; font-size: 16px; border: none; border-radius: 8px; cursor: pointer; transition: all 0.3s ease; margin-bottom: 10px; }
    input[type="submit"]:hover { background: #00796b; transform: scale(1.02); }
    .btn { background: #757575; color: #fff; border: none; padding: 12px 20px; border-radius: 8px; cursor: pointer; transition: 0.3s; text-decoration: none; display: block; text-align: center; }
    .btn:hover { background: #424242; }
    .alert { padding: 12px; border-radius: 6px; margin-bottom: 20px; width: 100%; max-width: 400px; text-align: center; }
    .alert-error { background: #ffcdd2; color: #c62828; border: 1px solid #ef9a9a; }
  </style>
</head>
<body>

  <h2>Edit Student Marks</h2>

  <?php if (session()->has('error')): ?>
    <div class="alert alert-error">
      <?= session('error') ?>
    </div>
  <?php endif; ?>

  <form action="<?= site_url('studentmarks/update/'.($student_mark['id'] ?? '')) ?>" method="POST">
    <h3>Edit Student Details</h3>

    <label for="username">Username:</label>
    <input type="text" name="username" id="username" value="<?= esc($current_student['name'] ?? '') ?>" required>

    <label for="rollno">Roll No:</label>
    <input type="number" name="rollno" id="rollno" value="<?= esc($current_student['rollno'] ?? '') ?>" required>

    <input type="hidden" name="user_id" value="<?= esc($student_mark['user_id'] ?? '') ?>">

    <label for="Department">Department:</label>
    <input type="text" name="Department" id="Department" value="<?= esc($student_mark['Department'] ?? '') ?>" required>

    <h3>Edit Marks</h3>

    <label for="tamil">Tamil:</label>
    <input type="number" name="tamil" id="tamil" value="<?= esc($student_mark['tamil'] ?? '') ?>" min="0" max="100" required>

    <label for="english">English:</label>
    <input type="number" name="english" id="english" value="<?= esc($student_mark['english'] ?? '') ?>" min="0" max="100" required>

    <label for="maths">Maths:</label>
    <input type="number" name="maths" id="maths" value="<?= esc($student_mark['maths'] ?? '') ?>" min="0" max="100" required>

    <input type="submit" value="Update Marks">
    <a href="<?= site_url('studentmarks') ?>" class="btn">Cancel</a>
  </form>

</body>
</html>