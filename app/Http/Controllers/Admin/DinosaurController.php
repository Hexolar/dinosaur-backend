<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dinosaur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DinosaurController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', ['dinosaurs' => Dinosaur::orderBy('name')->get()]);
    }

    public function show(Dinosaur $dinosaur)
    {
        return $dinosaur;
    }

    public function create()
    {
        return view('admin.dinosaurs.form', ['dinosaur' => new Dinosaur()]);
    }

    public function store(Request $request)
    {
        Dinosaur::create($this->validatedData($request));

        return redirect()->route('dashboard')->with('status', 'Dinozaurs pievienots.');
    }

    public function edit(Dinosaur $dinosaur)
    {
        return view('admin.dinosaurs.form', ['dinosaur' => $dinosaur]);
    }

    public function update(Request $request, Dinosaur $dinosaur)
    {
        $oldImage = $dinosaur->image;
        $data = $this->validatedData($request);

        $dinosaur->update($data);

        if (isset($data['image']) && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('dashboard')->with('status', 'Izmaiņas saglabātas.');
    }

    public function destroy(Dinosaur $dinosaur)
    {
        if ($dinosaur->image) {
            Storage::disk('public')->delete($dinosaur->image);
        }

        $dinosaur->delete();

        return redirect()->route('dashboard')->with('status', 'Dinozaurs izdzēsts.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'period' => ['required', Rule::in(Dinosaur::PERIODS)],
            'diet' => ['required', Rule::in(Dinosaur::DIETS)],
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('dinosaurs', 'public');
        }

        return $data;
    }
}