<?php

namespace App\Models;

use Illuminate\Support\Collection;

class Menu
{
    public function __construct(
        public int $id,
        public string $name,
        public string $category,
        public ?string $description,
        public int $price,
        public string $unit,
        public bool $is_best_seller,
        public ?string $image,
    ) {}

    /**
     * Ambil seluruh data menu dari config/menus.php (tanpa database, 100% siap Vercel serverless).
     *
     * @return Collection<int, self>
     */
    public static function all(): Collection
    {
        return collect(config('menus', []))->map(fn (array $item) => new self(
            id: (int) $item['id'],
            name: (string) $item['name'],
            category: (string) $item['category'],
            description: $item['description'] ?? null,
            price: (int) $item['price'],
            unit: (string) ($item['unit'] ?? 'porsi'),
            is_best_seller: (bool) ($item['is_best_seller'] ?? false),
            image: $item['image'] ?? null,
        ));
    }

    public static function count(): int
    {
        return self::all()->count();
    }

    public static function find(int $id): ?self
    {
        return self::all()->firstWhere('id', $id);
    }

    public static function findOrFail(int $id): self
    {
        $menu = self::find($id);

        abort_if($menu === null, 404);

        return $menu;
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            'nusantara'     => 'Masakan Nusantara',
            'non-nusantara' => 'Masakan Non Nusantara',
            'snack'         => 'Snack',
            default         => ucfirst($this->category),
        };
    }
}
