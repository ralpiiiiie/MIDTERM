<?

namespace App\Services;

use App\Repositories\StudentRepository;

class StudentService
{
    protected $studentRepo;

    public function __construct(StudentRepository $studentRepo)
    {
        $this->studentRepo = $studentRepo;
    }

    public function getAllStudents($filters)
    {
        return $this->studentRepo->getAll($filters);
    }

    public function getStudent($id)
    {
        return $this->studentRepo->findById($id);
    }

    public function createStudent($data)
    {
        return $this->studentRepo->create($data);
    }

    public function updateStudent($id, $data)
    {
        return $this->studentRepo->update($id, $data);
    }

    public function deleteStudent($id)
    {
        return $this->studentRepo->delete($id);
    }
}