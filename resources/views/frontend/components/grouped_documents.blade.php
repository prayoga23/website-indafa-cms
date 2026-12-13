@php
    $accentColor = $accentColor ?? '#0b5345';
    $emptyMessage = $emptyMessage ?? 'Belum ada dokumen yang tersedia untuk bagian ini.';
    $showCategoryHeadings = $showCategoryHeadings ?? true;
@endphp

@if(isset($groupedDocuments) && $groupedDocuments->count() > 0)
    <div class="d-flex flex-column gap-5 document-subbab-list">
        @foreach($groupedDocuments as $categoryTitle => $docs)
            <div class="document-subbab">
                @if($showCategoryHeadings)
                    <h3 class="document-subbab-title fw-bold mb-3 d-flex align-items-center gap-2" style="color: {{ $accentColor }}; font-size: 1.2rem;">
                        <span class="document-subbab-marker" aria-hidden="true" style="color: {{ $accentColor }};">—</span>
                        <span>{{ $categoryTitle }}</span>
                    </h3>
                @endif

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 document-subbab-table">
                            <thead class="text-white" style="background: {{ $accentColor }};">
                                <tr>
                                    <th scope="col" class="py-3 px-3 text-center" style="width: 70px;">No.</th>
                                    <th scope="col" class="py-3 px-3">Nama File</th>
                                    <th scope="col" class="py-3 text-center" style="width: 120px;">Jenis</th>
                                    <th scope="col" class="py-3 text-center" style="width: 130px;">Aksi</th>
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
                                                <span class="fw-semibold text-dark">{{ $doc->name }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-light text-dark border fw-semibold">{{ $doc->format_label }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if($doc->isExternal())
                                                <a href="{{ $doc->url }}" target="_blank" rel="noopener noreferrer"
                                                   class="btn btn-sm text-white rounded-pill px-4 fw-semibold"
                                                   style="background: {{ $accentColor }};">
                                                    Buka
                                                </a>
                                            @else
                                                <a href="{{ $doc->url }}" download target="_blank"
                                                   class="btn btn-sm text-white rounded-pill px-4 fw-semibold"
                                                   style="background: {{ $accentColor }};">
                                                    Unduh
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
