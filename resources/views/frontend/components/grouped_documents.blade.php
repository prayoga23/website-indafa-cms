@php
    $accentColor = $accentColor ?? '#0b5345';
    $emptyMessage = $emptyMessage ?? 'Belum ada dokumen yang tersedia untuk bagian ini.';
    $showCategoryHeadings = $showCategoryHeadings ?? true;
@endphp

@if(isset($groupedDocuments) && $groupedDocuments->count() > 0)
    <div class="d-flex flex-column gap-4">
        @foreach($groupedDocuments as $categoryTitle => $docs)
            <div class="document-category-section">
                @if($showCategoryHeadings)
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom" style="border-color: rgba(0, 0, 0, 0.08) !important;">
                        <h4 class="fw-bold mb-0 d-flex align-items-center gap-2" style="color: {{ $accentColor }}; font-size: 1.15rem;">
                            <span class="badge rounded-pill text-white px-2.5 py-1" style="background: {{ $accentColor }}; font-size: 0.8rem;">
                                {{ $loop->iteration }}
                            </span>
                            <span>{{ $categoryTitle }}</span>
                        </h4>
                        <span class="badge bg-light text-secondary border small">{{ $docs->count() }} Dokumen</span>
                    </div>
                @endif

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="text-white" style="background: {{ $accentColor }};">
                                <tr>
                                    <th scope="col" class="py-3 px-3 text-center" style="width: 65px;">No.</th>
                                    <th scope="col" class="py-3 px-3">Nama Dokumen</th>
                                    <th scope="col" class="py-3 text-center" style="width: 110px;">Tahun</th>
                                    <th scope="col" class="py-3 text-center" style="width: 120px;">Jenis</th>
                                    <th scope="col" class="py-3 text-center" style="width: 170px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($docs as $doc)
                                    @php
                                        $ext = strtolower($doc->file_extension ?? 'gdrive');
                                        $iconClass = 'bi-file-earmark-richtext text-primary';
                                        if ($ext === 'pdf') {
                                            $iconClass = 'bi-file-earmark-pdf text-danger';
                                        } elseif (in_array($ext, ['docx', 'doc', 'word'])) {
                                            $iconClass = 'bi-file-earmark-word text-primary';
                                        } elseif (in_array($ext, ['xlsx', 'xls', 'excel', 'sheet', 'sheets'])) {
                                            $iconClass = 'bi-file-earmark-excel text-success';
                                        } elseif (in_array($ext, ['pptx', 'ppt', 'presentation', 'slides'])) {
                                            $iconClass = 'bi-file-earmark-slides text-warning';
                                        } elseif (in_array($ext, ['gdrive', 'docs', 'google_drive', 'drive'])) {
                                            $iconClass = 'bi-file-earmark-text text-info';
                                        }
                                    @endphp
                                    <tr>
                                        <td class="text-center fw-medium text-secondary">{{ $loop->iteration }}</td>
                                        <td class="py-3 px-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <i class="bi {{ $iconClass }} fs-5 flex-shrink-0"></i>
                                                <div>
                                                    <span class="fw-semibold text-dark d-block">{{ $doc->name }}</span>
                                                    @if($doc->isExternal())
                                                        <span class="badge bg-light text-secondary border" style="font-size: 0.7rem;">
                                                            <i class="bi bi-cloud-check text-success me-1"></i> Tautan Cloud / Drive
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center text-secondary font-monospace fw-medium">{{ $doc->year }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-light text-dark border fw-semibold">{{ $doc->format_label }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if($doc->isExternal())
                                                <a href="{{ $doc->url }}" target="_blank" rel="noopener noreferrer"
                                                   class="btn btn-sm text-white rounded-pill px-3 fw-semibold"
                                                   style="background: {{ $accentColor }};">
                                                    <i class="bi bi-box-arrow-up-right me-1"></i> Buka Dokumen
                                                </a>
                                            @else
                                                <a href="{{ $doc->url }}" download target="_blank"
                                                   class="btn btn-sm text-white rounded-pill px-3 fw-semibold"
                                                   style="background: {{ $accentColor }};">
                                                    <i class="bi bi-download me-1"></i> Unduh
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="bg-white rounded-4 shadow-sm p-5 text-center border">
        <i class="bi bi-folder-x fs-1 text-muted d-block mb-2"></i>
        <p class="text-muted mb-0">{{ $emptyMessage }}</p>
    </div>
@endif
