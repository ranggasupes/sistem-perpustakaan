<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LogAktivitasModel;

class LogController extends BaseController
{
    public function index()
    {
        $keyword = trim((string) $this->request->getGet('keyword'));
        $logModel = new LogAktivitasModel();

        $builder = $logModel
            ->select('log_aktivitas.*, users.nama, users.role')
            ->join('users', 'users.id = log_aktivitas.user_id', 'left');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('users.nama', $keyword)
                ->orLike('log_aktivitas.aktivitas', $keyword)
                ->groupEnd();
        }

        $logs = $builder
            ->orderBy('log_aktivitas.id', 'DESC')
            ->paginate(15, 'log');

        return view('admin/log/index', [
            'title' => 'Log Aktivitas',
            'logs' => $logs,
            'pager' => $logModel->pager,
            'keyword' => $keyword,
        ]);
    }
}
