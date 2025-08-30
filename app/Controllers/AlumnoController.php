<?php
namespace App\Controllers;

use App\Models\AlumnoModel;
use App\Models\CursoModel;
use App\Models\DetalleAlumnoCursoModel;
use CodeIgniter\Controller;

class AlumnoController extends Controller
{
    protected $helpers = ['url','form'];
    protected $alumnoModel;
    protected $cursoModel;
    protected $detalleModel;

    public function __construct()
    {
        $this->alumnoModel = new AlumnoModel();
        $this->cursoModel  = new CursoModel();
        $this->detalleModel= new DetalleAlumnoCursoModel();
    }

    // ------- CRUD Alumnos (básico) -------
    public function index()
    {
        $db = \Config\Database::connect();
        $sql = "SELECT a.*,
                EXISTS(SELECT 1 FROM detalle_alumno_curso d WHERE d.alumno=a.alumno) AS tieneCursos
                FROM alumnos a";
        $alumnos = $db->query($sql)->getResultArray();

        return view('alumnos/index', ['alumnos'=>$alumnos]);
    }

    public function create() { return view('alumnos/create'); }

    public function store()
    {
        $this->alumnoModel->insert([
            'nombre'   => $this->request->getPost('nombre'),
            'apellido' => $this->request->getPost('apellido'),
            'direccion'=> $this->request->getPost('direccion'),
            'movil'    => $this->request->getPost('movil'),
            'email'    => $this->request->getPost('email'),
            'user'     => 'admin',
            'inactivo' => $this->request->getPost('inactivo') ? 1 : 0,
        ]);
        return redirect()->to(site_url('alumnos'));
    }

    public function edit($id)
    {
        $alumno = $this->alumnoModel->find($id);
        if (!$alumno) return redirect()->to(site_url('alumnos'));
        return view('alumnos/edit', ['alumno'=>$alumno]);
    }

    public function update($id)
    {
        $this->alumnoModel->update($id, [
            'nombre'   => $this->request->getPost('nombre'),
            'apellido' => $this->request->getPost('apellido'),
            'direccion'=> $this->request->getPost('direccion'),
            'movil'    => $this->request->getPost('movil'),
            'email'    => $this->request->getPost('email'),
            'inactivo' => $this->request->getPost('inactivo') ? 1 : 0,
        ]);
        return redirect()->to(site_url('alumnos'));
    }

    public function delete($id)
    {
        $this->alumnoModel->delete($id);
        return redirect()->to(site_url('alumnos'));
    }

    // ------- Asignaciones -------
    public function getCursosConEstado($alumnoId)
    {
        $db = \Config\Database::connect();
        $sql = "SELECT c.curso AS id, c.nombre,
                EXISTS(SELECT 1 FROM detalle_alumno_curso d 
                       WHERE d.alumno=? AND d.curso=c.curso) AS asignado
                FROM cursos c ORDER BY c.nombre";
        $data = $db->query($sql, [$alumnoId])->getResultArray();
        return $this->response->setJSON($data);
    }

    public function asignarCursos($alumnoId)
    {
        $payload = $this->request->getJSON(true);
        $cursos = $payload['cursos'] ?? [];

        $this->detalleModel->where('alumno', $alumnoId)->delete();
        foreach ($cursos as $cid) {
            $this->detalleModel->insert(['alumno'=>$alumnoId, 'curso'=>$cid]);
        }
        return $this->response->setJSON(['ok'=>true, 'total'=>count($cursos)]);
    }

    public function verCursos($alumnoId)
    {
        $db = \Config\Database::connect();
        $sql = "SELECT c.curso, c.nombre, c.profesor, d.fecha_asignacion
                FROM detalle_alumno_curso d 
                JOIN cursos c ON c.curso = d.curso
                WHERE d.alumno = ?
                ORDER BY c.nombre";
        $asignados = $db->query($sql, [$alumnoId])->getResultArray();
        return $this->response->setJSON($asignados);
    }
}
