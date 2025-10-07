<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;

class BaseRepository
{
    public function __construct(protected string $modelClass) {}

    public function getModel(): string
    {
        return $this->modelClass;
    }

    public function findById(int $id): ?Model
    {
        return $this->getModel()::find($id);
    }

    public function create(array $data): Model
    {
        return $this->getModel()::create($data);
    }
}
