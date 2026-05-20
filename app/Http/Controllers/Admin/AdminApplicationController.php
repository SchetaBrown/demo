<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Update\Application\UpdateApplicationStatusRequest;
use App\Models\Application;
use Exception;

class AdminApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::get();
        $statuses = Application::getStatuses();

        return view('pages.admin.application.index', compact(['applications', 'statuses']));
    }

    public function update(UpdateApplicationStatusRequest $request, Application $application)
    {
        try {
            $application->update([
                'status' => $request->status,
            ]);

            return back()->with('success', 'Статус обновлен');
        } catch (Exception $e) {
            return back()->with('error', 'Не получилось обновить статус, попробуйте позже');
        }
    }
}
