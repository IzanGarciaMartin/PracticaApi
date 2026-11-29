<?php

namespace App\Http\Controllers;

use App\Models\Academy;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Models\Student;

class CourseController extends Controller
{
    /**
     * Mostrar todos los cursos.
     */
    public function index()
    {
        $this->authorize('viewAny', Course::class);

        $courses = Course::with('academy')->get();

        return response()->json($courses, 200);
    }

    /**
     * Crear un curso dentro de una academia.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'academy_id' => 'required|integer|exists:academies,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'capacity' => 'required|integer|min:1',
        ]);

        $academy = Academy::findOrFail($validated['academy_id']);

        $this->authorize('create', [Course::class, $academy]);

        // El academy_id se asigna mediante la relación.
        unset($validated['academy_id']);

        $course = $academy->courses()->create($validated);

        return response()->json([
            'message' => 'Course created successfully.',
            'course' => $course,
        ], 201);
    }

    /**
     * Mostrar un curso concreto.
     */
    public function show(Course $course)
    {
        $this->authorize('view', $course);

        $course->load('academy');

        return response()->json($course, 200);
    }

    /**
     * Actualizar un curso.
     */
    public function update(Request $request, Course $course)
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date',
            'capacity' => 'sometimes|required|integer|min:1',
        ]);

        // Comprobamos que las fechas sigan siendo coherentes,
        // incluso cuando solo se modifica una de ellas.
        $startDate = $validated['start_date'] ?? $course->start_date;
        $endDate = $validated['end_date'] ?? $course->end_date;

        if (strtotime($endDate) <= strtotime($startDate)) {
            return response()->json([
                'message' => 'The end date must be after the start date.',
                'errors' => [
                    'end_date' => [
                        'The end date must be after the start date.',
                    ],
                ],
            ], 422);
        }

        $course->update($validated);

        return response()->json([
            'message' => 'Course updated successfully.',
            'course' => $course,
        ], 200);
    }

    /**
     * Eliminar un curso.
     */
    public function destroy(Course $course)
    {
        $this->authorize('delete', $course);

        // Evitamos eliminar matrículas accidentalmente.
        if ($course->students()->exists()) {
            return response()->json([
                'message' => 'This course cannot be deleted because it has enrolled students.',
            ], 409);
        }

        $course->delete();

        return response()->noContent();
    }

    /**
     * Mostrar los cursos de una academia (endpoint público).
     */
    public function academyCourses(Academy $academy)
    {
        $courses = $academy->courses()->get();

        return response()->json($courses, 200);
    }

    /**
     * Mostrar los estudiantes matriculados en un curso.
     */
    public function students(Course $course)
    {
        $this->authorize('viewStudents', $course);

        $students = $course->students()->get();

        return response()->json($students, 200);
    }

    /**
     * Matricular un estudiante en un curso.
     */
    public function enrollStudent(Request $request, Course $course)
    {
        $this->authorize('manageStudents', $course);

        $validated = $request->validate([
            'student_id' => 'required|integer|exists:students,id',
        ]);

        $studentId = $validated['student_id'];

        // Comprobamos si el estudiante ya está matriculado.
        if ($course->students()->where('student_id', $studentId)->exists()) {
            return response()->json([
                'message' => 'This student is already enrolled in this course.',
            ], 409);
        }

        // Comprobamos que el curso no haya alcanzado su capacidad.
        if ($course->students()->count() >= $course->capacity) {
            return response()->json([
                'message' => 'This course has reached its maximum capacity.',
            ], 409);
        }

        // Creamos la matrícula en la tabla intermedia.
        $course->students()->attach($studentId);

        return response()->json([
            'message' => 'Student enrolled successfully.',
            'student_id' => $studentId,
            'course_id' => $course->id,
        ], 201);
    }

    /**
     * Desmatricular un estudiante de un curso.
     */
    public function unenrollStudent(Course $course, Student $student)
    {
        $this->authorize('manageStudents', $course);

        // Comprobamos que el estudiante esté matriculado.
        if (!$course->students()->where('student_id', $student->id)->exists()) {
            return response()->json([
                'message' => 'This student is not enrolled in this course.',
            ], 404);
        }

        // Eliminamos únicamente la matrícula.
        $course->students()->detach($student->id);

        return response()->noContent();
    }
}
