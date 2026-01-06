<?php

use Illuminate\View\Factory;

require_once __DIR__ . '/../models/Student.php';

class StudentController
{
    private PDO $db;
    private Factory $view;
    private Student $student;

    public function __construct(PDO $db, Factory $view)
    {
        $this->db = $db;
        $this->view = $view;

        // ✅ CREATE MODEL INSTANCE
        $this->student = new Student($this->db);
    }

    public function index()
    {
        echo $this->view->make('students.index', [
            'students' => $this->student->all()
        ])->render();
    }

    public function create()
    {
        echo $this->view->make('students.create')->render();
    }

    public function store()
    {
        $this->student->create(
            $_POST['name'] ?? '',
            $_POST['email'] ?? '',
            $_POST['course'] ?? ''
        );

        header("Location: index.php");
        exit;
    }

    public function edit($id)
    {
        echo $this->view->make('students.edit', [
            'student' => $this->student->find($id)
        ])->render();
    }

    public function update($id)
    {
        $this->student->update(
            $id,
            $_POST['name'] ?? '',
            $_POST['email'] ?? '',
            $_POST['course'] ?? ''
        );

        header("Location: index.php");
        exit;
    }

    public function delete($id)
    {
        $this->student->delete($id);

        header("Location: index.php");
        exit;
    }
}
