<?php

namespace App\Repositories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Collection;

class ClientRepository
{
    public function filtered(?int $industryId = null, ?int $categoryId = null): Collection
    {
        return Client::with(['industry', 'category'])
            ->when($industryId, fn ($query) => $query->where('industry_id', $industryId))
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->latest('id')->get();
    }

    public function create(array $data): Client
    {
        return Client::create($data);
    }

    public function update(Client $client, array $data): Client
    {
        $client->update($data);
        return $client;
    }

    public function delete(Client $client): ?bool
    {
        return $client->delete();
    }
}
