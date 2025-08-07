<?php

namespace App\Services;

use Illuminate\Http\Request;

class ParamsHandlerService
{
    public static function Handle(Request $request): array
    {
        return [
            'sort_by'   => $request->input('sort_by', 'created_at'),
            'order'     => $request->input('order', 'desc'),
            'limit'     => $request->input('limit', 10),
            'offset'    => $request->input('offset', 0),
            'startdate' => $request->input('startdate', null),
            'enddate'   => $request->input('enddate', null),
        ];
    }
}