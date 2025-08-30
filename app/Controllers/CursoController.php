<?php

namespace App\Controllers;

use App\Models\CursoModel;
use CodeIgniter\Controller;

class CursoController extends Controller
{
    protected $cursoModel;
    protected $helpers = ['url', 'form'];

    public function __construct()
    {
        $this->cursoModel = new CursoModel();
    }

    public function index()
    {
        $data = [
            'titulo' => 'Listado de cursos',
            'cursos' => $this->cursoModel->findAll()
        ];
        return view('cursos/index', $data);
    }

    public function create()
    {
        $data = [
            'titulo' => 'Crear curso',
            'curso'  => null,
            'action' => site_url('cursos/store')
        ];
        return view('cursos/form', $data);
    }

    public function store()
    {
        $this->cursoModel->insert([
            'nombre'   => $this->request->getPost('nombre'),
            'profesor' => $this->request->getPost('profesor'),
            'inactivo' => $this->request->getPost('inactivo') ? 1 : 0,
        ]);
        return redirect()->to(site_url('cursos'));
    }

    public function edit($id)
    {
        $curso = $this->cursoModel->find($id);
        if (!$curso) return redirect()->to(site_url('cursos'));

        $data = [
            'titulo' => 'Editar curso',
            'curso'  => $curso,
            'action' => site_url('cursos/update/'.$id)
        ];
        return view('cursos/form', $data);
    }

    public function update($id)
    {
        $this->cursoModel->update($id, [
            'nombre'   => $this->request->getPost('nombre'),
            'profesor' => $this->request->getPost('profesor'),
            'inactivo' => $this->request->getPost('inactivo') ? 1 : 0,
        ]);
        return redirect()->to(site_url('cursos'));
    }

    public function delete($id)
    {
        $this->cursoModel->delete($id);
        return redirect()->to(site_url('cursos'));
    }
}
