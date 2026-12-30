<?php

namespace App\Contracts;

interface ProductRepositoryInterface
{
    public function getByStatus($status, $perPage = 10);

    public function getById($id);

    public function create(array $attributes, array $files);

    public function update($id, array $attributes, array $files);

    public function moveToRecycleBin($id);

    public function restore($id);

    public function delete($id);
}
