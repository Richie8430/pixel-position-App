<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Employer;
use App\Models\Tags;
class Job extends Model
{
    use HasFactory;

    public function employer(){
         return $this->belongsTo(Employer::class);
    }

    public function publish()
    {
        $this->is_published = true;
    }

    public function tag(string $name){
        $tag=Tags::firstOrCreate(['name'=>$name]);

        $this->tags()->attach($tag);
    }

     public function tags(){
            return $this->belongsToMany(Tags::class);
    }
}
