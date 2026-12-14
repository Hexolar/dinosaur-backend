<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Dinosaur extends Model
{
    public const PERIODS = ['Triass', 'Jura', 'Krīts'];
    public const DIETS = ['Augēdājs', 'Gaļēdājs', 'Visēdājs'];

    protected $fillable = ['name', 'period', 'diet', 'description', 'image'];

    // Pievieno lauku image_url arī API atbildei
    protected $appends = ['image_url'];

    protected function imageUrl(): Attribute
    {
        return Attribute::get(
            fn () => $this->image ? asset('storage/' . $this->image) : null
        );
    }
}