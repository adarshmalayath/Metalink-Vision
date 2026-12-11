<?php

namespace App\Http\Controllers;

use App\Auth\UserDirectory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class DashboardController extends Controller
{
    public function __invoke(Request $request, UserDirectory $users)
    {
        $claims = $request->attributes->get('jwt');
        $user = null;

        try {
            $user = $users->find((int) $claims['sub']);
        } catch (Throwable $e) {
            Log::warning('Dashboard user lookup failed', ['error' => $e->getMessage()]);
        }

        return view('dashboard.index', [
            'name' => $user['full_name'] ?? $claims['name'] ?? 'there',
            'user' => $user,
            'expiresAt' => isset($claims['exp']) ? date('H:i', (int) $claims['exp']) : null,
        ]);
    }
}
