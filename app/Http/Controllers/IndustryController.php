<?php

namespace App\Http\Controllers;

use App\Http\Requests\BulkImportRequest;
use App\Http\Requests\IndustryRequest;
use App\Models\Industry;
use App\Repositories\IndustryRepository;
use Symfony\Component\HttpFoundation\StreamedResponse;

class IndustryController extends Controller
{
    public function __construct(private IndustryRepository $industries)
    {
    }

    public function index()
    {
        return view('industries.index', ['industries' => $this->industries->all()]);
    }

    public function create()
    {
        return view('industries.form', ['industry' => new Industry()]);
    }

    public function store(IndustryRequest $request)
    {
        $this->industries->create($request->validated());
        return redirect()->route('industries.index')->with('success', 'Industry created successfully.');
    }

    public function edit(Industry $industry)
    {
        return view('industries.form', compact('industry'));
    }

    public function update(IndustryRequest $request, Industry $industry)
    {
        $this->industries->update($industry, $request->validated());
        return redirect()->route('industries.index')->with('success', 'Industry updated successfully.');
    }

    public function destroy(Industry $industry)
    {
        if ($industry->clients()->exists()) {
            return back()->with('error', 'Industry cannot be deleted because clients are assigned to it.');
        }
        $this->industries->delete($industry);
        return back()->with('success', 'Industry deleted successfully.');
    }

    public function template(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['name', 'status']);
            fputcsv($handle, ['Technology', 'active']);
            fclose($handle);
        }, 'industries_import_template.csv', ['Content-Type' => 'text/csv']);
    }

    public function import(BulkImportRequest $request)
    {
        $handle = fopen($request->file('file')->getRealPath(), 'r');
        if ($handle === false) {
            return back()->with('error', 'Unable to read the uploaded file.');
        }

        $header = fgetcsv($handle);
        $header = $header ? array_map(fn ($value) => strtolower(trim((string) $value)), $header) : [];
        if ($header !== ['name', 'status']) {
            fclose($handle);
            return back()->with('error', 'Invalid template. The CSV header must be: name,status');
        }

        $created = 0;
        $skipped = 0;
        while (($row = fgetcsv($handle)) !== false) {
            if (count(array_filter($row, fn ($value) => trim((string) $value) !== '')) === 0) {
                continue;
            }
            [$name, $status] = array_pad($row, 2, null);
            $name = trim((string) $name);
            $status = strtolower(trim((string) $status));
            if ($name === '' || !in_array($status, ['active', 'inactive'], true) || $this->industries->findByName($name)) {
                $skipped++;
                continue;
            }
            $this->industries->create(['name' => $name, 'status' => $status]);
            $created++;
        }
        fclose($handle);

        return back()->with('success', "{$created} industry(ies) imported. {$skipped} row(s) skipped.");
    }
}
