<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JobVacancy as Job;
use Illuminate\Http\Request;

class JobApiController extends Controller
{
        /**
     * @OA\Get(
     *     path="/api/public/jobs",
     *     summary="Get public job listings (read-only, no token)",
     *     tags={"Jobs"},
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number",
     *         required=false,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Items per page",
     *         required=false,
     *         @OA\Schema(type="integer", example=10)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of public jobs",
     *         @OA\JsonContent(
     *             @OA\Property(property="current_page", type="integer"),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer"),
     *                     @OA\Property(property="title", type="string"),
     *                     @OA\Property(property="company", type="string"),
     *                     @OA\Property(property="location", type="string"),
     *                     @OA\Property(property="salary", type="integer", nullable=true)
     *                 )
     *             ),
     *             @OA\Property(property="total", type="integer")
     *         )
     *     )
     * )
     */
    public function publicIndex(Request $req)
    {
        $q = Job::query();

        if ($req->filled('keyword')) {
            $kw = $req->keyword;
            $q->where(function ($s) use ($kw) {
                $s->where('title', 'like', "%$kw%")
                  ->orWhere('company', 'like', "%$kw%")
                  ->orWhere('location', 'like', "%$kw%");
            });
        }

        $jobs = $q->orderBy('created_at', 'desc')
                  ->paginate($req->get('per_page', 10));

        return response()->json($jobs);
    }
    /**
     * @OA\Get(
     *     path="/api/jobs",
     *     summary="Get paginated job listings",
     *     tags={"Jobs"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number",
     *         required=false,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Items per page",
     *         required=false,
     *         @OA\Schema(type="integer", example=10)
     *     ),
     *     @OA\Parameter(
     *         name="keyword",
     *         in="query",
     *         description="Search by title/company/location",
     *         required=false,
     *         @OA\Schema(type="string", example="Frontend")
     *     ),
     *     @OA\Parameter(
     *         name="company",
     *         in="query",
     *         description="Filter berdasarkan nama perusahaan",
     *         required=false,
     *         @OA\Schema(type="string", example="TechNova")
     *     ),
     *     @OA\Parameter(
     *         name="location",
     *         in="query",
     *         description="Filter berdasarkan lokasi",
     *         required=false,
     *         @OA\Schema(type="string", example="Yogyakarta")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of jobs",
     *         @OA\JsonContent(
     *             @OA\Property(property="current_page", type="integer"),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer"),
     *                     @OA\Property(property="title", type="string"),
     *                     @OA\Property(property="company", type="string"),
     *                     @OA\Property(property="location", type="string"),
     *                     @OA\Property(property="salary", type="integer", nullable=true)
     *                 )
     *             ),
     *             @OA\Property(property="total", type="integer")
     *         )
     *     )
     * )
     */
    public function index(Request $req)
    {
        $q = Job::query();

        if ($req->filled('keyword')) {
            $kw = $req->keyword;
            $q->where(function ($s) use ($kw) {
                $s->where('title', 'like', "%$kw%")
                  ->orWhere('company', 'like', "%$kw%")
                  ->orWhere('location', 'like', "%$kw%");
            });
        }
        if ($req->filled('company')) {
            $q->where('company', 'like', '%'.$req->company.'%');
        }

        if ($req->filled('location')) {
            $q->where('location', 'like', '%'.$req->location.'%');
        }

        $jobs = $q->orderBy('created_at', 'desc')
                ->paginate($req->get('per_page', 10));

        return response()->json($jobs);

        }

    public function show(Job $job)
    {
        return response()->json($job);
    }

        /**
     * @OA\Post(
     *   path="/api/jobs",
     *   summary="Buat lowongan kerja baru (admin only)",
     *   tags={"Jobs"},
     *   security={{"bearerAuth":{}}},
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *       required={"title","description","location","company"},
     *       @OA\Property(property="title", type="string", example="QA Tester"),
     *       @OA\Property(property="description", type="string", example="Melakukan pengujian aplikasi web dan mobile."),
     *       @OA\Property(property="location", type="string", example="Yogyakarta"),
     *       @OA\Property(property="company", type="string", example="BugHunter Labs"),
     *       @OA\Property(property="salary", type="integer", example=8000000)
     *     )
     *   ),
     *   @OA\Response(
     *     response=201,
     *     description="Job created",
     *     @OA\JsonContent(
     *       @OA\Property(property="message", type="string", example="Created"),
     *       @OA\Property(
     *         property="job",
     *         type="object",
     *         @OA\Property(property="id", type="integer", example=14),
     *         @OA\Property(property="title", type="string", example="QA Tester"),
     *         @OA\Property(property="company", type="string", example="BugHunter Labs"),
     *         @OA\Property(property="location", type="string", example="Yogyakarta"),
     *         @OA\Property(property="salary", type="integer", example=8000000)
     *       )
     *     )
     *   ),
     *   @OA\Response(response=403, description="Forbidden (bukan admin)"),
     *   @OA\Response(response=422, description="Validasi gagal")
     * )
     */
    public function store(Request $req)
    {
        if ($req->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $req->validate([
            'title'       => 'required',
            'description' => 'required',
            'location'    => 'required',
            'company'     => 'required',
            'salary'      => 'nullable|integer',
        ]);

        $job = Job::create($data);

        return response()->json([
            'message' => 'Created',
            'job'     => $job,
        ], 201);
    }

    public function update(Request $req, Job $job)
    {
        if ($req->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $req->validate([
            'title'       => 'sometimes|required',
            'description' => 'sometimes|required',
            'location'    => 'sometimes|required',
            'company'     => 'sometimes|required',
            'salary'      => 'sometimes|nullable|integer',
        ]);

        $job->update($data);

        return response()->json([
            'message' => 'Updated',
            'job'     => $job,
        ]);
    }

    public function destroy(Request $req, Job $job)
    {
        if ($req->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $job->delete();

        return response()->json(['message' => 'Deleted']);
    }
}