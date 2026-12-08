<?php

namespace App\Services;

use App\Models\Collage\Student;

final readonly class StudentService
{
    public function createStudent(array $data): Student
    {
        $student = Student::create($data);
        return $student;
    }
}
