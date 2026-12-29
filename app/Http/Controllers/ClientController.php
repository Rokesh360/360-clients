<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientRequest;
use App\Http\Requests\BulkImportRequest;
use App\Models\Client;
use App\Repositories\CategoryRepository;
use App\Repositories\ClientRepository;
use App\Repositories\IndustryRepository;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ClientController extends Controller
{
    public function __construct(
        private ClientRepository $clients,
        private IndustryRepository $industries,
        private CategoryRepository $categories,
    ) {
    }

    public function index(Request $request)
    {
        $industryId = $request->filled('industry_id') ? (int) $request->industry_id : null;
        $categoryId = $request->filled('category_id') ? (int) $request->category_id : null;
        return view('clients.index', [
            'clients' => $this->clients->filtered($industryId, $categoryId),
            'industries' => $this->industries->active(),
            'categories' => $this->categories->active(),
        ]);
    }

    public function create()
    {
        return view('clients.form', [
            'client' => new Client(),
            'industries' => $this->industries->active(),
            'categories' => $this->categories->active(),
        ]);
    }

    public function store(ClientRequest $request)
    {
        $this->clients->create($this->validatedClientData($request));
        return redirect()->route('clients.index')->with('success', 'Client created successfully.');
    }

    public function edit(Client $client)
    {
        return view('clients.form', [
            'client' => $client,
            'industries' => $this->industries->active(),
            'categories' => $this->categories->active(),
        ]);
    }

    public function update(ClientRequest $request, Client $client)
    {
        $this->clients->update($client, $this->validatedClientData($request));
        return redirect()->route('clients.index')->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client)
    {
        $this->clients->delete($client);
        return back()->with('success', 'Client deleted successfully.');
    }

    public function export(Request $request): StreamedResponse
    {
        $industryId = $request->filled('industry_id') ? (int) $request->industry_id : null;
        $categoryId = $request->filled('category_id') ? (int) $request->category_id : null;
        $clients = $this->clients->filtered($industryId, $categoryId);

        return response()->streamDownload(function () use ($clients) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['S.No.', 'Name', 'Email', 'Phone', 'Company', 'Industry', 'Category', 'Address', 'Notes']);
            foreach ($clients as $index => $client) {
                fputcsv($handle, [$index + 1, $client->name, $client->email, $client->phone, $client->company, $client->industry?->name, $client->category?->name, $client->address, $client->notes]);
            }
            fclose($handle);
        }, 'clients.csv', ['Content-Type' => 'text/csv']);
    }

    public function template(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['name', 'email', 'phone', 'company', 'industry', 'category', 'address', 'notes']);
            fputcsv($handle, ['Example Client', 'client@example.com', '9876543210', 'Example Company', 'Technology', 'Software', 'Address', 'Notes']);
            fclose($handle);
        }, 'clients_import_template.csv', ['Content-Type' => 'text/csv']);
    }

    public function import(BulkImportRequest $request)
    {
        $handle = fopen($request->file('file')->getRealPath(), 'r');
        if ($handle === false) {
            return back()->with('error', 'Unable to read the uploaded file.');
        }

        $header = fgetcsv($handle);
        $header = $header ? array_map(fn ($value) => strtolower(trim((string) $value)), $header) : [];
        $expected = ['name', 'email', 'phone', 'company', 'industry', 'category', 'address', 'notes'];
        if ($header !== $expected) {
            fclose($handle);
            return back()->with('error', 'Invalid template. The CSV header must be: '.implode(',', $expected));
        }

        $created = 0;
        $skipped = 0;
        while (($row = fgetcsv($handle)) !== false) {
            if (count(array_filter($row, fn ($value) => trim((string) $value) !== '')) === 0) {
                continue;
            }

            [$name, $email, $phone, $company, $industryName, $categoryName, $address, $notes] = array_pad($row, 8, null);
            $name = trim((string) $name);
            $industryName = trim((string) $industryName);
            $categoryName = trim((string) $categoryName);
            $industry = $this->industries->findByName($industryName);
            $category = $this->categories->findActiveByName($categoryName);

            if ($name === '' || !$industry || $industry->status !== 'active' || !$category) {
                $skipped++;
                continue;
            }

            $this->clients->create([
                'name' => $name,
                'email' => trim((string) $email) ?: null,
                'phone' => trim((string) $phone) ?: null,
                'company' => trim((string) $company) ?: null,
                'industry_id' => $industry->id,
                'category_id' => $category->id,
                'address' => trim((string) $address) ?: null,
                'notes' => trim((string) $notes) ?: null,
            ]);
            $created++;
        }
        fclose($handle);

        $message = "{$created} client(s) imported. {$skipped} row(s) skipped.";
        return $created > 0 ? back()->with('success', $message) : back()->with('error', $message);
    }

    private function validatedClientData(ClientRequest $request): array
    {
        $data = $request->validated();
        return $data;
    }
}
