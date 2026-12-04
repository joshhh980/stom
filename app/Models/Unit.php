<?php

namespace App\Models;

use App\Enums\Status;
use App\Traits\HasActiveStatus;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasActiveStatus;

    protected $table = 'unit_list';
    public $timestamps = true;
    const CREATED_AT = 'date_created';
    const UPDATED_AT = 'date_updated';

    protected $fillable = ['name', 'status'];

    protected function casts(): array
    {
        return ['status' => Status::class];
    }
}
