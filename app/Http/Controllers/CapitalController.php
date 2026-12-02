<?php

namespace App\Http\Controllers;

use App\Models\Capital;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class CapitalController extends Controller
{

    public function feed(): View
    {
        $user = auth()->user();

        $friendIds = $user->friends()
            ->pluck('users.id');

        $capitals = Capital::with('user')
            ->whereIn('user_id', $friendIds)
            ->orderByDesc('created_at')
            ->get();

        $pageTitle = 'Лента друзей';

        return view('capitals.index', compact(
            'capitals',
            'pageTitle'
        ));
    }

    
    public function users(): View
    {
        $users = User::orderBy('name')->get();

        $friendIds = auth()->check()
            ? auth()->user()->friends()->pluck('users.id')->all()
            : [];

        return view('users.index', compact(
            'users',
            'friendIds'
        ));
    }


    public function userCapitals(User $user): View
    {
        $query = $user->capitals()->with('user');

        if (auth()->check() && auth()->user()->is_admin) {
            $query->withTrashed();
        }

        $capitals = $query->latest()->get();

        return view('capitals.index', compact('capitals', 'user'));
    }

    public function index(): View
    {
        $capitals = Capital::with('user')->latest()->get();

        return view('capitals.index', compact('capitals'));
    }

    public function create(): View
    {
        Gate::authorize('capital.create');

        return view('capitals.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('capital.create');

        $validated = $this->validateCapital($request);

        $validated['photo'] = $this->savePhoto($request);

        $request->user()->capitals()->create($validated);

        return redirect()
            ->route('capitals.index')
            ->with('success', 'Столица добавлена');
    }

    
    public function show(Capital $capital): View
    {
        $capital->load([
            'user',
            'comments.user',
        ]);

        $friendIds = auth()->check()
            ? auth()->user()->friends()->pluck('users.id')->all()
            : [];

        return view('capitals.show', compact(
            'capital',
            'friendIds'
        ));
    }


    public function edit(Capital $capital): View
    {
        Gate::authorize('capital.update', $capital);
        return view('capitals.edit', compact('capital'));
    }

    public function update(Request $request, Capital $capital): RedirectResponse
    {
        Gate::authorize('capital.update', $capital);
        $validated = $this->validateCapital($request, true);

        if ($request->hasFile('photo')) {
            $newPhoto = $this->savePhoto($request);

            if ($capital->photo && Storage::disk('public')->exists($capital->photo)) {
                Storage::disk('public')->delete($capital->photo);
            }

            $validated['photo'] = $newPhoto;
        } else {
            unset($validated['photo']);
        }

        $capital->update($validated);

        return redirect()
            ->route('capitals.index')
            ->with('success', 'Столица обновлена');
    }

    public function destroy(Capital $capital): RedirectResponse
    {
        Gate::authorize('capital.delete', $capital);

        $capital->delete();

        return back()->with('success', 'Столица удалена');
    }
    public function restore($id): RedirectResponse
    {
        $capital = Capital::onlyTrashed()->findOrFail($id);

        Gate::authorize('capital.restore');

        $capital->restore();

        return back()->with('success', 'Столица восстановлена');
    }

    public function forceDestroy($id): RedirectResponse
    {
        $capital = Capital::onlyTrashed()->findOrFail($id);

        Gate::authorize('capital.forceDelete');

        $photo = $capital->photo;

        $capital->forceDelete();

        if ($photo && Storage::disk('public')->exists($photo)) {
            Storage::disk('public')->delete($photo);
        }

        return back()->with('success', 'Столица удалена навсегда');
    }


    private function validateCapital(Request $request, bool $updating = false): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'short_info' => ['required', 'string', 'max:1000'],
            'detailed_info' => ['required', 'string'],
            'photo' => $updating
                ? ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120']
                : ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);
    }

    private function savePhoto(Request $request): ?string
    {
        if (!$request->hasFile('photo')) {
            return null;
        }

        $file = $request->file('photo');

        Storage::disk('public')->makeDirectory('capitals');

        $filename = Str::uuid() . '.jpg';
        $relativePath = 'capitals/' . $filename;
        $absolutePath = storage_path('app/public/' . $relativePath);

        Image::decode($file)
            ->cover(600, 250)
            ->save($absolutePath, quality: 100);

        return $relativePath;
    }
}