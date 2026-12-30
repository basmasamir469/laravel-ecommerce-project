<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Contracts\UserRepositoryInterface;
use App\Http\Requests\UserProfileUpdateRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\SendEmailRequest;
use App\Notifications\NotificationMessageBuilder;
use App\Models\NewsLetter;
use App\Notifications\Notification;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
    protected $users;
    protected $notification;

    public function __construct(UserRepositoryInterface $users, Notification $notification)
    {
        $this->users = $users;
        $this->notification = $notification;
    }

    public function subscribe(Request $request)
    {
        $NewsLetter = new NewsLetter();
        $NewsLetter->name = $request->input('name');
        $NewsLetter->email = $request->input('email');
        $NewsLetter->save();
        return redirect()->back()->with('status', 'Thanks for Subscribing! We Will mail You Our Latest Updates');
    }
    public function index()
    {
        return view('dashboards.user.index');
    }
    public function open_profile()
    {
        return view('dashboards.user.profile');
    }
    public function update(UserProfileUpdateRequest $request)
    {
        $this->users->update(Auth::user()->id, $request->validated(), $request->file('image'));
        return redirect()->back()->with('successstatus', 'Your Profile Data is Updated Succesfully');
    }
    public function open_orders()
    {
        return view('dashboards.user.orders');
    }
    public function open_transactions()
    {

        return view('dashboards.user.transactions');
    }
    public function updatepassword(UpdatePasswordRequest $request)
    {
        $this->users->update(Auth::user()->id, ['password'=>Hash::make($newpass)]);
        return redirect()->back()->with('successstatus', 'Password is Updated Succesfully');

    }

    public function send_email(SendEmailRequest $request)
    {
        $this->notification->send(
            NotificationMessageBuilder::CONTACT_MESSAGE,
            null,
            'Admin',
            $request->validated());

        return redirect()->back()->with('status', 'Thank you for contacting us, we will reach you as soon as possible');
    }
}
