<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomFormRequest;
use App\Services\Form\CustomFormService;
use Illuminate\Http\Request;

class CustomFormController extends Controller
{
    public function __construct(private readonly CustomFormService $formService)
    {

    }
    public function index()
    {
        return $this->formService->index();
    }
    public function store(CustomFormRequest $request)
    {
        return $this->formService->store($request->validated());
    }
    public function clone($slug)
    {
        return $this->formService->clone($slug);
    }
}
