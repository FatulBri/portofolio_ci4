<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;

class ActivityLogController extends BaseController
{
    protected $activityLogModel;

    public function __construct()
    {
        $this->activityLogModel = new ActivityLogModel();
    }

    public function index()
    {
        $filterModule = $this->request->getGet('filter_module');
        $filterAction = $this->request->getGet('filter_action');
        $sortBy = $this->request->getGet('sort_by') ?? 'created_at';
        $sortOrder = $this->request->getGet('sort_order') ?? 'DESC';

        $builder = $this->activityLogModel->builder();

        if (!empty($filterModule)) {
            $builder->where('module', $filterModule);
        }

        if (!empty($filterAction)) {
            $builder->where('action', $filterAction);
        }

        $allowedSort = ['module', 'action', 'created_at'];
        if (in_array($sortBy, $allowedSort)) {
            $builder->orderBy($sortBy, $sortOrder);
        } else {
            $builder->orderBy('created_at', 'DESC');
        }

        $total = $builder->countAllResults(false);

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 50;
        $offset = ($page - 1) * $perPage;

        $builder = $this->activityLogModel->builder();
        if (!empty($filterModule)) {
            $builder->where('module', $filterModule);
        }
        if (!empty($filterAction)) {
            $builder->where('action', $filterAction);
        }
        if (in_array($sortBy, $allowedSort)) {
            $builder->orderBy($sortBy, $sortOrder);
        } else {
            $builder->orderBy('created_at', 'DESC');
        }
        $logs = $builder->get($perPage, $offset)->getResultArray();

        $pager = \Config\Services::pager();
        $pager->store('default', $page, $perPage, $total);

        $moduleList = $this->activityLogModel->select('module')->distinct()->findAll();
        $actionList = $this->activityLogModel->select('action')->distinct()->findAll();

        $data = [
            'title' => 'Activity Log',
            'logs' => $logs,
            'pager' => $pager,
            'filterModule' => $filterModule,
            'filterAction' => $filterAction,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
            'moduleList' => $moduleList,
            'actionList' => $actionList,
        ];

        return view('admin/activity_log/index', $data);
    }
}
