<?php
class Person
{
    protected $name;
    protected $address;
    protected $email;
    protected $contact;

    // Initialize Person details
    public function __construct($name, $address, $email, $contact)
    {
        $this->name = $name;
        $this->address = $address;
        $this->email = $email;
        $this->contact = $contact;
    }

    // Display Person details
    public function displayPerson()
    {
        echo "<p><b>Name:</b> {$this->name}</p>";
        echo "<p><b>Address:</b> {$this->address}</p>";
        echo "<p><b>Email:</b> {$this->email}</p>";
        echo "<p><b>Contact:</b> {$this->contact}</p>";
    }
}

class Student extends Person
{
    protected $registrationNo;
    protected $faculty;
    protected $semester;
    protected $marks;

    // Initialize Student details
    public function __construct(
        $name,
        $address,
        $email,
        $contact,
        $registrationNo,
        $faculty,
        $semester,
        $marks
    ) {
        // Reuse parent constructor
        parent::__construct(
            $name,
            $address,
            $email,
            $contact
        );

        $this->registrationNo = $registrationNo;
        $this->faculty = $faculty;
        $this->semester = $semester;
        $this->marks = $marks;
    }

    // Display Student details
    public function displayStudent()
    {
        // Reuse Person method
        $this->displayPerson();

        echo "<p><b>TU Registration No:</b>
              {$this->registrationNo}</p>";

        echo "<p><b>Faculty/Program:</b>
              {$this->faculty}</p>";

        echo "<p><b>Semester:</b>
              {$this->semester}</p>";

        echo "<p><b>Marks:</b>
              {$this->marks}</p>";
    }
}


class GraduateStudent extends Student
{
    private $projectTitle;
    private $supervisor;

    // Initialize Graduate Student details
    public function __construct(
        $name,
        $address,
        $email,
        $contact,
        $registrationNo,
        $faculty,
        $semester,
        $marks,
        $projectTitle,
        $supervisor
    ) {
        // Reuse Student constructor
        parent::__construct(
            $name,
            $address,
            $email,
            $contact,
            $registrationNo,
            $faculty,
            $semester,
            $marks
        );

        $this->projectTitle = $projectTitle;
        $this->supervisor = $supervisor;
    }

    // Display complete Graduate Student information
    public function displayGraduateStudent()
    {
        // Reuse Student method
        $this->displayStudent();

        echo "<p><b>Project Title:</b>
              {$this->projectTitle}</p>";

        echo "<p><b>Supervisor:</b>
              {$this->supervisor}</p>";
    }
}


$student = new Student(
    "Ram Sharma",
    "Kathmandu, Nepal",
    "ram@gmail.com",
    "9800000000",
    "TU-12345",
    "BCA",
    "4th",
    "78%"
);

$graduate = new GraduateStudent(
    "Sita Karki",
    "Lalitpur, Nepal",
    "sita@gmail.com",
    "9811111111",
    "TU-67890",
    "BCA",
    "8th",
    "82%",
    "Online Personal Event Registration System",
    "Mr. Bishun Khadka"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>TU Student Information Management System</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 30px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 25px;
            margin: 25px 0;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        }

        .card h2 {
            color: #0066cc;
            border-bottom: 2px solid #0066cc;
            padding-bottom: 10px;
        }

        p {
            line-height: 1.6;
        }

        .inheritance {
            background: #e8f4ff;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .inheritance b {
            color: #0066cc;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>
        Tribhuvan University
        <br>
        Student Information Management System
    </h1>

    <!-- Student Information -->
    <div class="card">

        <h2>Student Information</h2>

        <?php
            $student->displayStudent();
        ?>

    </div>


    <!-- Graduate Student Information -->
    <div class="card">

        <h2>Graduate Student Information</h2>

        <?php
            $graduate->displayGraduateStudent();
        ?>

    </div>


    <!-- Inheritance Demonstration -->
    <div class="inheritance">

        <h2>Inheritance Demonstration</h2>

        <p>
            <b>Person</b> is the base class.
        </p>

        <p>
            <b>Student</b> extends Person and
            reuses its properties and methods.
        </p>

        <p>
            <b>GraduateStudent</b> extends Student
            and further adds project title and supervisor.
        </p>

        <p>
            Therefore, the inheritance hierarchy is:
        </p>

        <p>
            <b>Person → Student → GraduateStudent</b>
        </p>

    </div>

</div>

</body>
</html>
