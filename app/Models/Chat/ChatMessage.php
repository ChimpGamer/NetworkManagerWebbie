<?php

namespace App\Models\Chat;

use App\Helpers\TimeUtils;
use App\Models\Player\Player;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ChatMessage extends Model
{
    use HasFactory;

    /**
     * The connection name for the model.
     *
     * @var string|null
     */
    protected $connection = 'manager';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'chat';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'uuid',
        'receiver',
        'type',
        'message',
        'server',
        'ip',
        'time',
    ];

    protected function casts(): array {
        return [
            'type' => ChatType::class,
            'time' => 'datetime',
        ];
    }

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    public function player(): HasOne
    {
        return $this->hasOne(Player::class, 'uuid', 'uuid');
    }

    public function receiverPlayer(): HasOne
    {
        return $this->hasOne(Player::class, 'uuid', 'receiver');
    }

    /*protected function time(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => TimeUtils::formatTimestamp((float) $value)
        );
    }*/
}
