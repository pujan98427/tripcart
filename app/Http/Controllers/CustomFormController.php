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
    public function update(CustomFormRequest $request, $slug)
    {
        return $this->formService->update($request->validated(), $slug);
    }
    public function show($slug)
    {
        return $this->formService->show($slug);
    }
    public function clone($slug)
    {
        return $this->formService->clone($slug);
    }
    public function destroy($slug)
    {
        return $this->formService->destroy($slug);
    }
    public function selectedDestroy()
    {
        return $this->formService->selectedDestroy(request()->has('slugs')?request('slugs'):[]);
    }
    public function destroyField($form_slug,$field_slug)
    {
        return $this->formService->destroyField($form_slug,$field_slug);
    }

    public function emailDetail($agency_id)
    {
        return $this->formService->emailDetail($agency_id);
    }

    public function getCustomForms()
    {
        return $this->formService->getCustomForms();
    }
}
