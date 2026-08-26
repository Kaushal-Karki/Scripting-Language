<?php

class Student
{
    // Private properties
    private $name;
    private $rollNo;
    private $marks;

    // Protected property
    protected $course = "BCA";

    // Public property
    public $college = "Tribhuvan University";

    // Constructor
    public function __construct($name, $rollNo, $marks)
    {
        $this->name = $name;
        $this->rollNo = $rollNo;
        $this->marks = $marks;

        echo "<h3>Student object created successfully.</h3>";
    }

    // Setter methods
    public function setName($name)
    {
        $this->name = $name;
    }

    public function setMarks($marks)
    {
        $this->marks = $marks;
    }

    // Getter methods
    public function getName()
    {
        return $this->name;
    }

    public function getRollNo()
    {
        return $this->rollNo;
    }

    public function getMarks()
    {
        return $this->marks;
    }

    // Method to calculate grade
    public function calculateGrade()
    {
        if ($this->marks >= 80)
            return "A";
        elseif ($this->marks >= 70)
            return "B";
        elseif ($this->marks >= 60)
            return "C";
        elseif ($this->marks >= 50)
            return "D";
        else
            return "F";
    }

    // Method to display student details
    public function displayStudent()
    {
        echo "<h2>Student Details</h2>";
        echo "Name: " . $this->getName() . "<br>";
        echo "Roll No: " . $this->getRollNo() . "<br>";
        echo "Course: " . $this->course . "<br>";
        echo "College: " . $this->college . "<br>";
        echo "Marks: " . $this->getMarks() . "<br>";
        echo "Grade: " . $this->calculateGrade() . "<br>";
    }

    // Destructor
    public function __destruct()
    {
        echo "<p>Student object destroyed.</p>";
    }
}

// Creating objects
$student1 = new Student("Ram", 101, 85);
$student2 = new Student("Sita", 102, 72);

// Display details
$student1->displayStudent();

echo "<hr>";

$student2->displayStudent();

?>