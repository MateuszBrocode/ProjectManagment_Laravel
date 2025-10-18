<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\BelongsTo;
    use Illuminate\Database\Eloquent\Relations\HasMany;

    class Project extends Model
    {
        protected $fillable = [
            'name', 'budget', 'client_id', 'time_estimate', 'time_logged', 'user_id',
        ];

        public function client(): BelongsTo
        {
            return $this->belongsTo(Client::class);
        }

        public function user(): BelongsTo
        {
            return $this->belongsTo(User::class);
        }

        public function attachments(): HasMany
        {
            return $this->hasMany(Attachment::class);
        }
    }
