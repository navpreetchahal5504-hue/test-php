<?php
$students = [
    [
        'name' => 'Amina Khan',
        'score' => 86,
        'subject' => 'Mathematics',
    ],
    [
        'name' => 'Marcus Lee',
        'score' => 47,
        'subject' => 'English Literature',
    ],
    [
        'name' => 'Priya Sharma',
        'score' => 92,
        'subject' => 'Biology',
    ],
    [
        'name' => 'Noah Patel',
        'score' => 58,
        'subject' => 'Computer Science',
    ],
];

function getGradeStatus($score)
{
    if ($score >= 50) {
        return '<span class="pass">PASS</span>';
    }

    return '<span class="fail">FAIL</span>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Report Card</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f9;
        }
        .report-card {
            background: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 12px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .report-card h2 {
            margin: 0 0 8px;
            font-size: 1.2rem;
        }
        .report-card p {
            margin: 4px 0;
        }
        .pass {
            color: #0a7d1a;
            font-weight: bold;
        }
        .fail {
            color: #d13232;
            font-weight: bold;
        }
        footer {
            margin-top: 24px;
            padding-top: 12px;
            border-top: 1px solid #ccc;
            color: #333;
        }
    </style>
</head>
<body>
    <h1>Student Report Card</h1>

    <?php foreach ($students as $student): ?>
        <div class="report-card">
            <h2><?php echo htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <p><strong>Subject:</strong> <?php echo htmlspecialchars($student['subject'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Score:</strong> <?php echo (int) $student['score']; ?></p>
            <p><strong>Status:</strong> <?php echo getGradeStatus($student['score']); ?></p>
        </div>
    <?php endforeach; ?>

    <footer>
        <p>Total Students Evaluated: <?php echo count($students); ?></p>
        <p>Report generated at: <?php echo date('Y-m-d H:i:s'); ?></p>
    </footer>
</body>
</html>
