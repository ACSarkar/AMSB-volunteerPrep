<?php

namespace App\Models;

use CodeIgniter\Model;

class LibraryModel extends Model
{
    protected $table = 'books';

    protected $allowedFields = ['title', 'author', 'year', 'genre'];

    protected $primaryKey = 'title';


        /**
     * @param false|string $slug
     *
     * @return array|null
     */
    public function getBooks($title = false)
    {
        if ($title === false) {
            return $this->findAll();
        }

        return $this->where(['title' => $title])->first();
    }

}
