<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\CV;
use Illuminate\Http\Request;

class CheckCVOwnership
{
    public function handle(Request $request, Closure $next)
    {
        $cv = $request->route('resumes');

        if ($cv instanceof CV && $cv->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}
