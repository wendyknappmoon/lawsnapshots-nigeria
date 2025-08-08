<?php

namespace Modules\Setting\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubscriptionPlan extends Model
{
    use HasFactory;

    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'price',
        'duration_days',
        'frequency',
        'number_of_news',
        'category_ids',
        'social_sharing',
        'auto_renewal',
        'status',
        'created_by',
        'updated_by',
    ];

    protected static function newFactory()
    {
        return \Modules\Setting\Database\factories\SubscriptionPlanFactory::new();
    }
}
