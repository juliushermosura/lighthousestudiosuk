<?php

namespace App;

use Illuminate\Auth\Authenticatable;
use Laravel\Lumen\Auth\Authorizable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Webpatser\Uuid\Uuid;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
// use Illuminate\Auth\Authenticatable as AuthenticableTrait;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;

class User extends Model implements AuthenticatableContract, AuthorizableContract, CanResetPasswordContract
// class User extends Model implements Authenticatable
{
    use Authenticatable, Authorizable, CanResetPassword;
    // use AuthenticableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    // protected $fillable = [
    //     'name', 'email',
    // ];
    protected $fillable = ['name','email','password','user_image','studio'];


    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */
    protected $hidden = [
        'password',
    ];

    public static function boot()
    {
        parent::boot();
        self::creating(function($model){
            $model->id = (string) Uuid::generate();
            $model->password = Hash::make($model->password);
        });
    }

    public function comments()
    {
        return $this->hasMany('App\Comment','user_id');
    }

    public function topic()
    {
        return $this->hasMany('App\Topic','user_id');
    }

    public function parcels()
    {
        return $this->hasMany('App\Parcel','user_id');
    }

}
