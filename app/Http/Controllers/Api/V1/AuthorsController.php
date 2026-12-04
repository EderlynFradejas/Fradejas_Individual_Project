<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\UserResource;
use Illuminate\Http\Request;

class AuthorsController extends APIController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if ($this->include('employee')) {
            return UserResource::collection(User::has('employee')->with('employee')->paginate());
        }

        return UserResource::collection(User::has('employee')->paginate());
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
    public function show(User $author)
    {
        if ($this->include('employee')) {
            return new UserResource(User::with('employee')->findOrFail($author->id));
        }

        return new UserResource(User::findOrFail($author->id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
