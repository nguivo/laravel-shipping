<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display the specified user
     * @param int $id
     *
     * @return View
     * */

    public function show($id)
    {
        // For demonstration, we create a mock user array
        $user = [
            'id' => $id,
            'name' => 'User '.$id,
            'email' => 'user'.$id.'@example.com'
        ];

        return view('user.show', compact('user'));
    }
}
