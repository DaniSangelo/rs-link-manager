<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Http\Requests\StoreLinkRequest;
use App\Http\Requests\UpdateLinkRequest;
use App\Models\User;

class LinkController extends Controller
{

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('links.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLinkRequest $request)
    {
        /** @var User $user */
        $user = auth()->user();
        $user->links()->create($request->validated());
        return to_route('dashboard');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Link $link)
    {
        $this->authorize('update', $link);
        return view('links.edit', compact('link'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLinkRequest $request, Link $link)
    {
        $this->authorize('update', $link);
        $link->fill($request->validated())->save();
        return to_route('dashboard')->with(['message' =>'Link atualizado com sucesso']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Link $link)
    {
        $this->authorize('delete', $link);
        $link->delete();
        return to_route('dashboard')->with(['message' =>'Link removido com sucesso']);
    }

    public function up(Link $link)
    {
        $this->authorize('update', $link);
        $link->moveUp();
        return back();
    }

    public function down(Link $link)
    {
        $this->authorize('update', $link);
        $link->moveDown();
        return back();
    }
}
