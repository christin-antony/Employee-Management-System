<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    use HasFactory;

    public const GENDERS = ['Male', 'Female', 'Other'];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'department_id',
        'name',
        'email',
        'phone_number',
        'date_of_birth',
        'gender',
        'address',
        'profile_photo',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    /**
     * Get the department that the employee belongs to.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Compute the employee's age in years from date_of_birth.
     */
    public function getAgeAttribute(): int
    {
        return $this->date_of_birth->age;
    }

    /**
     * Get the public URL for the employee's profile photo, if present.
     */
    public function getProfilePhotoUrlAttribute(): ?string
    {
        if (! $this->profile_photo) {
            return null;
        }

        return file_exists(public_path('storage'))
            ? asset('storage/'.$this->profile_photo)
            : route('media.show', ['path' => $this->profile_photo]);
    }

    /**
     * Scope query to filter employees by a case-insensitive search term
     * across name, email, phone number, or department name.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        // Using LOWER(...) LIKE ensures consistent case-insensitive matching on PostgreSQL and SQLite.
        $pattern = '%'.mb_strtolower($term).'%';

        return $query->where(function (Builder $q) use ($pattern): void {
            $q->whereRaw('LOWER(name) LIKE ?', [$pattern])
                ->orWhereRaw('LOWER(email) LIKE ?', [$pattern])
                ->orWhereRaw('LOWER(phone_number) LIKE ?', [$pattern])
                ->orWhereHas('department', function (Builder $deptQuery) use ($pattern): void {
                    $deptQuery->whereRaw('LOWER(name) LIKE ?', [$pattern]);
                });
        });
    }
}
