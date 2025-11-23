<?php

namespace App\Http\Controllers;

use App\Models\JobVacancy as Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Imports\JobsImport;
use Maatwebsite\Excel\Facades\Excel;

class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::withCount('applications')->latest()->get();

        if (request()->routeIs('admin.jobs.*')) {
            return view('jobs.index', compact('jobs'));
        }

        return view('jobs.user-index', compact('jobs'));
    }

    public function show(Job $job)
    {
        return view('jobs.show', compact('job'));
    }

    public function create()
    {
        return view('jobs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required',
            'description' => 'required',
            'location'    => 'required',
            'company'     => 'required',
            'logo'        => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'salary'      => 'required',
            'job_type'    => 'required|in:Full-time,Part-time',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        Job::create([
            'title'       => $request->title,
            'description' => $request->description,
            'location'    => $request->location,
            'company'     => $request->company,
            'salary'      => $request->salary,
            'logo'        => $logoPath,
            'job_type'    => $request->job_type,
        ]);

        return redirect()
            ->route('admin.jobs.index')
            ->with('success', 'Lowongan berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $job = Job::findOrFail($id);

        return view('jobs.edit', compact('job'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'title'       => 'required',
            'description' => 'required',
            'location'    => 'required',
            'company'     => 'required',
            'logo'        => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'salary'      => 'required',
            'job_type'    => 'required|in:Full-time,Part-time',
        ]);

        $job = Job::findOrFail($id);

        $updateData = $request->except('logo');

        if ($request->hasFile('logo')) {
            if ($job->logo && Storage::disk('public')->exists($job->logo)) {
                Storage::disk('public')->delete($job->logo);
            }

            $logoPath = $request->file('logo')->store('logos', 'public');
            $updateData['logo'] = $logoPath;
        }

        $job->update($updateData);

        return redirect()
            ->route('admin.jobs.index')
            ->with('success', 'Lowongan berhasil diperbarui');
    }
    public function destroy(string $id)
    {
        $job = Job::findOrFail($id);

        if ($job->logo && Storage::disk('public')->exists($job->logo)) {
            Storage::disk('public')->delete($job->logo);
        }

        $job->delete();

        return redirect()
            ->route('admin.jobs.index')
            ->with('success', 'Lowongan berhasil dihapus');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv',
        ]);

        Excel::import(new JobsImport, $request->file('file'));

        return back()->with('success', 'Data lowongan berhasil diimport!');
    }
}