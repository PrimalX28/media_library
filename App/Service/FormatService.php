<?php

namespace App\Service;

use App\Contract\FormatRepositoryInterface;
use App\Repository\FormatRepository;
use Database;

class FormatService
{
    private FormatRepositoryInterface $repo;

    public function __construct(?FormatRepositoryInterface $repo = null)
    {
        if ($repo === null) {
            $db = Database::getConnection();
            $repo = new FormatRepository($db);
        }

        $this->repo = $repo;
    }

    public function format_array($category = null): array
    {
        return $this->groupByCategory(
            $this->repo->getFormatDropDown($category),
            'format'
        );
    }

    public function category_drop_down(): array
    {
        $rows = $this->repo->getCategoryDropDown();

        if (empty($rows)) {
            return ['books', 'movies', 'music'];
        }

        $categories = [];
        foreach ($rows as $row) {
            $value = is_array($row) ? ($row['category'] ?? null) : $row;
            if ($value !== null && $value !== '') {
                $categories[] = (string) $value;
            }
        }

        return $categories ?: ['books', 'movies', 'music'];
    }

    public function genres_array($category = null): array
    {
        return $this->groupByCategory(
            $this->repo->getGenresDropDown($category),
            'genre'
        );
    }

    private function groupByCategory(array $rows, string $valueKey): array
    {
        $grouped = [];

        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }

            $category = $row['category'] ?? 'other';
            $value = $row[$valueKey] ?? null;

            if ($value === null || $value === '') {
                continue;
            }

            $grouped[$category][] = (string) $value;
        }

        return $grouped;
    }
}
