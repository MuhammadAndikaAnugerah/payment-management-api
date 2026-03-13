<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;

class PaymentMethodController extends Controller
{
    // Get all payment methods
    public function index()
    {
        try {
            $paymentMethods = PaymentMethod::all();

            return response()->json([
                'success' => true,
                'data' => $paymentMethods,
                'message' => 'Sukses menampilkan data'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menampilkan data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Get single payment method by ID
    public function show($id)
    {
        try {
            $paymentMethod = PaymentMethod::find($id);

            if (!$paymentMethod) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $paymentMethod,
                'message' => 'Sukses menampilkan data'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menampilkan data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Create new payment method
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'image' => 'nullable|string|max:255',
            ]);

            $paymentMethod = PaymentMethod::create($validated);

            return response()->json([
                'success' => true,
                'data' => $paymentMethod,
                'message' => 'Sukses menambah data'
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambah data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Update payment method
    public function update(Request $request, $id)
    {
        try {
            $paymentMethod = PaymentMethod::find($id);

            if (!$paymentMethod) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'image' => 'nullable|string|max:255',
            ]);

            $paymentMethod->update($validated);

            return response()->json([
                'success' => true,
                'data' => $paymentMethod,
                'message' => 'Sukses mengubah data'
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Delete payment method
    public function destroy($id)
    {
        try {
            $paymentMethod = PaymentMethod::find($id);

            if (!$paymentMethod) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            $paymentMethod->delete();

            return response()->json([
                'success' => true,
                'message' => 'Sukses menghapus data'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}