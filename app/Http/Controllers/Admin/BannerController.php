<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BannerRequest;
use App\Models\Banner;
use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Support\CampusScopeResolver;
use App\Support\PublicStorageHelper;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Banner::with(['faculty', 'studyProgram'])->latest();

        if ($user && !$user->isSuperAdmin()) {
            $allowedProdiIds = $this->allowedStudyProgramIdsFor($user);
            $allowedFacultyId = $this->resolvedFacultyIdFor($user);

            $query->where(function ($q) use ($allowedProdiIds, $allowedFacultyId, $user) {
                if (!empty($allowedProdiIds)) {
                    $q->whereIn('program_studi_id', $allowedProdiIds);
                }
                if ($user->isAdminFakultas() && $allowedFacultyId) {
                    $q->orWhere(function ($fq) use ($allowedFacultyId) {
                        $fq->where('faculty_id', $allowedFacultyId)
                           ->whereNull('program_studi_id');
                    });
                }
                if (empty($allowedProdiIds) && !$allowedFacultyId) {
                    $q->whereRaw('1 = 0');
                }
            });
        }

        $banners = $query->paginate(10);

        return view('admin.banners.index', compact('banners'));
    }

    public function create(Request $request)
    {
        [$faculties, $studyPrograms, $defaultFacultyId, $defaultStudyProgramId] = $this->formScopeContext($request);

        return view('admin.banners.create', compact(
            'faculties',
            'studyPrograms',
            'defaultFacultyId',
            'defaultStudyProgramId'
        ));
    }

    public function store(BannerRequest $request)
    {
        if ($err = PublicStorageHelper::validateUploadedFile($request, 'image', 'Gambar Banner', 20)) {
            return back()->withInput()->withErrors(['image' => $err]);
        }

        $data = $this->applyScopeToPayload($request->validated());

        if ($request->hasFile('image')) {
            try {
                $data['image'] = PublicStorageHelper::storePublic(
                    $request->file('image'),
                    'banners',
                    'Gambar Banner',
                    20
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors(['image' => $e->getMessage()]);
            }
        }

        Banner::create($data);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner berhasil dibuat');
    }

    public function show(Banner $banner)
    {
        $this->authorizeBannerAccess($banner);

        return view('admin.banners.show', compact('banner'));
    }

    public function edit(Request $request, Banner $banner)
    {
        $this->authorizeBannerAccess($banner);

        [$faculties, $studyPrograms, $defaultFacultyId, $defaultStudyProgramId] = $this->formScopeContext($request);

        return view('admin.banners.edit', compact(
            'banner',
            'faculties',
            'studyPrograms',
            'defaultFacultyId',
            'defaultStudyProgramId'
        ));
    }

    public function update(BannerRequest $request, Banner $banner)
    {
        $this->authorizeBannerAccess($banner);

        if ($err = PublicStorageHelper::validateUploadedFile($request, 'image', 'Gambar Banner', 20)) {
            return back()->withInput()->withErrors(['image' => $err]);
        }

        $data = $this->applyScopeToPayload($request->validated(), $banner);

        if ($request->hasFile('image')) {
            try {
                $data['image'] = PublicStorageHelper::replacePublic(
                    $request->file('image'),
                    'banners',
                    $banner->image,
                    'Gambar Banner',
                    20
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors(['image' => $e->getMessage()]);
            }
        }

        $banner->update($data);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner berhasil diupdate');
    }

    public function destroy(Banner $banner)
    {
        $this->authorizeBannerAccess($banner);

        PublicStorageHelper::deletePublic($banner->image);

        $banner->delete();

        return back()->with('success', 'Banner berhasil dihapus');
    }

    private function formScopeContext(Request $request): array
    {
        $user = auth()->user();
        $defaultFacultyId = null;
        $defaultStudyProgramId = null;

        if ($user && !$user->isSuperAdmin()) {
            $allowedProdiIds = $this->allowedStudyProgramIdsFor($user);
            $allowedFacultyId = $this->resolvedFacultyIdFor($user);

            $faculties = $allowedFacultyId
                ? Faculty::where('id', $allowedFacultyId)->get()
                : Faculty::orderBy('name')->get();

            $studyPrograms = !empty($allowedProdiIds)
                ? StudyProgram::whereIn('id', $allowedProdiIds)->orderBy('name')->get()
                : collect();

            $defaultFacultyId = $allowedFacultyId;
            $defaultStudyProgramId = $user->study_program_id
                ?: ($user->prodi_code ? CampusScopeResolver::resolvePrimaryStudyProgram($user->prodi_code)?->id : null)
                ?: ($allowedProdiIds[0] ?? null);
        } else {
            $faculties = Faculty::orderBy('name')->get();
            $studyPrograms = StudyProgram::orderBy('name')->get();
        }

        $requestedProdi = $request->query('prodi');
        if ($requestedProdi && $user && $user->canAccessProdi($requestedProdi)) {
            $prodiModel = CampusScopeResolver::resolvePrimaryStudyProgram($requestedProdi);
            if ($prodiModel) {
                $defaultStudyProgramId = $prodiModel->id;
                $defaultFacultyId = $prodiModel->faculty_id ?? $defaultFacultyId;
            }
        }

        return [$faculties, $studyPrograms, $defaultFacultyId, $defaultStudyProgramId];
    }

    private function applyScopeToPayload(array $data, ?Banner $existing = null): array
    {
        $data['sort_order'] = (int) ($data['sort_order'] ?? $existing?->sort_order ?? 0);

        $user = auth()->user();
        if (!$user || $user->isSuperAdmin()) {
            return $data;
        }

        $allowedProdiIds = $this->allowedStudyProgramIdsFor($user);
        $allowedFacultyId = $this->resolvedFacultyIdFor($user);

        if ($user->isDosenProdi() && !$user->isAdminFakultas()) {
            $requestedProdiId = !empty($data['program_studi_id']) ? (int) $data['program_studi_id'] : null;
            if ($requestedProdiId && in_array($requestedProdiId, $allowedProdiIds, true)) {
                $data['program_studi_id'] = $requestedProdiId;
            } else {
                $data['program_studi_id'] = $user->study_program_id
                    ?: ($user->prodi_code ? CampusScopeResolver::resolvePrimaryStudyProgram($user->prodi_code)?->id : null)
                    ?: ($allowedProdiIds[0] ?? null);
            }

            $prodiModel = !empty($data['program_studi_id']) ? StudyProgram::find($data['program_studi_id']) : null;
            $data['faculty_id'] = $prodiModel?->faculty_id ?? $allowedFacultyId;

            return $data;
        }

        if ($user->isAdminFakultas() && $allowedFacultyId) {
            $data['faculty_id'] = $allowedFacultyId;
            $requestedProdiId = !empty($data['program_studi_id']) ? (int) $data['program_studi_id'] : null;
            if ($requestedProdiId && !in_array($requestedProdiId, $allowedProdiIds, true)) {
                $data['program_studi_id'] = null;
            }
        }

        return $data;
    }

    private function authorizeBannerAccess(Banner $banner): void
    {
        $user = auth()->user();
        if (!$user || $user->isSuperAdmin()) {
            return;
        }

        $allowedProdiIds = $this->allowedStudyProgramIdsFor($user);
        $allowedFacultyId = $this->resolvedFacultyIdFor($user);

        if ($banner->program_studi_id && in_array((int) $banner->program_studi_id, $allowedProdiIds, true)) {
            return;
        }

        if ($user->isAdminFakultas() && $allowedFacultyId && (int) $banner->faculty_id === (int) $allowedFacultyId && empty($banner->program_studi_id)) {
            return;
        }

        abort(403, 'Akses Ditolak: Anda tidak memiliki izin mengelola banner di luar unit/program studi Anda.');
    }

    /**
     * @return array<int, int>
     */
    private function allowedStudyProgramIdsFor($user): array
    {
        $ids = [];
        if ($user->study_program_id) {
            $ids[] = (int) $user->study_program_id;
        }
        if ($user->prodi_code) {
            $ids = array_merge($ids, CampusScopeResolver::resolveStudyProgramIds($user->prodi_code));
        }
        foreach ($user->allowed_prodis ?? [] as $code) {
            if ($code !== '*') {
                $ids = array_merge($ids, CampusScopeResolver::resolveStudyProgramIds($code));
            }
        }
        if ($user->isAdminFakultas() && $user->faculty_code) {
            $ids = array_merge($ids, CampusScopeResolver::resolveFacultyStudyProgramIds($user->faculty_code));
        }

        return array_values(array_unique(array_filter($ids)));
    }

    private function resolvedFacultyIdFor($user): ?int
    {
        if ($user->faculty_id) {
            return (int) $user->faculty_id;
        }
        if ($user->faculty_code) {
            return CampusScopeResolver::resolveFaculty($user->faculty_code)?->id;
        }

        return null;
    }
}
