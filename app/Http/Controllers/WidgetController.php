<?php

namespace App\Http\Controllers;

use App\Services\WiseService;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\View;

class WidgetController extends Controller
{
    public function firstWidget()
    {
        return view('widget-1');
    }

    public function secondWidget()
    {
        return view('widget-2');
    }

    public function thirdWidget()
    {
        return view('widget-3');
    }

    private $wiseService;

    public function __construct(WiseService $wiseService)
    {
        $this->wiseService = $wiseService;
    }
    
    public function showTypes()
    {
        
        $types = $this->wiseService->getTypes();
                   

        if (isset($types['error'])) {
            return view('wise-types', [
                'types' => [],
                'error' => $types['error'],
            ]);
        }        
        return view('wise-types', [
            'types' => $types,
            'error' => null,
        ]);
        
        
    }
    
}


