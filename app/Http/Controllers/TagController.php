<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Tags;

class TagController extends Controller
{
    public function __invoke(Tags $tag){

        return view('components.results', ['jobs' => $tag->jobs]);
    }
}
