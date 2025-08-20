<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\Admin\Driver;
use App\Models\User;
use App\Models\Admin\Owner;

class WithdrawalRequest extends Model
{
    protected $table = 'withdrawal_requests';

    protected $fillable = [
        'user_id', 'owner_id', 'status', 'requested_currency'
    ];

    public function userDetail()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function ownerDetail()
    {
        return $this->belongsTo(Owner::class, 'owner_id', 'id'); // Fixed owner_id reference
    }
}