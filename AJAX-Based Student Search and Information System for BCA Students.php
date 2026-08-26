<?php
/* =========================
   DATABASE CONNECTION
   ========================= */

$host = "localhost";
$user = "root";
$password = "";
$dbname = "student_db";

$conn = new mysqli($host, $user, $password);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

/* Create Database */
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

/* Create Table */
$sql = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tu_reg_no VARCHAR(30) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    faculty VARCHAR(100) NOT NULL,
    program VARCHAR(100) NOT NULL,
    semester VARCHAR(30) NOT NULL,
    contact VARCHAR(20) NOT NULL
)";

$conn->query($sql);

/* Insert Sample Data */
$sampleData = [
    ["TU001", "Ram Sharma", "Humanities and Social Sciences", "BCA", "4th", "9841234567"],
    ["TU002", "Sita Karki", "Humanities and Social Sciences", "BCA", "4th", "9851234567"],
    ["TU003", "Hari Thapa", "Management", "BBA", "3rd", "9861234567"],
    ["TU004", "Gita Rai", "Science and Technology", "BSc CSIT", "2nd", "9871234567"],
    ["TU005", "Ramesh Gurung", "Humanities and Social Sciences", "BCA", "2nd", "9881234567"]
];

foreach ($sampleData as $student) {

    $stmt = $conn->prepare(
        "INSERT IGNORE INTO students
        (tu_reg_no, name, faculty, program, semester, contact)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssssss",
        $student[0],
        $student[1],
        $student[2],
        $student[3],
        $student[4],
        $student[5]
    );

    $stmt->execute();
    $stmt->close();
}


/* =========================
   AJAX SEARCH
   ========================= */

if (isset($_GET["ajax"])) {

    $regNo = trim($_GET["reg_no"] ?? "");
    $program = trim($_GET["program"] ?? "");

    if ($regNo === "" && $program === "") {

        echo '<div class="error">
                Please enter TU Registration Number
                or select a Program.
              </div>';

        exit;
    }

    /* Search by Registration Number */
    if ($regNo !== "") {

        $stmt = $conn->prepare(
            "SELECT * FROM students
             WHERE tu_reg_no LIKE ?
             LIMIT 1"
        );

        $searchReg = "%" . $regNo . "%";

        $stmt->bind_param("s", $searchReg);
        $stmt->execute();

        $result = $stmt->get_result();

    }

    /* Search by Program */
    else {

        $stmt = $conn->prepare(
            "SELECT * FROM students
             WHERE program = ?
             ORDER BY name"
        );

        $stmt->bind_param("s", $program);
        $stmt->execute();

        $result = $stmt->get_result();
    }


    /* No Record */
    if ($result->num_rows == 0) {

        echo '<div class="error">
                No matching student record found.
              </div>';

        exit;
    }


    /* Display Result */
    while ($row = $result->fetch_assoc()) {

        echo '
        <div class="student-card">

            <h2>Student Information</h2>

            <table>

                <tr>
                    <th>TU Registration No.</th>
                    <td>' .
                    htmlspecialchars($row["tu_reg_no"]) .
                    '</td>
                </tr>

                <tr>
                    <th>Name</th>
                    <td>' .
                    htmlspecialchars($row["name"]) .
                    '</td>
                </tr>

                <tr>
                    <th>Faculty</th>
                    <td>' .
                    htmlspecialchars($row["faculty"]) .
                    '</td>
                </tr>

                <tr>
                    <th>Program</th>
                    <td>' .
                    htmlspecialchars($row["program"]) .
                    '</td>
                </tr>

                <tr>
                    <th>Semester</th>
                    <td>' .
                    htmlspecialchars($row["semester"]) .
                    '</td>
                </tr>

                <tr>
                    <th>Contact Number</th>
                    <td>' .
                    htmlspecialchars($row["contact"]) .
                    '</td>
                </tr>

            </table>

        </div>';
    }

    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>AJAX Student Search System</title>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>


    <style>

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
        }

        header {
            background: #333;
            color: white;
            text-align: center;
            padding: 20px;
        }

        .container {
            width: 90%;
            max-width: 800px;
            margin: 30px auto;
        }

        .search-box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #bbb;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        button {
            margin-top: 20px;
            padding: 12px 25px;
            background: #333;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #555;
        }

        #result {
            margin-top: 25px;
        }

        .student-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #bbb;
        }

        .student-card h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #eee;
            width: 40%;
        }

        .error {
            background: #ffe0e0;
            color: #b00000;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
        }

        .loading {
            background: white;
            padding: 15px;
            text-align: center;
            border-radius: 5px;
        }

    </style>

</head>


<body>

<header>

    <h1>Student Search and Information System</h1>

    <p>Tribhuvan University - BCA Students</p>

</header>


<div class="container">

    <div class="search-box">

        <h2>Search Student</h2>


        <!-- TU Registration Number -->

        <label for="reg_no">
            TU Registration Number
        </label>

        <input
            type="text"
            id="reg_no"
            placeholder="Example: TU001"
        >


        <!-- Program Dropdown -->

        <label for="program">
            Select Faculty / Program
        </label>

        <select id="program">

            <option value="">
                -- Select Program --
            </option>

            <option value="BCA">
                BCA
            </option>

            <option value="BBA">
                BBA
            </option>

            <option value="BSc CSIT">
                BSc CSIT
            </option>

        </select>


        <button id="searchBtn">
            Search Student
        </button>

    </div>


    <!-- AJAX Result -->

    <div id="result"></div>

</div>


<script>

$(document).ready(function () {

    $("#searchBtn").click(function () {

        let regNo = $("#reg_no").val().trim();

        let program = $("#program").val();


        /* Validation */

        if (regNo === "" && program === "") {

            $("#result").html(
                '<div class="error">' +
                'Please enter TU Registration Number ' +
                'or select a Program.' +
                '</div>'
            );

            return;
        }


        /* Loading Message */

        $("#result").html(
            '<div class="loading">' +
            'Searching student information...' +
            '</div>'
        );


        /* AJAX Request */

        $.ajax({

            url: "index.php",

            type: "GET",

            data: {
                ajax: 1,
                reg_no: regNo,
                program: program
            },

            success: function (response) {

                $("#result").html(response);

            },

            error: function () {

                $("#result").html(
                    '<div class="error">' +
                    'Unable to process the request.' +
                    '</div>'
                );

            }

        });

    });


    /* Press Enter to Search */

    $("#reg_no").keypress(function (e) {

        if (e.which === 13) {

            $("#searchBtn").click();

        }

    });

});

</script>

</body>

</html>