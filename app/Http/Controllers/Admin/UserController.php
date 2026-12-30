<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\UserRepositoryInterface;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $users;

    public function __construct(UserRepositoryInterface $users)
    {
        $this->users = $users;
    }

    public function index()
    {
        $users = $this->users->getUsers(UserStatus::ACTIVE);

        return view('dashboards.admin.users')->with('users', $users);
    }

    public function recyclebin()
    {
        $users = $this->users->getUsers(UserStatus::RECYCLED);

        return view('dashboards.admin.usersrecyclebin')->with('users', $users);
    }

    public function editRole($id)
    {
        $user = $this->users->getUserById($id);

        return view('dashboards.admin.edituserrole')->with('userroles', $user);
    }

    public function updaterole(Request $request, $id)
    {
        $this->users->updateRole($id, $request->input('role'));

        return redirect()->back()->with('status', 'Role is Updated');
    }

    public function deleteuser(Request $request, $id)
    {
        $this->users->moveToRecycleBin($id);

        return redirect()->back()->with('status', 'User Moved to Recycle Bin');
    }

    public function restore(Request $request, $id)
    {
        $this->users->restore($id);

        return redirect()->back()->with('status', 'User Restored Succesfully');
    }

    public function confirmdelete(Request $request, $id)
    {
        $this->users->delete($id);

        return redirect()->back()->with('status', 'User Permanently Deleted  Successfully !!');
    }
}
