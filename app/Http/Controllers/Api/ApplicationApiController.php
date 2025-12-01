<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\JobVacancy as Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationApiController extends Controller
{
    public function index(Request $req)
    {
        if ($req->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $apps = Application::with('user', 'job')
            ->orderBy('created_at', 'desc')
            ->paginate($req->get('per_page', 10));

        return response()->json($apps);
    }

    /**
     * @OA\Post(
     *   path="/api/jobs/{job}/apply",
     *   summary="Melamar ke sebuah job (jobseeker)",
     *   tags={"Applications"},
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(
     *     name="job",
     *     in="path",
     *     required=true,
     *     description="ID job yang akan dilamar",
     *     @OA\Schema(type="integer", example=10)
     *   ),
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\MediaType(
     *       mediaType="multipart/form-data",
     *       @OA\Schema(
     *         required={"cv"},
     *         @OA\Property(
     *           property="cv",
     *           type="string",
     *           format="binary",
     *           description="File CV dalam format PDF"
     *         )
     *       )
     *     )
     *   ),
     *   @OA\Response(
     *     response=201,
     *     description="Lamaran berhasil dikirim",
     *     @OA\JsonContent(
     *       @OA\Property(property="message", type="string", example="Application submitted"),
     *       @OA\Property(
     *         property="application",
     *         type="object",
     *         @OA\Property(property="id", type="integer", example=5),
     *         @OA\Property(property="user_id", type="integer", example=4),
     *         @OA\Property(property="job_id", type="integer", example=10),
     *         @OA\Property(property="cv", type="string", example="cv/sabil-qa-tester.pdf"),
     *         @OA\Property(property="status", type="string", example="Pending")
     *       )
     *     )
     *   ),
     *   @OA\Response(response=403, description="Forbidden"),
     *   @OA\Response(response=422, description="Validasi gagal")
     * )
     */
    public function store(Request $req, Job $job)
    {
        $req->validate([
            'cv' => 'required|file|mimes:pdf|max:2048',
        ]);

        $path = $req->file('cv')->store('cv', 'public');

        $app = Application::create([
            'user_id' => $req->user()->id,
            'job_id'  => $job->id,
            'cv'      => $path,
            'status'  => 'Pending',
        ]);

        return response()->json([
            'message' => 'Application submitted',
            'application' => $app,
        ], 201);
    }

        /**
     * @OA\Patch(
     *   path="/api/applications/{id}/status",
     *   summary="Update status lamaran (admin only)",
     *   tags={"Applications"},
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(
     *     name="id",
     *     in="path",
     *     required=true,
     *     description="ID application yang akan diupdate",
     *     @OA\Schema(type="integer", example=5)
     *   ),
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *       required={"status"},
     *       @OA\Property(
     *         property="status",
     *         type="string",
     *         enum={"Pending","Accepted","Rejected"},
     *         example="Accepted"
     *       )
     *     )
     *   ),
     *   @OA\Response(
     *     response=200,
     *     description="Status berhasil diupdate",
     *     @OA\JsonContent(
     *       @OA\Property(property="message", type="string", example="Status updated"),
     *       @OA\Property(
     *         property="application",
     *         type="object",
     *         @OA\Property(property="id", type="integer", example=5),
     *         @OA\Property(property="status", type="string", example="Accepted")
     *       )
     *     )
     *   ),
     *   @OA\Response(response=403, description="Forbidden (bukan admin)"),
     *   @OA\Response(response=422, description="Validasi gagal")
     * )
     */
    public function updateStatus(Request $req, Application $application)
    {
        // cek role admin
        if ($req->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $req->validate([
            'status' => 'required|in:Pending,Accepted,Rejected',
        ]);

        $application->update([
            'status' => $data['status'],
        ]);

        return response()->json([
            'message' => 'Status updated',
            'application' => $application,
        ]);
    }
}