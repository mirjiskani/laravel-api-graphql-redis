<?php

namespace App\Repositories;

use Illuminate\Support\Collection;

class PostRepositoryEloquent implements PostRepository
{
    protected $posts;

    public function __construct()
    {
        // In a real app, inject the Post model here
        $this->posts = collect();
    }

    public function all()
    {
        return $this->posts;
    }

    public function find($id)
    {
        return $this->posts->firstWhere('id', $id);
    }

    public function create(array $data)
    {
        $data['id'] = $this->posts->count() + 1;
        $this->posts->push($data);
        return $data;
    }

    public function update($id, array $data)
    {
        $post = $this->find($id);
        if ($post) {
            $updated = array_merge($post, $data);
            $this->posts = $this->posts->map(function ($item) use ($id, $updated) {
                return $item['id'] == $id ? $updated : $item;
            });
            return $updated;
        }
        return null;
    }

    public function delete($id)
    {
        $this->posts = $this->posts->reject(fn($item) => $item['id'] == $id);
        return true;
    }
}
