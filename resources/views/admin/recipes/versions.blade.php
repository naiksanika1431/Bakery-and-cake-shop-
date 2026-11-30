@extends('layouts.admin.app')

@section('title', 'Recipe Version History')
@section('page-heading', 'Recipe Version History')

@section('content')
<style>
.recipe-versions{--brown:#4A2616;--cream:#f9efe3;--paper:#fffaf4;--text:#4a2f26;--muted:#8d7468;--line:#ead8c8;color:var(--text)}
.rv-hero{background:linear-gradient(130deg,#4A2616,#75452f);color:#fffaf4;padding:24px 27px;border-radius:16px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap}
.rv-hero h2{color:#fffaf4;margin:0 0 5px;font-family:'DM Serif Display',serif}
.rv-hero p{margin:0;color:#f3dfd0}
.rv-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 15px;border-radius:9px;background:#fffaf4;color:#4A2616;text-decoration:none;font-weight:700;font-size:.84rem}
.rv-panel{background:var(--paper);border:1px solid var(--line);border-radius:15px;padding:21px}
.rv-table-wrap{overflow-x:auto}
.rv-table{width:100%;border-collapse:collapse;min-width:650px}
.rv-table th{background:var(--cream);color:var(--brown);padding:13px;text-align:left;font-size:.76rem;text-transform:uppercase}
.rv-table td{padding:14px 13px;border-bottom:1px solid var(--line);font-size:.86rem}
.rv-version{display:inline-block;background:var(--cream);color:var(--brown);padding:5px 11px;border-radius:20px;font-weight:800}
.rv-current{color:#28643a;font-weight:800;font-size:.76rem}
.rv-empty{text-align:center;padding:30px;color:var(--muted)}
.rv-pagination{margin-top:18px}
@media(max-width:600px){.rv-panel{padding:13px}.rv-hero{padding:19px}}
</style>

<div class="recipe-versions">
    <section class="rv-hero">
        <div>
            <h2>{{ $recipe->recipe_name }}</h2>
            <p>{{ $recipe->recipe_code }} · Version history</p>
        </div>
        <a href="{{ route('admin.recipes.show', $recipe) }}" class="rv-btn">
            <i class="bi bi-arrow-left"></i> Back to Recipe
        </a>
    </section>

    <section class="rv-panel">
        <h5 style="color:var(--brown);font-weight:800;margin-bottom:17px">
            <i class="bi bi-clock-history"></i> Saved Versions
        </h5>

        <div class="rv-table-wrap">
            <table class="rv-table">
                <thead>
                    <tr>
                        <th>Version</th>
                        <th>Change Summary</th>
                        <th>Created By</th>
                        <th>Date &amp; Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($versions as $version)
                        <tr>
                            <td><span class="rv-version">v{{ $version->version }}</span></td>
                            <td>{{ $version->change_summary ?: 'Recipe version saved' }}</td>
                            <td>{{ $version->creator?->name ?? 'System / Unknown' }}</td>
                            <td>{{ $version->created_at?->format('d M Y, h:i A') }}</td>
                            <td>
                                @if((int)$version->version === (int)$recipe->version)
                                    <span class="rv-current"><i class="bi bi-check-circle-fill"></i> Current</span>
                                @else
                                    <span style="color:var(--muted)">Previous</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="rv-empty">No version history is available yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($versions, 'links'))
            <div class="rv-pagination">{{ $versions->links() }}</div>
        @endif
    </section>
</div>
@endsection