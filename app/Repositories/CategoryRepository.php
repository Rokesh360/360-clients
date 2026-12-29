<?php

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

class CategoryRepository
{
    public function all(): Collection
    {
        return Category::withCount('clients')->latest('id')->get();
    }

    public function findActiveByName(string $name): ?Category
    {
        return Category::whereRaw('LOWER(name) = LOWER(?)', [trim($name)])->where('status', 'active')->first();
    }

    public function active(): Collection
    {
        return Category::where('status', 'active')->orderBy('name')->get();
    }

    public function existsByName(string $name, ?int $ignoreId = null): bool
    {
        return Category::where('name', $name)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists();
    }

    public function create(array $data): Category
    {
        return Category::create($data);
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);
        return $category;
    }

    public function delete(Category $category): ?bool
    {
        return $category->delete();
    }
}
