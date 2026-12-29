<?php

namespace App\Repositories;

use App\Models\Industry;
use Illuminate\Database\Eloquent\Collection;

class IndustryRepository
{
    public function all(): Collection
    {
        return Industry::withCount('clients')->latest('id')->get();
    }

    public function active(): Collection
    {
        return Industry::where('status', 'active')->orderBy('name')->get();
    }

    public function findByName(string $name): ?Industry
    {
        return Industry::whereRaw('LOWER(name) = LOWER(?)', [trim($name)])->first();
    }

    public function create(array $data): Industry
    {
        return Industry::create($data);
    }

    public function update(Industry $industry, array $data): Industry
    {
        $industry->update($data);
        return $industry;
    }

    public function delete(Industry $industry): ?bool
    {
        return $industry->delete();
    }
}
