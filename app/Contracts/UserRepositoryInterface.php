<?php

namespace App\Contracts;

interface UserRepositoryInterface
{
    public function getUserById($id);

    public function getUsers($status,$perPage = 10);

    public function update($id, array $attributes, $image = null);

    public function updateRole($id, $role);

    public function moveToRecycleBin($id);

    public function restore($id);

    public function delete($id);
}
