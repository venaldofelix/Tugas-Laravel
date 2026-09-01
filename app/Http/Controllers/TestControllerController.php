<?php

namespace App\Http\Controllers;

use App\Models\TestController;
use Illuminate\Http\Request;

class TestControllerController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(TestController $testController)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TestController $testController)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TestController $testController)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TestController $testController)
    {
        //
    }

    public function index()
    {
        return view('piuw.index');
    }

    public function form()
    {
        return view('piuw.form');
    }

    public function welcome()
    {
        return view('piuw.welcome');
    }

    public function data()
    {
        return view('piuw.data');
    }
}
