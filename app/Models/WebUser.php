<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Notifications\ResetPasswordForWebUserNotification;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use App\Models\Subscription;
use Modules\Category\Entities\Category;



class WebUser extends Authenticatable implements AuthenticatableContract
{
    use HasFactory, Notifiable;
    protected $table = 'web_users';

    protected $fillable = [
        "social_id",
        "name",
        "email",
        "phone",
        "gender",
        "password",
        "remember_token",
        "status",
        "avatar",
        "bg_image",
        'category_ids' => 'array',
        'category_topic_ids' => 'array',
    ];

    protected $casts = [
        "social_id" => "string",
        "name" => "string",
        "email" => "string",
        "phone" => "string",
        "gender" => "string",
        "password" => "string",
        "status" => "boolean",
        "avatar" => "string",
        "bg_image" => "string",
        'category_ids' => 'array',
        'category_topic_ids' => 'array',
    ];

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordForWebUserNotification($token));
    }

    public function subscriptions()
    {
        return $this->hasMany(subscription::class, 'user_id'); // adjust 'user_id' if needed
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'user_id', 'category_id')->withTimestamps();
    }
}
