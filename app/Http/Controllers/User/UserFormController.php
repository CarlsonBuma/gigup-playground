<?php

namespace App\Http\Controllers\User;

use App\Models\UserForms;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Support\Facades\Auth;

class UserFormController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | List all forms owned by the authenticated user
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $userId = Auth::id();
        $query = UserForms::ownedBy($userId)->active();

        if ($request->has('search')) {
            $query->search($request->search);
        }

        return response()->json($query->orderBy('created_at', 'desc')->get());
    }

    /*
    |--------------------------------------------------------------------------
    | Create a new form
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'schema_json' => 'required|array'
        ]);

        $userId = Auth::id();
        UserForms::create([
            'user_id'     => $userId,
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'schema_json' => $validated['schema_json'],
            'is_public'   => $validated['is_public'] ?? false,
        ]);

        return response()->json([
            'message' => 'Form stored.'
        ], 200);
    }

    /*
    |--------------------------------------------------------------------------
    | Show a single form (owner only)
    |--------------------------------------------------------------------------
    */
    public function show($id)
    {
        $userId = Auth::id();

        try {
            $form = UserForms::ownedBy($userId)
                ->active()
                ->findOrFail($id);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Form does not exist.'
            ], 422);
        }

        return response()->json([
            'schema_json' => $form->schema_json, 
            'name' => $form->name, 
            'description' => $form->description, 
            'message' => 'Form loaded.'
        ], 200);
    }

    /*
    |--------------------------------------------------------------------------
    | Update a form (owner only)
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $userId = Auth::id();
        $form = UserForms::ownedBy($userId)->findOrFail($id);

        $validated = $request->validate([
            'name'        => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'schema_json' => 'sometimes|array',
            'is_public'   => 'boolean',
        ]);

        $form->update($validated);

        return response()->json([
            'message' => 'Form updated.'
        ], 200);
    }

    /*
    |--------------------------------------------------------------------------
    | Archive a form (soft delete)
    |--------------------------------------------------------------------------
    */
    public function archive($id)
    {
        $userId = Auth::id();
        $form = UserForms::ownedBy($userId)->findOrFail($id);

        $form->archive();

        return response()->json(['message' => 'Form archived']);
    }

    /*
    |--------------------------------------------------------------------------
    | Delete a form permanently
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $userId = Auth::id();
        $form = UserForms::ownedBy($userId)->findOrFail($id);

        $form->delete();

        return response()->json(['message' => 'Form deleted']);
    }
}
