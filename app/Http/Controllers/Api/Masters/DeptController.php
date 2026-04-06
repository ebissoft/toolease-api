<?php

namespace App\Http\Controllers\Api\masters;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Department;
use App\Http\Helpers\Message;
use App\Http\Resources\Masters\DeptCollection;

class DeptController extends Controller
{
    public function index()
    {
        $recordset = new DeptCollection(Department::all());
        return Message::sendSuccess("Departments retrieved successfully", $recordset);
    }

    public function getDeptHasTools()
    {
        $recordset = new DeptCollection(Department::where('has_tools', 1)->get());
        return Message::sendSuccess("Departments with tools retrieved successfully", $recordset);
    }
}
