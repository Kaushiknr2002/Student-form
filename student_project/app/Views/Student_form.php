<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Marks Form</title>

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #e0f7fa, #f1f8e9);
      color: #333;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      min-height: 100vh;
      padding: 40px 0;
    }

    h2 {
      margin-bottom: 25px;
      color: #00695c;
      text-transform: uppercase;
      letter-spacing: 1.5px;
    }

    form {
      background: #fff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
      max-width: 400px;
      width: 100%;
      margin-bottom: 40px;
    }

    form h3 {
      color: #00796b;
      border-bottom: 2px solid #80cbc4;
      padding-bottom: 8px;
      margin-bottom: 20px;
    }

    label {
      font-weight: 600;
      color: #333;
      display: block;
      margin-bottom: 6px;
    }

    input[type="text"],
    input[type="number"],
    select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      margin-bottom: 15px;
      font-size: 14px;
      transition: all 0.3s ease;
    }

    input[type="text"]:focus,
    input[type="number"]:focus,
    select:focus {
      border-color: #26a69a;
      outline: none;
      box-shadow: 0 0 5px rgba(38, 166, 154, 0.3);
    }

    input[type="submit"] {
      display: block;
      width: 100%;
      background: #26a69a;
      color: white;
      padding: 12px;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    input[type="submit"]:hover {
      background: #00796b;
      transform: scale(1.02);
    }

    #studentDetails {
      border-collapse: collapse;
      width: 90%;
      max-width: 900px;
      margin-top: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      border-radius: 8px;
      overflow: hidden;
    }

    #studentDetails th {
      background-color: #00796b;
      color: white;
      padding: 12px;
      text-transform: uppercase;
      font-size: 14px;
      letter-spacing: 1px;
    }

    #studentDetails td {
      padding: 10px;
      text-align: center;
      background: #fafafa;
      border-bottom: 1px solid #ddd;
      font-size: 14px;
    }

    #studentDetails tr:nth-child(even) td {
      background-color: #f1f8f7;
    }

    #studentDetails tr:hover td {
      background-color: #e0f2f1;
    }

    .btn {
      background: #26a69a;
      color: #fff;
      border: none;
      padding: 6px 12px;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
      text-decoration: none;
      display: inline-block;
      margin: 2px;
    }

    .btn:hover {
      background: #004d40;
    }

    .btn-delete {
      background: #e53935;
    }

    .btn-delete:hover {
      background: #b71c1c;
    }

    .alert {
      padding: 12px;
      border-radius: 6px;
      margin-bottom: 20px;
      width: 90%;
      max-width: 900px;
      text-align: center;
    }

    .alert-success {
      background: #c8e6c9;
      color: #2e7d32;
      border: 1px solid #a5d6a7;
    }

    .alert-error {
      background: #ffcdd2;
      color: #c62828;
      border: 1px solid #ef9a9a;
    }
  </style>
</head>

<body>

  <h2>Student Marks Form</h2>

  
  <?php if (session()->has('success')): ?>
    <div class="alert alert-success">
      <?= session('success') ?>
    </div>
  <?php endif; ?>

  <?php if (session()->has('error')): ?>
    <div class="alert alert-error">
      <?= session('error') ?>
    </div>
  <?php endif; ?>

  <form action="<?= site_url('studentmarks/add') ?>" method="POST">
    <h3>Enter Student Details</h3>

    
    <label for="username">Username:</label>
    <input type="text" name="username" id="username" placeholder="Enter student name" required>

    <label for="rollno">Roll No:</label>
    <input type="number" name="rollno" id="rollno" placeholder="Enter roll number" required>

    <label for="Department">Department:</label>
    <input type="text" name="Department" id="Department" placeholder="Enter Department name" required>

    <h3>Enter Marks</h3>

    <label for="tamil">Tamil:</label>
    <input type="number" name="tamil" id="tamil" min="0" max="100" required>

    <label for="english">English:</label>
    <input type="number" name="english" id="english" min="0" max="100" required>

    <label for="maths">Maths:</label>
    <input type="number" name="maths" id="maths" min="0" max="100" required>

    <input type="submit" name="add" value="Submit Marks">
  </form>

  <table id="studentDetails" border="1">
    <thead>
      <tr>
        <th>Student Name</th>
        <th>Roll No</th>
        <th>Department</th>
        <th>Tamil</th>
        <th>English</th>
        <th>Maths</th>
        <th>Total</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($student_marks) && is_array($student_marks)): ?>
        <?php foreach ($student_marks as $row): ?>
          <tr>
            <td><?= esc($row['name'] ?? 'N/A') ?></td>
            <td><?= esc($row['rollno'] ?? 'N/A') ?></td>
            <td><?= esc($row['Department'] ?? 'N/A') ?></td>
            <td><?= esc($row['tamil'] ?? '0') ?></td>
            <td><?= esc($row['english'] ?? '0') ?></td>
            <td><?= esc($row['maths'] ?? '0') ?></td>
            <td><?= esc(($row['tamil'] ?? 0) + ($row['english'] ?? 0) + ($row['maths'] ?? 0)) ?></td>
            <td>
              <a href="<?= site_url('studentmarks/edit/'.($row['id'] ?? '')) ?>" class="btn">Edit</a>
              <a href="<?= site_url('studentmarks/delete/'.($row['id'] ?? '')) ?>" 
                 onclick="return confirm('Are you sure you want to delete this record?')"
                 class="btn btn-delete">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="8" style="text-align: center;">No records found</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>

</body>
</html>