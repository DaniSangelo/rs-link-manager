<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    /** @use HasFactory<\Database\Factories\LinkFactory> */
    use HasFactory;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function moveUp()
    {
        $this->move(-1);
    }

    public function moveDown()
    {
        $this->move(1);
    }

    private function move($to)
    {
        $currentSort = $this->sort;
        $newSort = $currentSort + $to;
        $swapWith = $this->user->links()->where('sort', $newSort)->first();
        $this->fill(['sort' => $newSort])->save();
        $swapWith->fill(['sort' => $currentSort])->save();
    }
}
