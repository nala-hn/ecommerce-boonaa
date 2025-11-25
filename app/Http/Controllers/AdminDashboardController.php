<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     *
     * @return \Inertia\Response
     */
    public function index()
    {
        return Inertia::render('Admin/Dashboard');
    }

    /**
     * Get statistics for the admin dashboard.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStats()
    {
        // Dummy data for now
        $data = [
            'totalSales' => ['value' => '263k', 'change' => 15.6, 'changeType' => 'increase'],
            'totalVisitors' => ['value' => '35k', 'change' => 6.2, 'changeType' => 'decrease'],
            'totalOrders' => ['value' => '165k', 'change' => 3.5, 'changeType' => 'increase'],
            'onlineStoreSessions' => [
                'visitors' => 68,
                'change' => 15.6,
                'changeType' => 'increase',
                'sessions' => 26,
                'sessionsChange' => 1.6,
                'sessionsChangeType' => 'decrease',
            ],
            'sessionsOverTime' => [
                'labels' => ['21', '22', '23', '24', '25', '26', '27'],
                'data' => [5, 7, 6, 9, 15, 12, 14]
            ],
            'conversion' => [
                'percentage' => 58.19,
                'change' => 3.5,
                'changeType' => 'increase',
                'income' => 542317,
                'expenses' => 497456
            ]
        ];

        return response()->json($data);
    }
}
