<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class BaseService
{
    /**
     * Format response thành công cho RESTful API
     *
     * @param mixed $data
     * @param string $message
     * @param int $statusCode
     * @return JsonResponse
     */
    public function successResponse($data = null, string $message = 'Thành công', int $statusCode = 200): JsonResponse
    {
        $response = [
            'success' => true,
            'message' => $message,
            'data' => $data,
        ];

        return response()->json($response, $statusCode);
    }

    /**
     * Format response lỗi cho RESTful API
     *
     * @param string $message
     * @param mixed $errors
     * @param int $statusCode
     * @return JsonResponse
     */
    public function errorResponse(string $message = 'Có lỗi xảy ra', $errors = null, int $statusCode = 400): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Format response không tìm thấy resource
     *
     * @param string $message
     * @return JsonResponse
     */
    public function notFoundResponse(string $message = 'Không tìm thấy dữ liệu'): JsonResponse
    {
        return $this->errorResponse($message, null, 404);
    }

    /**
     * Format response validation errors
     *
     * @param mixed $errors
     * @param string $message
     * @return JsonResponse
     */
    public function validationErrorResponse($errors, string $message = 'Dữ liệu không hợp lệ'): JsonResponse
    {
        return $this->errorResponse($message, $errors, 422);
    }

    /**
     * Format response không có quyền truy cập
     *
     * @param string $message
     * @return JsonResponse
     */
    public function forbiddenResponse(string $message = 'Bạn không có quyền thực hiện hành động này'): JsonResponse
    {
        return $this->errorResponse($message, null, 403);
    }

    /**
     * Format response danh sách với pagination
     *
     * @param mixed $data
     * @param string $message
     * @return JsonResponse
     */
    public function paginatedResponse($data, string $message = 'Lấy dữ liệu thành công'): JsonResponse
    {
        $response = [
            'success' => true,
            'message' => $message,
            'data' => $data->items(),
            'pagination' => [
                'current_page' => $data->currentPage(),
                'per_page' => $data->perPage(),
                'total' => $data->total(),
                'last_page' => $data->lastPage(),
                'from' => $data->firstItem(),
                'to' => $data->lastItem(),
            ],
        ];

        return response()->json($response, 200);
    }

    /**
     * Format response tạo mới thành công
     *
     * @param mixed $data
     * @param string $message
     * @return JsonResponse
     */
    public function createdResponse($data, string $message = 'Tạo mới thành công'): JsonResponse
    {
        return $this->successResponse($data, $message, 201);
    }

    /**
     * Format response cập nhật thành công
     *
     * @param mixed $data
     * @param string $message
     * @return JsonResponse
     */
    public function updatedResponse($data, string $message = 'Cập nhật thành công'): JsonResponse
    {
        return $this->successResponse($data, $message, 200);
    }

    /**
     * Format response xóa thành công
     *
     * @param string $message
     * @return JsonResponse
     */
    public function deletedResponse(string $message = 'Xóa thành công'): JsonResponse
    {
        return $this->successResponse(null, $message, 200);
    }

    /**
     * Xử lý exception và trả về response lỗi
     *
     * @param \Exception $e
     * @param string $defaultMessage
     * @return JsonResponse
     */
    public function handleException(\Exception $e, string $defaultMessage = 'Có lỗi xảy ra'): JsonResponse
    {
        Log::error("Exception: " . $e->getMessage(), [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString(),
        ]);

        $message = config('app.debug') ? $e->getMessage() : $defaultMessage;

        return $this->errorResponse($message, null, 500);
    }
}

