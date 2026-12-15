<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TaskController extends Controller
{
    private function authenticatedUser(): User
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            abort(401);
        }

        return $user;
    }

    public function index(Request $request): View
    {
        $query = $this->authenticatedUser()
            ->tasks();

        // Пошук за назвою або описом.
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Фільтрація за статусом.
        if ($request->input('status') === 'active') {
            $query->where('is_completed', false);
        } elseif ($request->input('status') === 'completed') {
            $query->where('is_completed', true);
        }

        // Сортування.
        $sort = $request->input('sort', 'newest');

        switch ($sort) {
            case 'oldest':
                $query->oldest();
                break;

            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;

            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;

            default:
                $sort = 'newest';
                $query->latest();
                break;
        }

        // Пагінація.
        $tasks = $query
            ->paginate(8)
            ->withQueryString();

        return view('tasks.index', compact('tasks', 'sort'));
    }

    public function create(): View
    {
        return view('tasks.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
        ]);

        $this->authenticatedUser()
            ->tasks()
            ->create($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Завдання успішно створено!');
    }

    public function edit(int $task): View
    {
        $task = $this->authenticatedUser()
            ->tasks()
            ->findOrFail($task);

        return view('tasks.edit', compact('task'));
    }

    public function update(
        Request $request,
        int $task
    ): RedirectResponse {
        $task = $this->authenticatedUser()
            ->tasks()
            ->findOrFail($task);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'is_completed' => ['boolean'],
        ]);

        $validated['is_completed'] =
            $request->boolean('is_completed');

        $task->update($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Завдання успішно оновлено!');
    }

    public function destroy(int $task): RedirectResponse
    {
        $task = $this->authenticatedUser()
            ->tasks()
            ->findOrFail($task);

        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Завдання успішно видалено!');
    }
}
