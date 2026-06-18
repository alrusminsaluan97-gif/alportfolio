<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Project extends Model
{
    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM portfolio_projects ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }
}
