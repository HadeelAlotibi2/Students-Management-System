
<?php
include 'db.php';
$result = $result = $conn->query("SELECT * FROM students ORDER BY id ASC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Students Management</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #26324b;
        }

        .container {
            max-width: 950px;
            margin: 50px auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
        }

        .header h1 {
            color: #3949ab;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .header p {
            color: #7b849b;
            font-size: 16px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(30, 45, 90, 0.08);
            margin-bottom: 25px;
        }

        .card h2 {
            margin-top: 0;
            color: #3949ab;
            font-size: 22px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce1ee;
            border-radius: 8px;
            font-size: 16px;
            outline: none;
        }

        input:focus {
            border-color: #5c6bc0;
            box-shadow: 0 0 0 3px #e8eaf6;
        }

        .add-btn {
            background: #3949ab;
            color: white;
            border: none;
            padding: 13px 25px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
        }

        .add-btn:hover {
            background: #283593;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background: #eef0fb;
            color: #3949ab;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #edf0f6;
        }

        tr:hover td {
            background: #fafbff;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .active {
            background: #e0f5e9;
            color: #218653;
        }

        .inactive {
            background: #fff0d9;
            color: #b7791f;
        }

        .toggle-btn {
            background: #e8eaf6;
            color: #3949ab;
            border: none;
            padding: 9px 15px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .toggle-btn:hover {
            background: #c5cae9;
        }

        .empty {
            text-align: center;
            color: #8992a8;
            padding: 25px;
        }

        .footer {
            text-align: center;
            color: #929bb0;
            font-size: 13px;
            margin-top: 25px;
        }

        @media (max-width: 600px) {
            .container {
                margin: 20px auto;
                padding: 12px;
            }

            .card {
                padding: 20px;
            }

            .header h1 {
                font-size: 26px;
            }

            th, td {
                padding: 10px;
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Students Management</h1>
        <p>Manage students and their status</p>
    </div>

    <div class="card">

        <h2>＋ Add New Student</h2>

        <form action="add.php" method="POST">

            <div class="form-group">
                <label for="name">Student Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter student name"
                    required
                >
            </div>

            <div class="form-group">
                <label for="age">Age</label>
                <input
                    type="number"
                    id="age"
                    name="age"
                    placeholder="Enter student age"
                    min="1"
                    required
                >
            </div>

            <button class="add-btn" type="submit">
                Add Student
            </button>

        </form>

    </div>

    <div class="card">

        <h2>Students List</h2>

        <div class="table-wrapper">

            <table>

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php if ($result && $result->num_rows > 0) { ?>

                    <?php while ($row = $result->fetch_assoc()) { ?>

                        <tr>

                            <td>
                                <?php echo $row['id']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['name']); ?>
                            </td>

                            <td>
                                <?php echo $row['age']; ?>
                            </td>

                            <td>
                               <span class="status">
    <?php echo $row['status']; ?>
</span>
                            </td>

                            <td>
                                <form action="toggle.php" method="POST">

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?php echo $row['id']; ?>"
                                    >

                                    <button
                                        class="toggle-btn"
                                        type="submit"
                                    >
                                        Toggle
                                    </button>

                                </form>
                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="5" class="empty">
                            No students found.
                        </td>
                    </tr>

                <?php } ?>

            </table>

        </div>

    </div>

    <div class="footer">
        Students Management System
    </div>

</div>

</body>
</html>

<?php
$conn->close();
?>
