<?php
// students.jsonの内容を読み込んで表示する
$jsonPath = __DIR__ . '/data/s001/students.json';
$json = file_get_contents($jsonPath);
$data = json_decode($json, true);
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>生徒一覧</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #f0f0f0;
        }
    </style>
</head>

<body>
    <h1>生徒一覧</h1>
    <?php foreach ($data as $class): ?>
        <h2><?php echo htmlspecialchars($class['grade']) . '年' . htmlspecialchars($class['class_id']) . '組'; ?></h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>姓</th>
                    <th>名</th>
                    <th>姓(カナ)</th>
                    <th>名(カナ)</th>
                    <th>性別</th>
                    <th>誕生日</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($class['students'] as $student): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                        <td><?php echo htmlspecialchars($student['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($student['first_name']); ?></td>
                        <td><?php echo htmlspecialchars($student['last_name_kana']); ?></td>
                        <td><?php echo htmlspecialchars($student['first_name_kana']); ?></td>
                        <td><?php echo htmlspecialchars($student['gender']); ?></td>
                        <td><?php echo htmlspecialchars($student['birth_date']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endforeach; ?>
</body>

</html>