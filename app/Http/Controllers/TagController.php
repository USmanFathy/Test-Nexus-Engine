<?php

namespace App\Http\Controllers;


use App\Services\TagServices\TagStoringService;

class TagController extends Controller
{
    public function store(TagStoringService $service)
    {
        return response()->json(
            $service->store()
        );
    }


}
