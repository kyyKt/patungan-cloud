<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $fillable = ['name', 'invite_code', 'created_by'];

    public function members()
    {
        return $this->belongsToMany(User::class, 'group_members')->withTimestamps();
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class)->latest('expense_date');
    }
}
