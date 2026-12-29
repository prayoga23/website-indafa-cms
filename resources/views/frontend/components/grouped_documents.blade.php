@php
    $accentColor = $accentColor ?? '#0b5345';
    $emptyMessage = $emptyMessage ?? 'Belum ada dokumen yang tersedia untuk bagian ini.';
    $showCategoryHeadings = $showCategoryHeadings ?? true;
    $accordionGroupId = 'doc-accordion-' . substr(md5(uniqid((string) mt_rand(), true)), 0, 8);
@endphp

@if(isset($groupedDocuments) && $groupedDocuments->count() > 0)
    @if($showCategoryHeadings)
        <style>
            .document-accordion-btn {
                width: 100%;
                background: #ffffff;
                border: 1px solid rgba(15, 23, 42, 0.08);
                border-radius: 1rem;
                padding: 1rem 1.25rem;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                text-align: left;
                cursor: pointer;
                box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
                transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
            }
            .document-accordion-btn:hover {
                border-color: rgba(11, 83, 69, 0.35);
                box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
            }
            .document-accordion-btn .doc-chevron {
                transition: transform 0.25s ease;
                font-size: 1.1rem;
            }
            .document-accordion-btn[aria-expanded="true"] {
                border-bottom-left-radius: 0;
                border-bottom-right-radius: 0;
                border-bottom-color: transparent;
            }
            .document-accordion-btn[aria-expanded="true"] .doc-chevron {
                transform: rotate(180deg);
            }
            .document-accordion-body-card {
                border-top-left-radius: 0 !important;
                border-top-right-radius: 0 !important;
                border-bottom-left-radius: 1rem !important;
                border-bottom-right-radius: 1rem !important;
            }
        </style>
    @endif

    <div class="d-flex flex-column gap-3 document-subbab-list" id="{{ $accordionGroupId }}">
        @foreach($groupedDocuments as $categoryTitle => $docs)
            @php
                $collapseId = $accordionGroupId . '-item-' . $loop->index;
            @endphp
            <div class="document-subbab">
                @if($showCategoryHeadings)
                    <button type="button"
                            class="document-accordion-btn collapsed"
                            data-bs-toggle="collapse"
                            data-bs-target="#{{ $collapseId }}"
                            aria-expanded="false"
                            aria-controls="{{ $collapseId }}">
                        <span class="document-subbab-title fw-bold mb-0" style="color: {{ $accentColor }}; font-size: 1.1rem;">
                            {{ $categoryTitle }}
                        </span>
                        <span class="d-inline-flex align-items-center gap-2 flex-shrink-0">
                            <span class="badge bg-light text-secondary border fw-semibold px-2 py-1" style="font-size: 0.78rem;">
                                {{ $docs->count() }} file
                            </span>
                            <i class="bi bi-chevron-down doc-chevron" style="color: {{ $accentColor }};"></i>
                        </span>
                    </button>
                @endif

                <div @if($showCategoryHeadings) id="{{ $collapseId }}" class="collapse" @endif>
                    <div class="card border-0 shadow-sm {{ $showCategoryHeadings ? 'document-accordion-body-card' : 'rounded-4' }} overflow-hidden bg-white">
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
            </div>
        @endforeach
    </div>
@else
    <div class="bg-white rounded-4 shadow-sm p-5 text-center border">
        <i class="bi bi-folder-x fs-1 text-muted d-block mb-2"></i>
        <p class="text-muted mb-0">{{ $emptyMessage }}</p>
    </div>
@endif
