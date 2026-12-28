<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TrainingController extends Controller
{
    public function index()
    {
        $trainings = Training::query()->latest()->paginate(10);

        return view('admin.trainings.index', compact('trainings'));
    }

    public function create()
    {
        return view('admin.trainings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:Pelatihan,Sertifikasi'],
            'status' => ['required', 'in:Buka,Tutup'],
            'schedule_date' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'quota' => ['nullable', 'integer', 'min:0'],
            'summary' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'poster' => ['nullable', 'image', 'max:2048'],
        ]);

        $slug = $this->generateUniqueSlug($validated['title']);
        $posterPath = null;

        if ($request->hasFile('poster')) {
            // 1. Upload poster baru ke disk supabase
            $posterPath = $request->file('poster')->store('posters', 'supabase');
        }

        Training::create([
            'user_id' => $request->user()?->id,
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'status' => $validated['status'],
            'schedule_date' => $validated['schedule_date'],
            'location' => $validated['location'],
            'quota' => $validated['quota'] ?? 0,
            'poster_path' => $posterPath,
            'summary' => $validated['summary'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('admin.trainings.index')
            ->with('status', 'Jadwal pelatihan berhasil ditambahkan.');
    }

    public function edit(Training $training)
    {
        return view('admin.trainings.edit', compact('training'));
    }

    public function update(Request $request, Training $training)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:Pelatihan,Sertifikasi'],
            'status' => ['required', 'in:Buka,Tutup'],
            'schedule_date' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'quota' => ['nullable', 'integer', 'min:0'],
            'summary' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'poster' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($training->title !== $validated['title']) {
            $training->slug = $this->generateUniqueSlug($validated['title'], $training->id);
        }

        if ($request->hasFile('poster')) {
            // 2a. Hapus poster lama di disk supabase
            if ($training->poster_path) {
                Storage::disk('supabase')->delete($training->poster_path);
            }
            // 2b. Upload poster pengganti ke disk supabase
            $training->poster_path = $request->file('poster')->store('posters', 'supabase');
        }

        $training->update([
            'title' => $validated['title'],
            'slug' => $training->slug,
            'category' => $validated['category'],
            'status' => $validated['status'],
            'schedule_date' => $validated['schedule_date'],
            'location' => $validated['location'],
            'quota' => $validated['quota'] ?? 0,
            'poster_path' => $training->poster_path,
            'summary' => $validated['summary'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('admin.trainings.index')
            ->with('status', 'Jadwal pelatihan berhasil diperbarui.');
    }

    public function destroy(Training $training)
    {
        // 3. Hapus poster saat data pelatihan dihapus
        if ($training->poster_path) {
            Storage::disk('supabase')->delete($training->poster_path);
        }

        $training->delete();

        return redirect()->route('admin.trainings.index')
            ->with('status', 'Jadwal pelatihan dihapus.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'jadwal-pelatihan';
        $slug = $base;
        $counter = 2;

        while (
            Training::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}