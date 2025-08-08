<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\Benefit
 *
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Benefit newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Benefit newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Benefit query()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Benefit whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Benefit whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Benefit whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Benefit whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 *
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Job[] $jobs
 * @property-read int|null $jobs_count
 */
class Benefit extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    public $table = 'benefits';

    /**
     *
     * @var array
     */
    public $fillable = [
        'name',
    ];

    /**
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
    ];

    /**
     *
     * @return BelongsToMany
     */
    public function jobs(): BelongsToMany
    {
        return $this->belongsToMany(Job::class, 'job_benefit');
    }
}