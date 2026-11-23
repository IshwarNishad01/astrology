<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     * Rendered with static astrology consultation bookings data.
     */
    public function index()
    {
        return view('admin.registration.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('admin.registration.show', compact('id'));
    }
}
