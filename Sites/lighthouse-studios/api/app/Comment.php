<?php

namespace App;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{

  protected $table = 'comments';
  protected $fillable = ['comments','topic_id','user_id'];

}

?>