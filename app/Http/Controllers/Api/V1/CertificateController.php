<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CertificateResource;
use App\Models\Service\Certificate;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $query = Certificate::where('user_id', $request->user()->id)
            ->with('track.section')
            ->latest();

        $certificates = $query->paginate($request->get('per_page', 15));

        return CertificateResource::collection($certificates);
    }

    public function show(Certificate $certificate)
    {
        $this->authorize('view', $certificate);

        return new CertificateResource($certificate->load('track.section'));
    }

    public function verify(Request $request)
    {
        $validated = $request->validate([
            'verification_code' => 'required|string|max:64',
        ]);

        $certificate = Certificate::where('verification_code', $validated['verification_code'])->first();

        if (! $certificate) {
            return response()->json(['valid' => false, 'message' => 'Certificate not found'], 404);
        }

        return response()->json([
            'valid' => $certificate->status === 'active',
            'certificate' => new CertificateResource($certificate->load('track')),
        ]);
    }
}
