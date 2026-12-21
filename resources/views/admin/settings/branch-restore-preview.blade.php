@extends('layouts.admin.app')

@section('title', 'Branch Restore Preview')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Branch Restore Preview</h2>
            <p class="text-muted mb-0">Read-only backup recovery analysis</p>
        </div>

        <a href="{{ route('admin.settings.backup-recovery') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Backup History
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3">Backup Information</h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <small class="text-muted">Backup File</small>
                    <div class="fw-semibold text-break">{{ $filename }}</div>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Branch ID</small>
                    <div class="fw-semibold">{{ $preview['branch_id'] }}</div>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Company ID</small>
                    <div class="fw-semibold">{{ $preview['company_id'] }}</div>
                </div>
            </div>
        </div>
    </div>

    @php($totals = $preview['totals'])

    <div class="row g-3 mb-4">
        @foreach ([
            ['Archived Records', 'archived', 'primary'],
            ['Already Present', 'unchanged', 'success'],
            ['Missing Records', 'missing', 'info'],
            ['Modified Records', 'modified', 'warning'],
            ['Unique Conflicts', 'unique_conflicts', 'danger'],
            ['Foreign Key Blockers', 'foreign_key_blockers', 'danger'],
        ] as [$label, $key, $color])
            <div class="col-6 col-md-4 col-xl-2">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">{{ $label }}</small>
                        <h3 class="text-{{ $color }} mb-0">
                            {{ $totals[$key] ?? 0 }}
                        </h3>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="alert alert-warning">
        <h5><i class="bi bi-shield-lock"></i> Restoration is not enabled</h5>
        <p class="mb-0">
            This is a read-only preview. No database records have been
            inserted, updated, or deleted. Existing records will not
            be overwritten.
        </p>
    </div>

    @if (!empty($preview['blockers']))
        <div class="alert alert-danger">
            <h5>Restore Blockers</h5>
            <ul class="mb-0">
                @foreach ($preview['blockers'] as $blocker)
                    <li>
                        <strong>{{ $blocker['table'] }}</strong>
                        #{{ $blocker['record_id'] }}:
                        {{ $blocker['reason'] }}
                    </li>
                @endforeach
            </ul>
        </div>
    @else
        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i>
            No blockers were detected in this preview.
        </div>
    @endif

    @if (
        ($preview['status'] ?? '') === 'preview_completed'
        && empty($preview['blockers'])
        && (int) ($totals['modified'] ?? 0) === 0
        && (int) ($totals['unique_conflicts'] ?? 0) === 0
        && (int) ($totals['foreign_key_blockers'] ?? 0) === 0
        && (int) ($totals['missing'] ?? 0) > 0
    )
        <div class="card border-success shadow-sm mb-4">
            <div class="card-body">
                <h5 class="text-success mb-2">
                    <i class="bi bi-shield-check"></i>
                    Restore is available
                </h5>

                <p class="mb-3">
                    This operation will insert only the missing records.
                    Existing records will not be overwritten or deleted.
                    A safety backup will be created automatically before restoration.
                </p>

                <form method="POST"
                      action="{{ route('admin.settings.backup-recovery.branch.restore', ['filename' => $filename]) }}"
                      onsubmit="return confirm('Confirm branch restore? Only missing records will be inserted. Existing records will not be overwritten or deleted. A safety backup will be created before restoration.');">
                    @csrf

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Confirm and Restore Missing Records
                    </button>
                </form>
            </div>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">Table-by-Table Analysis</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Table</th>
                            <th>Archived</th>
                            <th>Unchanged</th>
                            <th>Modified</th>
                            <th>Missing</th>
                            <th>Unique Conflicts</th>
                            <th>FK Blockers</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($preview['tables'] as $table)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $table['table'] }}
                                </td>
                                <td>{{ $table['archived'] }}</td>
                                <td class="text-success">{{ $table['unchanged'] }}</td>
                                <td class="text-warning">{{ $table['modified'] }}</td>
                                <td class="text-primary">{{ $table['missing'] }}</td>
                                <td>{{ $table['unique_conflicts'] }}</td>
                                <td>{{ $table['foreign_key_blockers'] }}</td>
                            </tr>

                            @if (!empty($table['details']))
                                @foreach ($table['details'] as $detail)
                                    <tr class="table-light">
                                        <td colspan="7" class="small">
                                            Record #{{ $detail['id'] }}
                                            — {{ str_replace('_', ' ', $detail['status']) }}

                                            @foreach (($detail['blockers'] ?? []) as $reason)
                                                <div class="text-danger">
                                                    {{ $reason }}
                                                </div>
                                            @endforeach
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('admin.settings.backup-recovery') }}"
           class="btn btn-outline-secondary">
            Back to Backup & Recovery
        </a>
    </div>

</div>
@endsection
