<?php

namespace Modules\SubscriptionPlan\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'price',
        'duration_days',
        'description',
        'digest_frequency',
        'max_news_per_digest',
        'allow_social_sharing',
        'auto_renewal',
        'plan_type', // added here
    ];

    protected static function newFactory()
    {
        return \Modules\SubscriptionPlan\Database\factories\SubscriptionPlanFactory::new();
    }
}
