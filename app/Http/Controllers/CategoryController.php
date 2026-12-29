<?php

namespace App\Http\Controllers;

use App\Http\Requests\BulkImportRequest;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Repositories\CategoryRepository;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CategoryController extends Controller
{
    public function __construct(private CategoryRepository $categories)
    {
    }

    public function index()
    {
        return view('categories.index', [
            'categories' => $this->categories->all(),
        ]);
    }

    public function create()
    {
        return view('categories.form', ['category' => new Category()]);
    }

    public function store(CategoryRequest $request)
    {
        $this->categories->create($request->validated());
        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        return view('categories.form', ['category' => $category]);
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $this->categories->update($category, $request->validated());
        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        if ($category->clients()->exists()) {
            return back()->with('error', 'Category cannot be deleted because clients are assigned to it.');
        }
        $this->categories->delete($category);
        return back()->with('success', 'Category deleted successfully.');
    }

    public function template(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['name', 'status']);
            fputcsv($handle, ['Software', 'active']);
            fclose($handle);
        }, 'categories_import_template.csv', ['Content-Type' => 'text/csv']);
    }

    public function import(BulkImportRequest $request)
    {
        $handle = fopen($request->file('file')->getRealPath(), 'r');
        if ($handle === false) {
            return back()->with('error', 'Unable to read the uploaded file.');
        }

        $header = fgetcsv($handle);
        $header = $header ? array_map(function ($value, $index) {
            $value = trim((string) $value);
            return $index === 0 ? strtolower(ltrim($value, "\xEF\xBB\xBF")) : strtolower($value);
        }, $header, array_keys($header)) : [];
        if ($header !== ['name', 'status']) {
            fclose($handle);
            return back()->with('error', 'Invalid template. The CSV header must be: name,status');
        }

        $created = 0;
        $skipped = 0;
        $skippedReasons = [];
        while (($row = fgetcsv($handle)) !== false) {
            if (count(array_filter($row, fn ($value) => trim((string) $value) !== '')) === 0) {
                continue;
            }
            [$name, $status] = array_pad($row, 2, null);
            $name = trim((string) $name);
            $status = strtolower(trim((string) $status));

            if ($name === '' || !in_array($status, ['active', 'inactive'], true)) {
                $skipped++;
                $skippedReasons['invalid row'] = ($skippedReasons['invalid row'] ?? 0) + 1;
                continue;
            }
            if ($this->categories->existsByName($name)) {
                $skipped++;
                $skippedReasons['duplicate category'] = ($skippedReasons['duplicate category'] ?? 0) + 1;
                continue;
            }

            $this->categories->create(['name' => $name, 'status' => $status]);
            $created++;
        }
        fclose($handle);

        $details = [];
        foreach ($skippedReasons as $reason => $count) {
            $details[] = "{$count} {$reason}";
        }
        $message = "{$created} category(ies) imported. {$skipped} row(s) skipped."
            .($details ? ' '.implode(', ', $details).'.' : '');

        return $created > 0
            ? back()->with('success', $message)
            : back()->with('error', $message);
    }
}
