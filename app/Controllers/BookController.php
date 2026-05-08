<?php

namespace App\Controllers;

use App\Models\BookModel;

class BookController extends BaseController
{
    public function index()
    {
        $model = new BookModel();
        $data['books'] = $model->findAll();
        return view('books/index', $data);
    }

    public function create()
    {
        return view('books/create');
    }

    public function store()
    {
        $model = new BookModel();
        
        // Memastikan input year dikirim sebagai angka (integer) agar tidak 0000
        $yearInput = $this->request->getPost('year');

        $model->save([
            'title'     => $this->request->getPost('title'),
            'author'    => $this->request->getPost('author'),
            'publisher' => $this->request->getPost('publisher'),
            'year'      => $yearInput ? (int)$yearInput : null,
        ]);

        return redirect()->to('/books');
    }

    public function edit($id)
    {
        $model = new BookModel();
        $data['book'] = $model->find($id);
        return view('books/edit', $data);
    }

    public function update($id)
    {
        $model = new BookModel();
        $yearInput = $this->request->getPost('year');

        $model->update($id, [
            'title'     => $this->request->getPost('title'),
            'author'    => $this->request->getPost('author'),
            'publisher' => $this->request->getPost('publisher'),
            'year'      => $yearInput ? (int)$yearInput : null,
        ]);

        return redirect()->to('/books');
    }

    public function delete($id)
    {
        $model = new BookModel();
        $model->delete($id);
        return redirect()->to('/books');
    }
}