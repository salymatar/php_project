<?php
$students = [
    ['stdNo' => '20003', 'stdName' => 'Ahmed Ali',       'stdEmail' => 'ahmed@gmail.com',   'stdGAP' => 88.7],
    ['stdNo' => '30304', 'stdName' => 'Mona Khalid',     'stdEmail' => 'mona@gmail.com',    'stdGAP' => 78.5],
    ['stdNo' => '10002', 'stdName' => 'Bilal Hmaza',     'stdEmail' => 'bilal@gmail.com',   'stdGAP' => 98.7],
    ['stdNo' => '10005', 'stdName' => 'Said Ali',        'stdEmail' => 'said@gmail.com',    'stdGAP' => 98.7],
    ['stdNo' => '10007', 'stdName' => 'Mohammed ahmed',  'stdEmail' => 'mohamed@gmail.com', 'stdGAP' => 98.7],
];
$totalStudents = count($students);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Students Table</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <h2 class="text-center mb-4">Students Information</h2>

    <div class="card shadow-sm">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped table-hover align-middle text-center mb-0">
            <thead class="table-primary">
              <tr>
                <th>Student No</th>
                <th>Name</th>
                <th>Email</th>
                <th>GPA</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($students as $student): ?>
              <tr>
                <td><?= htmlspecialchars($student['stdNo']) ?></td>
                <td><?= htmlspecialchars($student['stdName']) ?></td>
                <td><?= htmlspecialchars($student['stdEmail']) ?></td>
                <td><?= number_format((float)$student['stdGAP'], 1) ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="alert alert-info text-center mt-3">
      Total Students: <strong><?= $totalStudents ?></strong>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>