<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\researche;
use App\Models\specialization;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\VerifyEmailNotification;

class User extends Authenticatable  implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'specialization_id',
        'image_path',

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => 'boolean',
        ];
    }

    public function specialization()
    {
        return $this->belongsTo(specialization::class, 'specialization_id');
    }
    public function researchs()
    {
        return $this->hasMany(researche::class,);
    }
    public function ethics_reviews()
    {
        return $this->hasMany(EthicsReviews::class,);
    }
    public function votes()
    {
        return $this->hasMany(vote::class,);
    }
    public function committeeMembers()
    {
        return $this->hasMany(CommitteeMember::class, 'user_id');
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifyEmailNotification());
    }
    public function committee()
    {
        return $this->hasOneThrough(
            committee::class,
            CommitteeMember::class,
            'user_id',
            'id',
            'id',
            'committee_id'
        );
    }

    public function executiveReviews()
    {
        return $this->hasMany(ExecutiveReview::class, 'executive_id');
    }
}
