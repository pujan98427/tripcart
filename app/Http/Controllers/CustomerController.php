<?php

namespace App\Http\Controllers;

use App\Http\Resources\CustomerResource;
use App\Services\Customer\CustomerService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Response\ApiResponse;
use Symfony\Component\HttpFoundation\Response;
class CustomerController extends Controller
{
    private CustomerService $customerService;

    public function __construct(CustomerService $customerService)
    {
        $this->customerService = $customerService;
    }

    /**
     * Display a listing of all customers.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $customers = $this->customerService->getAll();
            return ApiResponse::success(CustomerResource::collection($customers)->resolve(), "Form data lists.", Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return ApiResponse::error([], 'An error occurred while fetching form data.');
        }
    }

    /**
     * Display the specified customer.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $customer = $this->customerService->getById($id);

        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        return response()->json(['data' => $customer], 200);
    }

    /**
     * Remove the specified customer.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->customerService->delete($id);

        if (!$deleted) {
            return response()->json(['message' => 'Customer not found or could not be deleted'], 404);
        }

        return response()->json(['message' => 'Customer deleted successfully'], 200);
    }
}
