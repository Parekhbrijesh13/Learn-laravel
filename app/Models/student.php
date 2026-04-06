<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class student extends Model
{
    use HasFactory;

    public $guarded = [];

    public function Student_details(){
        return $this->belongsTo(student::class,'student_detail_id','id');
    }
}
