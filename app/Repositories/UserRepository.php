<?php

namespace App\Repositories;

use App\Contracts\UserRepositoryInterface;
use App\Enums\UserStatus;
use App\User;
use Illuminate\Support\Facades\File;

class UserRepository implements UserRepositoryInterface
{
    public function getUsers($status , $perPage = 10)
    {
        return User::where('status', $status )->paginate($perPage);
    }

     public function getUserById($id)
    {
        return User::findOrFail($id);
    }

    public function update($id, array $attributes, $image = null)
    {
        $user = $this->getUserById($id);
        $user->name = isset($attributes['name']) ? $attributes['name'] : null;
        $user->address1 = isset($attributes['address1']) ? $attributes['address1'] : null;
        $user->address2 = isset($attributes['address2']) ? $attributes['address2'] : null;
        $user->city = isset($attributes['city']) ? $attributes['city'] : null;
        $user->state = isset($attributes['state']) ? $attributes['state'] : null;
        $user->pincode = isset($attributes['pincode']) ? $attributes['pincode'] : null;
        $user->mnumber = isset($attributes['mno']) ? $attributes['mno'] : null;
        $user->alternativemno = isset($attributes['alternativemno']) ? $attributes['alternativemno'] : null;
        $user->country = isset($attributes['country']) ? $attributes['country'] : null;

        if ($image) {
            $destination = 'Uploads/profiles/'.$user->image;
            if (File::exists($destination)) {
                File::delete($destination);
            }

            $filename = time().'.'.$image->getClientOriginalExtension();
            $image->move('Uploads/profiles/', $filename);
            $user->image = $filename;
        }

        $user->save();

        return $user;
    }

    public function updateRole($id, $role)
    {
        $user = $this->getUserById($id);
        $user->role = $role;
        $user->save();

        return $user;
    }

    public function moveToRecycleBin($id)
    {
        $user = $this->getUserById($id);
        $user->status = UserStatus::RECYCLED;
        $user->save();

        return $user;
    }

    public function restore($id)
    {
        $user = $this->getUserById($id);
        $user->status = UserStatus::ACTIVE;
        $user->save();

        return $user;
    }

    public function delete($id)
    {
        $user = $this->getUserById($id);

        return $user->delete();
    }
}
