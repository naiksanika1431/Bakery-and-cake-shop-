<section class="report-filter report-no-print">
    <form method="GET" action="{{ $filterRoute }}">
        <div class="report-filter-grid">
            <div>
                <label for="start_date">Start Date</label>
                <input
                    type="date"
                    id="start_date"
                    name="start_date"
                    value="{{ $filters['start_date'] }}"
                    required
                >
            </div>

            <div>
                <label for="end_date">End Date</label>
                <input
                    type="date"
                    id="end_date"
                    name="end_date"
                    value="{{ $filters['end_date'] }}"
                    min="{{ $filters['start_date'] }}"
                    required
                >
            </div>

            @if(auth('web')->user()->role?->role_code === 'super_admin')
                <div>
                    <label for="branch_id">Branch</label>
                    <select id="branch_id" name="branch_id">
                        <option value="">All Branches</option>
                        @foreach($branches as $branch)
                            <option
                                value="{{ $branch->id }}"
                                @selected((string) ($filters['branch_id'] ?? '') === (string) $branch->id)
                            >
                                {{ $branch->branch_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @else
                <div>
                    <label>Branch Access</label>
                    <input type="text" value="{{ $branches->first()?->branch_name ?? 'Assigned Branch' }}" readonly>
                </div>
            @endif

            <div>
                <button type="submit" class="report-btn w-100">
                    <i class="bi bi-funnel"></i> Apply Filters
                </button>
            </div>
        </div>
    </form>
</section>