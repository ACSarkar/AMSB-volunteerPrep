<?php

namespace App\Controllers;

use App\Models\LibraryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Books extends BaseController
{
    public function index()
    {
        $model = model(LibraryModel::class);

        $data = [
            'books_list' => $model->getBooks(),
            'title'     => 'Library',
        ];

        return view('templates/header', $data)
            . view('books/index')
            . view('templates/footer');
    }

    public function show(?string $title = null)
    {
        $model = model(LibraryModel::class);

        $data['books'] = $model->getBooks($title);

        if ($data['books'] === null) {
            throw new PageNotFoundException('Cannot find item: ' . $title);
        }

        $data['title'] = $data['books']['title'];

        return view('templates/header', $data)
            . view('books/view')
            . view('templates/footer');
    }

    public function new()
    {
        helper('form');

        return view('templates/header', ['title' => 'Create item'])
            . view('books/create')
            . view('templates/footer');
    }

    public function create() 
    {
        helper('form');

        $data = $this->request->getPost(['title', 'author', 'year', 'genre']);

        if (! $this->validateData($data, [
            'title' => 'required|max_length[500]|min_length[1]',
            'author'  => 'required|max_length[500]|min_length[1]',
            'year' => 'required',
            'genre' => 'required|max_length[500]|min_length[1]'
        ])) {
            return $this->new();
        }

        $post = $this->validator->getValidated();

        $model = model(LibraryModel::class);

        $model->insert([
            'title' => $post['title'],
            'author'  => $post['author'],
            'year'  => $post['year'],
            'genre' => $post['genre'],
        ]);

        /*return view('templates/header', ['title' => 'Add book'])
            . view('books/success')
            . view('templates/footer');*/
        return redirect('books')->with('status', 'Book added.');

    }


        /*public function create()
    {
        $model = model(LibraryModel::class);
        //helper('form');

        //$data = $this->request->getPost(['title', 'author', 'year', 'genre']);

        /*if (! $this->validateData($data, [
            'title' => 'required|max_length[500]|min_length[1]',
            'author'  => 'required|max_length[500]|min_length[1]',
            'year' => 'required',
            'genre' => 'required|max_length[500]|min_length[1]'
        ])) {
            return $this->new();
        }

        $post = $this->validator->getValidated(); */

        /*$model->save([
            'title' => $post['title'],
            'author'  => $post['author'],
            'year'  => $post['year'],
            'genre' => $post['genre'],
        ]);*

        $data = [
            'title' => $this->request->getPost('title'),
            'author' => $this->request->getPost('author'),
            'year' => $this->request->getPost('year'),
            'genre' => $this->request->getPost('genre')
        ];
        $model->save($data);

        //return view('templates/header', ['title' => 'Book added'])
        //    . view('books/success')
        //    . view('templates/footer');
        return redirect('books')->with('status', 'Book added.');
    }*/



    public function edit($title = null) {
        //echo $title;

        //$book = new LibraryModel();
        //$data['title'] = $book->getBooks($title);

        helper('form');

        
        $model = model(LibraryModel::class);

        $data['books'] = $model->getBooks($title);

        if ($data['books'] === null) {
            throw new PageNotFoundException('Cannot find item: ' . $title);
        }

        return view('books/edit', $data);
    }

    public function update($title = null) {
        //helper('form');
        $model = model(LibraryModel::class);

        $data = [
            'title' => $this->request->getPost('title'),
            'author' => $this->request->getPost('author'),
            'year' => $this->request->getPost('year'),
            'genre' => $this->request->getPost('genre')
        ];

        $model->update($title, $data);

        return redirect()->to(base_url('books'))->with('status', 'Book info updated.');
    }

    public function delete($title = null) {
        //helper('form');
        $model = model(LibraryModel::class);

        $model->delete($title);

        return redirect()->back()->with('status', 'Successfully deleted.');
    }
}
